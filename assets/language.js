(function () {
  'use strict';

  var languageKey = 'xonatirLanguage';
  var currentLanguage = 'latin';
  var picker = null;
  var toggle = null;
  var options = null;
  var languageScript = document.currentScript;
  var originalText = new WeakMap();
  var originalAttributes = new WeakMap();
  var apostrophes = /['’‘ʻʼ`´]/;

  try {
    currentLanguage = localStorage.getItem(languageKey) === 'cyrillic' ? 'cyrillic' : 'latin';
  } catch (error) { }

  function isUpper(character) {
    return character !== character.toLowerCase();
  }

  function applyCase(value, source) {
    return isUpper(source[0]) ? value.charAt(0).toUpperCase() + value.slice(1) : value;
  }

  function toCyrillic(value) {
    var output = '';
    var i = 0;
    var singleLetters = {
      a: 'а', b: 'б', d: 'д', e: 'е', f: 'ф', g: 'г', h: 'ҳ',
      i: 'и', j: 'ж', k: 'к', l: 'л', m: 'м', n: 'н', o: 'о',
      p: 'п', q: 'қ', r: 'р', s: 'с', t: 'т', u: 'у', v: 'в',
      x: 'х', y: 'й', z: 'з'
    };

    while (i < value.length) {
      var character = value.charAt(i);
      var lower = character.toLowerCase();
      var next = value.charAt(i + 1);
      var pair = (lower + next.toLowerCase());
      var converted = '';
      var consumed = 1;

      if ((lower === 'o' || lower === 'g') && apostrophes.test(next)) {
        converted = lower === 'o' ? 'ў' : 'ғ';
        consumed = 2;
      } else if (pair === 'sh') {
        converted = 'ш';
        consumed = 2;
      } else if (pair === 'ch') {
        converted = 'ч';
        consumed = 2;
      } else if (pair === 'yo') {
        converted = 'ё';
        consumed = 2;
      } else if (pair === 'yu') {
        converted = 'ю';
        consumed = 2;
      } else if (pair === 'ya') {
        converted = 'я';
        consumed = 2;
      } else if (pair === 'ye') {
        converted = 'е';
        consumed = 2;
      } else if (lower === 'e' && (i === 0 || !/[A-Za-z0-9]/.test(value.charAt(i - 1)))) {
        converted = 'э';
      } else if (singleLetters[lower]) {
        converted = singleLetters[lower];
      } else if (apostrophes.test(character)) {
        converted = 'ъ';
      } else {
        output += character;
        i++;
        continue;
      }

      output += applyCase(converted, character);
      i += consumed;
    }

    return output;
  }
  window.xonatirToCyrillic = toCyrillic;

  function shouldSkip(node) {
    var parent = node.parentElement;
    if (!parent || parent.closest('[data-lang-ignore],script,style,noscript,textarea,[contenteditable="true"]')) {
      return true;
    }
    return false;
  }

  function translateText(node) {
    if (shouldSkip(node)) return;
    if (!originalText.has(node)) originalText.set(node, node.nodeValue);
    var source = originalText.get(node);
    var translated = currentLanguage === 'cyrillic' ? toCyrillic(source) : source;
    if (node.nodeValue !== translated) node.nodeValue = translated;
  }

  function translateAttribute(element, attribute) {
    if (element.closest('[data-lang-ignore]')) return;
    var key = attribute + ':' + element.tagName;
    var stored = originalAttributes.get(element) || {};
    if (!Object.prototype.hasOwnProperty.call(stored, key)) {
      stored[key] = element.getAttribute(attribute);
      originalAttributes.set(element, stored);
    }
    var source = stored[key];
    if (source === null) return;
    var translated = currentLanguage === 'cyrillic' ? toCyrillic(source) : source;
    if (element.getAttribute(attribute) !== translated) element.setAttribute(attribute, translated);
  }

  function translateTree(root) {
    if (root.nodeType === Node.TEXT_NODE) {
      translateText(root);
      return;
    }

    if (root.nodeType !== Node.ELEMENT_NODE && root.nodeType !== Node.DOCUMENT_NODE) return;
    function translateElement(element) {
      ['placeholder', 'title', 'aria-label'].forEach(function (attribute) {
        if (element.hasAttribute(attribute) && !element.matches('[data-language-toggle]')) {
          translateAttribute(element, attribute);
        }
      });
    }

    if (root.nodeType === Node.ELEMENT_NODE) translateElement(root);
    var walker = document.createTreeWalker(root, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
    while (walker.nextNode()) {
      if (walker.currentNode.nodeType === Node.ELEMENT_NODE) {
        translateElement(walker.currentNode);
      } else {
        translateText(walker.currentNode);
      }
    }
  }

  function updatePicker() {
    if (!picker) return;
    picker.querySelector('[data-language-option="latin"]').setAttribute('aria-current', currentLanguage === 'latin' ? 'true' : 'false');
    picker.querySelector('[data-language-option="cyrillic"]').setAttribute('aria-current', currentLanguage === 'cyrillic' ? 'true' : 'false');
  }

  function setLanguage(language) {
    currentLanguage = language;
    try {
      localStorage.setItem(languageKey, language);
    } catch (error) { }
    translateTree(document.body);
    updatePicker();
    document.documentElement.lang = language === 'cyrillic' ? 'uz-Cyrl' : 'uz-Latn';
  }

  function addLanguagePicker() {
    picker = document.createElement('div');
    picker.className = 'language-picker';
    picker.dataset.langIgnore = 'true';

    toggle = document.createElement('button');
    toggle.type = 'button';
    toggle.className = 'language-toggle';
    toggle.textContent = 'Til';
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-haspopup', 'true');
    toggle.setAttribute('aria-label', 'Tilni tanlash');

    options = document.createElement('div');
    options.className = 'language-options';
    options.hidden = true;

    [
      { language: 'latin', label: 'O‘zbekcha' },
      { language: 'cyrillic', label: 'Кириллча' }
    ].forEach(function (item) {
      var option = document.createElement('button');
      option.type = 'button';
      option.className = 'language-option';
      option.dataset.languageOption = item.language;
      option.textContent = item.label;
      option.addEventListener('click', function () {
        setLanguage(item.language);
        options.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      });
      options.appendChild(option);
    });

    toggle.addEventListener('click', function () {
      var isOpen = !options.hidden;
      options.hidden = isOpen;
      toggle.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
    });

    picker.appendChild(toggle);
    picker.appendChild(options);

    var navLinks = document.querySelector('.site-header .nav-links');
    var adminNav = document.querySelector('.admin-header .nav');
    var loginCard = document.querySelector('.login-card');

    if (navLinks) {
      var item = document.createElement('li');
      item.appendChild(picker);
      navLinks.appendChild(item);
    } else if (adminNav) {
      adminNav.appendChild(picker);
    } else if (loginCard) {
      loginCard.insertBefore(picker, loginCard.firstChild);
    } else {
      document.body.appendChild(picker);
    }
    updatePicker();

    document.addEventListener('click', function (event) {
      if (!picker.contains(event.target)) {
        options.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
      }
    });
    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !options.hidden) {
        options.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  function initialize() {
    if (languageScript && languageScript.src) {
      var stylesheet = document.createElement('link');
      stylesheet.rel = 'stylesheet';
      stylesheet.href = languageScript.src.replace(/language\.js(?:\?.*)?$/, 'language.css');
      document.head.appendChild(stylesheet);
    }
    addLanguagePicker();
    translateTree(document.body);
    document.documentElement.lang = currentLanguage === 'cyrillic' ? 'uz-Cyrl' : 'uz-Latn';

    var observer = new MutationObserver(function (mutations) {
      mutations.forEach(function (mutation) {
        if (mutation.type === 'childList') {
          mutation.addedNodes.forEach(translateTree);
        } else if (mutation.type === 'characterData') {
          translateText(mutation.target);
        }
      });
    });
    observer.observe(document.body, { childList: true, characterData: true, subtree: true });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initialize);
  } else {
    initialize();
  }
})();
