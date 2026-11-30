(function () {
  var items = Array.isArray(window.SMASH_MENU) ? window.SMASH_MENU : [];
  var categories = ["Hammasi"].concat(Array.from(new Set(items.map(function (item) {
    return item.category;
  }))));
  var selectedCategory = "Hammasi";
  var searchInput = document.getElementById("menu-search");
  var categoryList = document.getElementById("category-list");
  var menuGrid = document.getElementById("menu-grid");
  var emptyState = document.getElementById("empty-state");
  var resultCount = document.getElementById("results-count");
  var priceFormatter = new Intl.NumberFormat("uz-UZ");

  function makeButton(category) {
    var button = document.createElement("button");
    button.type = "button";
    button.className = "category-button";
    button.textContent = category;
    button.setAttribute("aria-pressed", category === selectedCategory ? "true" : "false");
    button.addEventListener("click", function () {
      selectedCategory = category;
      render();
    });
    categoryList.appendChild(button);
  }

  function makeCard(item) {
    var card = document.createElement("a");
    card.href = "dish.html?id=" + encodeURIComponent(item.id);
    card.className = "menu-card";
    card.addEventListener("click", function (event) {
      if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
        return;
      }
      event.preventDefault();
      var sourceRect = card.querySelector(".dish-photo").getBoundingClientRect();
      var params = new URLSearchParams({
        id: item.id,
        x: sourceRect.left,
        y: sourceRect.top,
        w: sourceRect.width,
        h: sourceRect.height,
        vw: window.innerWidth,
        vh: window.innerHeight
      });
      window.location.href = "dish.html?" + params.toString();
    });

    var art = document.createElement("div");
    art.className = "dish-art";
    var image = document.createElement("img");
    image.className = "dish-photo";
    image.src = item.image;
    image.alt = item.name;
    image.loading = "lazy";
    image.draggable = false;
    art.appendChild(image);

    if (item.label) {
      var badge = document.createElement("span");
      badge.className = "dish-badge";
      badge.textContent = item.label;
      art.appendChild(badge);
    }

    var body = document.createElement("div");
    body.className = "dish-body";
    var category = document.createElement("p");
    category.className = "dish-category";
    category.textContent = item.category;
    var name = document.createElement("h2");
    name.textContent = item.name;
    var description = document.createElement("p");
    description.className = "dish-description";
    description.textContent = item.description;

    var footer = document.createElement("div");
    footer.className = "dish-footer";
    var price = document.createElement("strong");
    price.className = "dish-price";
    price.textContent = priceFormatter.format(item.price) + " soʻm";
    var arrow = document.createElement("span");
    arrow.className = "dish-arrow";
    arrow.setAttribute("aria-hidden", "true");
    arrow.textContent = "↗";
    footer.append(price, arrow);
    body.append(category, name, description, footer);
    card.append(art, body);
    return card;
  }

  function render() {
    var query = searchInput.value.trim().toLocaleLowerCase();
    var visibleItems = items.filter(function (item) {
      var matchesCategory = selectedCategory === "Hammasi" || item.category === selectedCategory;
      var searchable = [item.name, item.category, item.description].join(" ").toLocaleLowerCase();
      return matchesCategory && searchable.indexOf(query) !== -1;
    });

    menuGrid.replaceChildren();
    visibleItems.forEach(function (item) {
      menuGrid.appendChild(makeCard(item));
    });
    emptyState.hidden = visibleItems.length > 0;
    resultCount.textContent = visibleItems.length + " ta taom";
    categoryList.querySelectorAll("button").forEach(function (button) {
      var isSelected = button.textContent === selectedCategory;
      button.classList.toggle("active", isSelected);
      button.setAttribute("aria-pressed", isSelected ? "true" : "false");
    });
  }

  categories.forEach(makeButton);
  searchInput.addEventListener("input", render);
  document.addEventListener("keydown", function (event) {
    if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === "k") {
      event.preventDefault();
      searchInput.focus();
    }
    if (event.key === "Escape" && document.activeElement === searchInput) {
      searchInput.value = "";
      render();
      searchInput.blur();
    }
  });
  render();
}());
