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

  // Interactive dot field behind the hero. The canvas itself ignores pointer
  // events, so listen on window and translate coordinates into canvas space.
  var canvas = document.querySelector(".hero-field");
  if (canvas) {
    var ctx = canvas.getContext("2d");
    var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var pointer = { x: -9999, y: -9999, active: false };
    var target = { x: -9999, y: -9999, active: false };
    var width = 0;
    var height = 0;
    var dpr = 1;
    var dots = [];
    var frame = 0;

    function buildDots() {
      var gap = width < 620 ? 32 : 44;
      dots = [];
      for (var y = gap / 2; y < height; y += gap) {
        for (var x = gap / 2; x < width; x += gap) {
          dots.push({
            x: x + (Math.random() - 0.5) * gap * 0.5,
            y: y + (Math.random() - 0.5) * gap * 0.5,
            phase: Math.random() * Math.PI * 2,
            size: 0.7 + Math.random() * 0.8,
          });
        }
      }
    }

    function resize() {
      var rect = canvas.getBoundingClientRect();
      width = rect.width;
      height = rect.height;
      dpr = Math.min(window.devicePixelRatio || 1, 2);
      canvas.width = Math.round(width * dpr);
      canvas.height = Math.round(height * dpr);
      ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      buildDots();
      if (reduceMotion) draw(0);
    }

    function onPointerMove(event) {
      var rect = canvas.getBoundingClientRect();
      target.x = event.clientX - rect.left;
      target.y = event.clientY - rect.top;
      target.active =
        target.x >= 0 && target.y >= 0 && target.x <= width && target.y <= height;
    }

    function onPointerLeave() {
      target.active = false;
    }

    function draw(now) {
      // Ease the glow toward the cursor instead of snapping every frame.
      if (target.active) {
        pointer.x += (target.x - pointer.x) * 0.12;
        pointer.y += (target.y - pointer.y) * 0.12;
        pointer.active = true;
      } else {
        pointer.active = false;
      }

      ctx.clearRect(0, 0, width, height);
      var time = now * 0.00022;
      var radius = Math.min(230, Math.max(150, width * 0.17));
      var active = [];

      for (var i = 0; i < dots.length; i += 1) {
        var dot = dots[i];
        var dx = dot.x - pointer.x;
        var dy = dot.y - pointer.y;
        var distance = Math.sqrt(dx * dx + dy * dy);
        var influence = 0;

        if (pointer.active && distance < radius) {
          influence = Math.pow(1 - distance / radius, 1.35);
        }

        var drift = reduceMotion ? 0 : Math.sin(time + dot.phase) * 1.1;
        var push = influence * 7;
        var x = dot.x + (distance ? (dx / distance) * push : 0);
        var y = dot.y + drift + (distance ? (dy / distance) * push : 0);

        if (influence > 0.04) {
          active.push({ x: x, y: y, influence: influence, size: dot.size });
        }

        var alpha = 0.14 + influence * 0.74;
        var size = dot.size + influence * 1.9;
        ctx.beginPath();
        ctx.fillStyle =
          influence > 0.06
            ? "rgba(254, 205, 40, " + alpha + ")"
            : "rgba(255, 255, 255, " + alpha * 0.85 + ")";
        ctx.arc(x, y, size, 0, Math.PI * 2);
        ctx.fill();
      }

      for (var a = 0; a < active.length; a += 1) {
        for (var b = a + 1; b < active.length; b += 1) {
          var pointA = active[a];
          var pointB = active[b];
          var ox = pointA.x - pointB.x;
          var oy = pointA.y - pointB.y;
          var span = Math.sqrt(ox * ox + oy * oy);
          if (span > 118) continue;
          var lineAlpha =
            Math.min(pointA.influence, pointB.influence) * 0.5 * (1 - span / 118);
          ctx.strokeStyle = "rgba(254, 205, 40, " + lineAlpha + ")";
          ctx.lineWidth = 0.7;
          ctx.beginPath();
          ctx.moveTo(pointA.x, pointA.y);
          ctx.lineTo(pointB.x, pointB.y);
          ctx.stroke();
        }
      }

      if (!reduceMotion) {
        frame = window.requestAnimationFrame(draw);
      }
    }

    resize();

    if (window.ResizeObserver) {
      new ResizeObserver(resize).observe(canvas);
    } else {
      window.addEventListener("resize", resize);
    }
    window.addEventListener("pointermove", onPointerMove, { passive: true });
    document.addEventListener("pointerleave", onPointerLeave);
    frame = window.requestAnimationFrame(draw);

    document.addEventListener("visibilitychange", function () {
      if (document.hidden) {
        window.cancelAnimationFrame(frame);
      } else if (!reduceMotion) {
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
  var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (!nodes.length || !panels.length) return;

  var bySlug = {};
  nodes.forEach(function (node) {
    bySlug[node.getAttribute("data-slug")] = node;
  });

  var frame = 0;
  var traveling = [];
  var lastFrame = 0;

  function animateDots(now) {
    if (!traveling.length) {
      frame = 0;
      return;
    }
    var delta = Math.min(now - lastFrame, 64);
    lastFrame = now;

    traveling.forEach(function (item) {
      item.progress = (item.progress + delta / 1800) % 1;
      item.dot.setAttribute("cx", item.x1 + (item.x2 - item.x1) * item.progress);
      item.dot.setAttribute("cy", item.y1 + (item.y2 - item.y1) * item.progress);
    });

    frame = window.requestAnimationFrame(animateDots);
  }

  function drawLines(active) {
    if (!svg || !active) return;
    if (frame) {
      window.cancelAnimationFrame(frame);
      frame = 0;
    }
    traveling = [];
    while (svg.firstChild) svg.removeChild(svg.firstChild);

    var x1 = Number(active.getAttribute("data-x"));
    var y1 = Number(active.getAttribute("data-y"));
    var connections = (active.getAttribute("data-connections") || "").split(",").filter(Boolean);

    connections.forEach(function (slug) {
      var target = bySlug[slug];
      if (!target) return;
      var x2 = Number(target.getAttribute("data-x"));
      var y2 = Number(target.getAttribute("data-y"));

      var line = document.createElementNS("http://www.w3.org/2000/svg", "line");
      line.setAttribute("x1", x1);
      line.setAttribute("y1", y1);
      line.setAttribute("x2", x2);
      line.setAttribute("y2", y2);
      line.setAttribute("vector-effect", "non-scaling-stroke");
      svg.appendChild(line);

      var dot = document.createElementNS("http://www.w3.org/2000/svg", "circle");
      dot.setAttribute("r", "0.68");
      dot.setAttribute("class", "expertise-link-dot");
      if (!reduceMotion) {
        dot.setAttribute("cx", x1);
        dot.setAttribute("cy", y1);
        traveling.push({ dot: dot, x1: x1, y1: y1, x2: x2, y2: y2, progress: 0 });
      } else {
        dot.setAttribute("cx", (x1 + x2) / 2);
        dot.setAttribute("cy", (y1 + y2) / 2);
      }
      svg.appendChild(dot);
    });

    if (!reduceMotion && traveling.length) {
      lastFrame = performance.now();
      frame = window.requestAnimationFrame(animateDots);
    }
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

  var initialNode = nodes.find(function (node) {
    return node.classList.contains("is-domain");
  }) || nodes[0];
  select(initialNode.getAttribute("data-slug"), false);
})();

(function () {
  "use strict";

  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  var sections = document.querySelectorAll(
    ".home-section, .home-news, .home-cta-wrap, .education-section, .centers-section, .about-section, .expertise-hero, .expertise-explorer, .expertise-index, .expertise-news, .expertise-cta, .news-hero, .news-index, .article-head, .article-body, .article-tags, .article-related"
  );
  if (!sections.length) return;

  document.documentElement.classList.add("ugm-reveal-ready");
  sections.forEach(function (section) {
    section.classList.add("ugm-reveal");
  });

  if (!("IntersectionObserver" in window)) {
    sections.forEach(function (section) {
      section.classList.add("is-visible");
    });
    return;
  }

  var observer = new IntersectionObserver(
    function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add("is-visible");
        observer.unobserve(entry.target);
      });
    },
    { threshold: 0.1, rootMargin: "0px 0px -6% 0px" }
  );

  sections.forEach(function (section) {
    observer.observe(section);
  });
})();


