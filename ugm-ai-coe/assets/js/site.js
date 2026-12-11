(function () {
  "use strict";

  var toggle = document.querySelector(".menu-toggle");
  var nav = document.getElementById("primary-nav");
  if (toggle && nav) {
    toggle.addEventListener("click", function () {
      var open = nav.getAttribute("data-open") === "true";
      nav.setAttribute("data-open", String(!open));
      toggle.setAttribute("aria-expanded", String(!open));
      toggle.querySelector("span").textContent = !open ? "✕" : "☰";
    });
  }

  var dropdownButtons = document.querySelectorAll(".nav-caret-button");
  dropdownButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      var item = button.closest(".nav-item");
      var open = item.classList.contains("is-open");
      document.querySelectorAll(".nav-item.is-open").forEach(function (other) {
        other.classList.remove("is-open");
        var trigger = other.querySelector(".nav-caret-button");
        if (trigger) trigger.setAttribute("aria-expanded", "false");
      });
      item.classList.toggle("is-open", !open);
      button.setAttribute("aria-expanded", String(!open));
    });
  });

  document.addEventListener("click", function (event) {
    if (!event.target.closest(".nav-item.has-children")) {
      document.querySelectorAll(".nav-item.is-open").forEach(function (item) {
        item.classList.remove("is-open");
        var trigger = item.querySelector(".nav-caret-button");
        if (trigger) trigger.setAttribute("aria-expanded", "false");
      });
    }
  });

  document.addEventListener("keydown", function (event) {
    if (event.key !== "Escape") return;
    if (nav && nav.getAttribute("data-open") === "true") {
      nav.setAttribute("data-open", "false");
      if (toggle) {
        toggle.setAttribute("aria-expanded", "false");
        var span = toggle.querySelector("span");
        if (span) span.textContent = "☰";
      }
    }
    document.querySelectorAll(".nav-item.is-open").forEach(function (item) {
      item.classList.remove("is-open");
      var trigger = item.querySelector(".nav-caret-button");
      if (trigger) trigger.setAttribute("aria-expanded", "false");
    });
  });

  // Quiet interactive field behind the hero.
  var canvas = document.querySelector(".hero-field");
  if (canvas && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    var ctx = canvas.getContext("2d");
    var points = [];
    var pointer = { x: -9999, y: -9999 };
    var frame = 0;

    function resize() {
      var ratio = window.devicePixelRatio || 1;
      var rect = canvas.getBoundingClientRect();
      canvas.width = Math.max(1, Math.floor(rect.width * ratio));
      canvas.height = Math.max(1, Math.floor(rect.height * ratio));
      ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
      points = [];
      var count = Math.min(90, Math.max(36, Math.floor(rect.width / 18)));
      for (var i = 0; i < count; i++) {
        points.push({
          x: Math.random() * rect.width,
          y: Math.random() * rect.height,
          r: Math.random() * 1.6 + 0.5,
        });
      }
    }

    function draw() {
      var rect = canvas.getBoundingClientRect();
      ctx.clearRect(0, 0, rect.width, rect.height);
      points.forEach(function (point, index) {
        var dx = point.x - pointer.x;
        var dy = point.y - pointer.y;
        var distance = Math.sqrt(dx * dx + dy * dy);
        var glow = Math.max(0, 1 - distance / 180);
        ctx.beginPath();
        ctx.fillStyle = "rgba(254, 205, 40, " + (0.22 + glow * 0.65) + ")";
        ctx.arc(point.x, point.y, point.r + glow * 1.3, 0, Math.PI * 2);
        ctx.fill();

        points.slice(index + 1).forEach(function (other) {
          var ox = point.x - other.x;
          var oy = point.y - other.y;
          var span = Math.sqrt(ox * ox + oy * oy);
          if (span < 130) {
            ctx.beginPath();
            ctx.strokeStyle = "rgba(255, 255, 255, " + (0.04 + glow * 0.08) + ")";
            ctx.lineWidth = 0.6;
            ctx.moveTo(point.x, point.y);
            ctx.lineTo(other.x, other.y);
            ctx.stroke();
          }
        });
      });
      frame = window.requestAnimationFrame(draw);
    }

    canvas.addEventListener("pointermove", function (event) {
      var rect = canvas.getBoundingClientRect();
      pointer.x = event.clientX - rect.left;
      pointer.y = event.clientY - rect.top;
    });
    canvas.addEventListener("pointerleave", function () {
      pointer.x = -9999;
      pointer.y = -9999;
    });
    window.addEventListener("resize", resize);
    resize();
    draw();
    document.addEventListener("visibilitychange", function () {
      if (document.hidden) {
        window.cancelAnimationFrame(frame);
      } else {
        frame = window.requestAnimationFrame(draw);
      }
    });
  }

  // Simple expertise filter, when the page includes the filter buttons.
  var filters = document.querySelectorAll("[data-expertise-filter]");
  if (filters.length) {
    filters.forEach(function (button) {
      button.addEventListener("click", function () {
        var value = button.getAttribute("data-expertise-filter");
        filters.forEach(function (item) {
          item.setAttribute("aria-pressed", String(item === button));
        });
        document.querySelectorAll(".expertise-card").forEach(function (card) {
          card.hidden = value !== "all" && card.getAttribute("data-ring") !== value;
        });
      });
    });
  }
})();

