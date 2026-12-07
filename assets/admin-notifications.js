(function () {
  'use strict';

  var enabledKey = 'snd';
  var notifiedKey = 'xonatirLastNotifiedOrderId';
  var pendingKey = 'xonatirPendingOrderId';
  var button = document.getElementById('snd');
  var audio = null;
  var enabled = false;
  var lastNotifiedId = null;
  var pendingOrderId = 0;
  var testBeepPending = false;

  if (!button) {
    button = document.createElement('button');
    button.id = 'snd';
    button.type = 'button';
    button.className = 'btn btn-outline';
    button.style.position = 'fixed';
    button.style.right = '18px';
    button.style.bottom = '18px';
    button.style.zIndex = '1000';
    button.style.boxShadow = '0 4px 18px rgba(0,0,0,.2)';
    document.body.appendChild(button);
  }

  try {
    enabled = localStorage.getItem(enabledKey) === '1';
    lastNotifiedId = Number(localStorage.getItem(notifiedKey)) || null;
    pendingOrderId = Number(localStorage.getItem(pendingKey)) || 0;
  } catch (error) { }

  function updateButton() {
    button.textContent = enabled
      ? '🔔 Yangi buyurtma ovozi yoqilgan'
      : '🔕 Buyurtma ovozini yoqish';
    button.setAttribute('aria-pressed', enabled ? 'true' : 'false');
  }

  function save(key, value) {
    try {
      localStorage.setItem(key, String(value));
    } catch (error) { }
  }

  function playTone() {
    if (!audio || audio.state !== 'running') return false;

    [0, 0.22, 0.44].forEach(function (offset) {
      var oscillator = audio.createOscillator();
      var gain = audio.createGain();
      oscillator.frequency.value = 880;
      gain.gain.value = 0.18;
      oscillator.connect(gain);
      gain.connect(audio.destination);
      oscillator.start(audio.currentTime + offset);
      oscillator.stop(audio.currentTime + offset + 0.14);
    });
    return true;
  }

  function acknowledgePendingOrder() {
    if (!pendingOrderId || !playTone()) return;

    lastNotifiedId = Math.max(lastNotifiedId || 0, pendingOrderId);
    pendingOrderId = 0;
    save(notifiedKey, lastNotifiedId);
    save(pendingKey, 0);
  }

  function resumeAudio() {
    if (!enabled || (!window.AudioContext && !window.webkitAudioContext)) return;

    if (!audio) {
      var Audio = window.AudioContext || window.webkitAudioContext;
      audio = new Audio();
    }

    if (audio.state === 'suspended') {
      audio.resume().then(function () {
        acknowledgePendingOrder();
        if (testBeepPending && !pendingOrderId) {
          testBeepPending = false;
          playTone();
        }
      }).catch(function () { });
    } else {
      acknowledgePendingOrder();
      if (testBeepPending && !pendingOrderId) {
        testBeepPending = false;
        playTone();
      }
    }
  }

  button.addEventListener('click', function () {
    enabled = !enabled;
    save(enabledKey, enabled ? '1' : '0');
    updateButton();

    if (enabled) {
      testBeepPending = true;
      resumeAudio();
    } else {
      testBeepPending = false;
    }
  });

  document.addEventListener('pointerdown', resumeAudio);
  document.addEventListener('keydown', resumeAudio);
  updateButton();

  function checkForNewOrders() {
    fetch('order_status.php', { cache: 'no-store', credentials: 'same-origin' })
      .then(function (response) {
        if (!response.ok) throw new Error('Buyurtmalar holatini olish muvaffaqiyatsiz');
        return response.json();
      })
      .then(function (data) {
        var current = Number(data.latest_new_order_id) || 0;

        if (lastNotifiedId === null && pendingOrderId === 0) {
          lastNotifiedId = current;
          save(notifiedKey, lastNotifiedId);
          return;
        }

        if (enabled && current > (lastNotifiedId || 0)) {
          pendingOrderId = Math.max(pendingOrderId, current);
          save(pendingKey, pendingOrderId);
          acknowledgePendingOrder();
        }
      })
      .catch(function (error) {
        console.warn('Yangi buyurtmalar tekshirilmadi:', error.message);
      });
  }

  checkForNewOrders();
  window.setInterval(checkForNewOrders, 2000);
})();