(function () {
  "use strict";

  var root = document.querySelector(".expertise-news");
  if (!root) return;

  var buttons = root.querySelectorAll("[data-expertise-news-filter]");
  var items = root.querySelectorAll(".expertise-news-item");
  var empty = root.querySelector("[data-expertise-news-empty]");

  function applyFilter(filter) {
    var shown = 0;
    items.forEach(function (item) {
      var rings = (item.getAttribute("data-rings") || "").split(" ");
      var show = filter === "all" || rings.indexOf(filter) !== -1;
      item.hidden = !show;
      if (show) shown += 1;
    });
    buttons.forEach(function (button) {
      var active = button.getAttribute("data-expertise-news-filter") === filter;
      button.classList.toggle("is-active", active);
      button.setAttribute("aria-pressed", active ? "true" : "false");
    });
    if (empty) empty.hidden = shown > 0;
  }

  buttons.forEach(function (button) {
    button.addEventListener("click", function () {
      applyFilter(button.getAttribute("data-expertise-news-filter"));
    });
  });
})();

/* Digital Tugu footer: particle Tugu + animated dotted orbital rings. */
(function () {
  "use strict";

  var canvas = document.querySelector("[data-footer-orbits]");
  var footer = canvas ? canvas.closest(".footer") : null;
  var tugu = footer ? footer.querySelector("[data-tugu-footer]") : null;
  if (!canvas || !footer || !tugu) return;

  var ctx = canvas.getContext("2d");
  if (!ctx) return;

  var source = tugu.getAttribute("data-tugu-src");
  if (!source) return;

  var reduceMotion =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  var dpr = Math.min(window.devicePixelRatio || 1, 2);
  var W = 0;
  var H = 0;
  var CX = 0;
  var CY = 0;
  var FIT = 1;
  var DRAW_X = 0;
  var DRAW_Y = 0;
  var rings = [];
  var particles = [];
  var TAU = Math.PI * 2;
  var raf = null;
  var visible = true;
  var image = new Image();

  function buildRings() {
    rings = [];
    var base = Math.max(84, Math.min(128, tugu.getBoundingClientRect().width * 0.5));
    var maxR = Math.max(W - CX + 70, CX + 70);
    var total = 11;

    for (var i = 0; i < total; i += 1) {
      var t = i / (total - 1);
      var rx = base + (maxR - base) * Math.pow(t, 0.9);
      var ry = Math.max(15, rx * 0.17);
      var isGold = i === 2 || i === 6;
      var palette = isGold
        ? "230, 179, 37"
        : i % 3 === 0
          ? "67, 217, 255"
          : "40, 123, 255";
      var circumference = Math.PI * (3 * (rx + ry) - Math.sqrt((3 * rx + ry) * (rx + 3 * ry)));
      var dots = Math.max(44, Math.min(250, Math.round(circumference / 15)));
      rings.push({
        rx: rx,
        ry: ry,
        color: palette,
        alpha: isGold ? 0.72 : 0.62 - t * 0.22,
        size: isGold ? 1.7 : 1.3,
        dots: dots,
        speed: (i % 2 === 0 ? 1 : -1) * (0.022 + i * 0.0024)
      });
    }
  }

  function resize() {
    var rect = footer.getBoundingClientRect();
    var trect = tugu.getBoundingClientRect();
    W = Math.max(1, Math.round(rect.width));
    H = Math.max(1, Math.round(rect.height));
    dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = Math.round(W * dpr);
    canvas.height = Math.round(H * dpr);
    canvas.style.width = W + "px";
    canvas.style.height = H + "px";
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

    var iw = image.naturalWidth || 255;
    var ih = image.naturalHeight || 548;
    FIT = Math.min(trect.width / iw, trect.height / ih);
    DRAW_X = trect.left - rect.left + (trect.width - iw * FIT) / 2;
    DRAW_Y = trect.top - rect.top + (trect.height - ih * FIT);

    CX = trect.left - rect.left + trect.width * 0.52;
    CY = trect.top - rect.top + trect.height * 0.88;

    buildRings();
    if (reduceMotion) draw(0);
    else wake();
  }

  function draw(time) {
    ctx.clearRect(0, 0, W, H);
    ctx.globalCompositeOperation = "lighter";

    // Dotted orbital rings.
    for (var r = 0; r < rings.length; r += 1) {
      var ring = rings[r];
      var offset = time * ring.speed;
      for (var i = 0; i < ring.dots; i += 1) {
        var angle = offset + (i / ring.dots) * TAU;
        var x = CX + Math.cos(angle) * ring.rx;
        var y = CY + Math.sin(angle) * ring.ry;
        if (x < -10 || x > W + 10 || y < -10 || y > H + 10) continue;
        var twinkle = 0.64 + 0.36 * Math.sin(i * 1.7 + time * 0.9 + r);
        var dotSize = ring.size * (i % 9 === 0 ? 1.45 : 0.8);
        ctx.globalAlpha = Math.max(0, Math.min(1, ring.alpha * twinkle));
        ctx.fillStyle = "rgb(" + ring.color + ")";
        ctx.beginPath();
        ctx.arc(x, y, dotSize, 0, TAU);
        ctx.fill();
      }
    }

    // Particle Tugu sampled from the detailed monument artwork.
    var floatY = Math.sin(time * 0.62) * 1.8;
    var mobile = window.innerWidth < 760;
    var pointSize = mobile ? 1.15 : 1.45;
    for (var p = 0; p < particles.length; p += 1) {
      var pt = particles[p];
      var px = DRAW_X + pt.x * FIT;
      var py = DRAW_Y + pt.y * FIT + floatY + Math.sin(time * 0.85 + pt.phase * 6.2831) * 0.75;
      var shimmer = 0.7 + 0.3 * Math.sin(time * 1.25 + pt.phase * 18.0);
      ctx.globalAlpha = Math.max(0.12, Math.min(1, (pt.a / 255) * 1.05 * shimmer));
      ctx.fillStyle = "rgb(" + pt.r + "," + pt.g + "," + pt.b + ")";
      ctx.fillRect(px, py, pointSize, pointSize);
    }

    ctx.globalAlpha = 1;
    ctx.globalCompositeOperation = "source-over";
  }

  function frame() {
    raf = null;
    if (!visible || document.hidden || reduceMotion) return;
    draw(performance.now() / 1000);
    raf = window.requestAnimationFrame(frame);
  }

  function wake() {
    if (reduceMotion || raf !== null) return;
    raf = window.requestAnimationFrame(frame);
  }

  function prepareParticles() {
    var off = document.createElement("canvas");
    off.width = image.naturalWidth || 255;
    off.height = image.naturalHeight || 548;
    var offctx = off.getContext("2d", { willReadFrequently: true });
    if (!offctx) return;
    offctx.drawImage(image, 0, 0, off.width, off.height);

    var data;
    try {
      data = offctx.getImageData(0, 0, off.width, off.height).data;
    } catch (error) {
      return;
    }

    var mobile = window.innerWidth < 760;
    var step = mobile ? 2 : 1;
    var candidates = [];
    for (var y = 0; y < off.height; y += step) {
      for (var x = 0; x < off.width; x += step) {
        var index = (y * off.width + x) * 4;
        var r = data[index];
        var g = data[index + 1];
        var b = data[index + 2];
        var a = data[index + 3];
        if (a > 32 && (r + g + b) > 125) {
          candidates.push({ x: x, y: y, r: r, g: g, b: b, a: a, phase: Math.random() });
        }
      }
    }

    var max = mobile ? 3400 : window.innerWidth < 1100 ? 6400 : 9500;
    if (candidates.length > max) {
      var stride = candidates.length / max;
      var picked = [];
      for (var i = 0; i < max; i += 1) {
        picked.push(candidates[Math.floor(i * stride)]);
      }
      candidates = picked;
    }
    particles = candidates;

    if (!particles.length) return;

    tugu.classList.add("is-animated");
    resize();
  }

  image.addEventListener("load", prepareParticles);
  image.addEventListener("error", function () {
    tugu.classList.remove("is-animated");
  });
  image.src = source;
  if (image.complete && image.naturalWidth) {
    prepareParticles();
  }

  if ("ResizeObserver" in window) {
    var ro = new ResizeObserver(function () {
      if (particles.length) resize();
    });
    ro.observe(footer);
  } else {
    window.addEventListener("resize", function () {
      if (particles.length) resize();
    });
  }

  if (!reduceMotion && "IntersectionObserver" in window) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          visible = entry.isIntersecting;
          if (visible) wake();
        });
      },
      { rootMargin: "100px 0px" }
    );
    observer.observe(footer);
  }

  document.addEventListener("visibilitychange", function () {
    if (!document.hidden) wake();
  });
})();