(function () {
  "use strict";

  var explorer = document.querySelector("[data-expertise-explorer]");
  if (!explorer) return;

  var nodes = Array.prototype.slice.call(explorer.querySelectorAll("[data-expertise-node]"));
  var panels = Array.prototype.slice.call(explorer.querySelectorAll("[data-expertise-panel]"));
  var caption = explorer.querySelector("[data-expertise-caption]");
  var map = explorer.querySelector("[data-expertise-map]");
  var svg = explorer.querySelector("[data-expertise-links]");
  if (!nodes.length || !panels.length) return;

  var bySlug = {};
  nodes.forEach(function (node) {
    bySlug[node.getAttribute("data-slug")] = node;
  });

  function drawLines(active) {
    if (!svg || !active) return;
    while (svg.firstChild) svg.removeChild(svg.firstChild);
    var x1 = Number(active.getAttribute("data-x"));
    var y1 = Number(active.getAttribute("data-y"));
    var connections = (active.getAttribute("data-connections") || "").split(",").filter(Boolean);
    connections.forEach(function (slug) {
      var target = bySlug[slug];
      if (!target) return;
      var line = document.createElementNS("http://www.w3.org/2000/svg", "line");
      line.setAttribute("x1", x1);
      line.setAttribute("y1", y1);
      line.setAttribute("x2", target.getAttribute("data-x"));
      line.setAttribute("y2", target.getAttribute("data-y"));
      line.setAttribute("vector-effect", "non-scaling-stroke");
      svg.appendChild(line);
    });
  }

  function select(slug, shouldScroll) {
    var active = bySlug[slug];
    if (!active) return;
    var connections = (active.getAttribute("data-connections") || "").split(",").filter(Boolean);

    nodes.forEach(function (node) {
      var isActive = node === active;
      var isConnected = connections.indexOf(node.getAttribute("data-slug")) !== -1;
      node.classList.toggle("is-active", isActive);
      node.classList.toggle("is-connected", isConnected && !isActive);
      node.setAttribute("aria-pressed", String(isActive));
    });

    panels.forEach(function (panel) {
      var isActive = panel.getAttribute("data-expertise-panel") === slug;
      panel.hidden = !isActive;
    });

    if (caption) caption.textContent = active.getAttribute("data-name");
    drawLines(active);
    if (shouldScroll && map) {
      var reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
      map.scrollIntoView({ behavior: reduce ? "auto" : "smooth", block: "center" });
    }
  }

  nodes.forEach(function (node) {
    var slug = node.getAttribute("data-slug");
    node.addEventListener("click", function () {
      select(slug, false);
    });
    node.addEventListener("focus", function () {
      select(slug, false);
    });
    node.addEventListener("mouseenter", function () {
      select(slug, false);
    });
  });

  explorer.querySelectorAll("[data-expertise-target]").forEach(function (button) {
    button.addEventListener("click", function () {
      select(button.getAttribute("data-expertise-target"), true);
    });
  });

  document.querySelectorAll("[data-expertise-open]").forEach(function (button) {
    button.addEventListener("click", function () {
      select(button.getAttribute("data-expertise-open"), true);
    });
  });

  select(nodes[0].getAttribute("data-slug"), false);
})();
