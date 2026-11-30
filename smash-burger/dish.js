(function () {
  var params = new URLSearchParams(window.location.search);
  var itemId = params.get("id");
  var items = Array.isArray(window.SMASH_MENU) ? window.SMASH_MENU : [];
  var item = items.find(function (entry) {
    return entry.id === itemId;
  });
  var content = document.getElementById("dish-detail");
  var notFound = document.getElementById("dish-not-found");

  if (!item) {
    notFound.hidden = false;
    return;
  }

  var tableStage = document.getElementById("table-stage");
  var tableSurface = tableStage.querySelector(".table-surface");
  var tableDish = document.getElementById("table-dish");
  var tableImage = document.getElementById("table-image");
  var tableStatus = document.getElementById("table-status");
  var price = new Intl.NumberFormat("uz-UZ").format(item.price) + " soʻm";

  document.title = item.name + " — Smash Burger";
  document.getElementById("dish-category").textContent = item.category;
  document.getElementById("dish-name").textContent = item.name;
  document.getElementById("dish-description").textContent = item.description;
  document.getElementById("dish-price").textContent = price;
  tableImage.src = item.image;
  tableImage.alt = item.name;
  content.hidden = false;

  function sourcePosition() {
    var width = Number(params.get("vw"));
    var height = Number(params.get("vh"));
    var x = Number(params.get("x"));
    var y = Number(params.get("y"));
    var imageWidth = Number(params.get("w"));
    var imageHeight = Number(params.get("h"));
    if (width > 0 && height > 0 && imageWidth > 0 && imageHeight > 0
      && Number.isFinite(x) && Number.isFinite(y)) {
      return {
        left: x / width * window.innerWidth,
        top: y / height * window.innerHeight,
        width: imageWidth / width * window.innerWidth,
        height: imageHeight / height * window.innerHeight
      };
    }
    return {
      left: window.innerWidth * .5 - 60,
      top: -125,
      width: 120,
      height: 100
    };
  }

  function landImmediately() {
    tableImage.classList.add("arrived");
    tableDish.classList.add("landed");
    tableStatus.textContent = item.name + " stol ustiga qo‘yildi.";
  }

  function flyToTable() {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      landImmediately();
      return;
    }

    var start = sourcePosition();
    var target = tableImage.getBoundingClientRect();
    var flight = document.createElement("img");
    flight.className = "flight-image";
    flight.src = item.image;
    flight.alt = "";
    flight.setAttribute("aria-hidden", "true");
    flight.draggable = false;
    flight.style.left = start.left + "px";
    flight.style.top = start.top + "px";
    flight.style.width = start.width + "px";
    flight.style.height = start.height + "px";
    document.body.appendChild(flight);

    var animation = flight.animate([
      {
        left: start.left + "px",
        top: start.top + "px",
        width: start.width + "px",
        height: start.height + "px",
        transform: "perspective(900px) rotateX(0deg) rotateZ(0deg)",
        borderRadius: "10px",
        boxShadow: "0 8px 18px rgba(0,0,0,.2)"
      },
      {
        left: target.left + "px",
        top: target.top + "px",
        width: target.width + "px",
        height: target.height + "px",
        transform: "perspective(900px) rotateX(12deg) rotateZ(-7deg)",
        borderRadius: "50%",
        boxShadow: "0 30px 45px rgba(0,0,0,.5)"
      }
    ], {
      duration: 1050,
      easing: "cubic-bezier(.16,.82,.22,1)",
      fill: "forwards"
    });

    animation.onfinish = function () {
      flight.remove();
      tableImage.classList.add("arrived");
      tableDish.classList.add("landed");
      tableStatus.textContent = item.name + " stol ustiga qo‘yildi.";
    };
  }

  tableStage.addEventListener("pointermove", function (event) {
    var bounds = tableStage.getBoundingClientRect();
    var x = (event.clientX - bounds.left) / bounds.width - .5;
    var y = (event.clientY - bounds.top) / bounds.height - .5;
    tableDish.style.setProperty("--tilt-x", (-y * 11) + "deg");
    tableDish.style.setProperty("--tilt-y", (x * 15) + "deg");
    tableSurface.style.setProperty("--pan-x", (-x * 12) + "px");
    tableSurface.style.setProperty("--pan-y", (-y * 8) + "px");
  });
  tableStage.addEventListener("pointerleave", function () {
    tableDish.style.setProperty("--tilt-x", "0deg");
    tableDish.style.setProperty("--tilt-y", "0deg");
    tableSurface.style.setProperty("--pan-x", "0px");
    tableSurface.style.setProperty("--pan-y", "0px");
  });

  window.requestAnimationFrame(function () {
    window.setTimeout(flyToTable, 560);
  });
}());
