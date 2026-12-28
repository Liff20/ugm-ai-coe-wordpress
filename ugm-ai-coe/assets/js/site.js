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

/* Digital Tugu footer: procedural point-cloud monument + orbital rings. */
(function () {
  "use strict";

  var root = document.querySelector("[data-tugu-footer]");
  if (!root) return;

  var canvas = root.querySelector("[data-tugu-canvas]");
  if (!canvas) return;

  var reduceMotion =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function showFallback() {
    root.classList.remove("is-ready");
    root.classList.add("is-fallback");
  }

  if (reduceMotion || !window.THREE) {
    showFallback();
    return;
  }

  var renderer;
  try {
    renderer = new THREE.WebGLRenderer({
      canvas: canvas,
      alpha: true,
      antialias: true,
      powerPreference: "high-performance"
    });
  } catch (error) {
    showFallback();
    return;
  }

  var isMobile = window.matchMedia("(max-width: 760px)").matches;
  var density = isMobile ? 0.56 : window.innerWidth < 1100 ? 0.78 : 1;

  renderer.setClearColor(0x000000, 0);
  renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));

  var scene = new THREE.Scene();
  var camera = new THREE.PerspectiveCamera(30, 1, 0.1, 100);
  camera.position.set(0, 3.15, 11.2);
  camera.lookAt(0, 2.35, 0);

  var monument = new THREE.Group();
  monument.rotation.y = -0.38;
  scene.add(monument);

  var palette = {
    white: new THREE.Color("#eaf3ff"),
    cyan: new THREE.Color("#43d9ff"),
    blue: new THREE.Color("#287bff"),
    gold: new THREE.Color("#e6b325"),
    soft: new THREE.Color("#a9dcf1"),
    deep: new THREE.Color("#1c62d6")
  };

  var chunks = {
    positions: [],
    colors: [],
    phases: [],
    sizes: []
  };

  function rnd(min, max) {
    return min + Math.random() * (max - min);
  }

  function count(n) {
    return Math.max(1, Math.round(n * density));
  }

  function addPoint(x, y, z, color, size) {
    var jitter = 0.006;
    chunks.positions.push(
      x + rnd(-jitter, jitter),
      y + rnd(-jitter, jitter),
      z + rnd(-jitter, jitter)
    );
    chunks.colors.push(color.r, color.g, color.b);
    chunks.phases.push(Math.random());
    chunks.sizes.push(size || 1);
  }

  function mixColor(a, b, t) {
    return a.clone().lerp(b, Math.max(0, Math.min(1, t)));
  }

  function addBoxTier(half, y0, y1, points, topColor, sideColor, size) {
    var total = count(points);
    for (var i = 0; i < total; i += 1) {
      var face = Math.floor(Math.random() * 5);
      var x;
      var y;
      var z;
      var tone;
      if (face === 0) {
        x = rnd(-half, half);
        z = rnd(-half, half);
        y = y1;
        tone = 0.25;
      } else if (face === 1) {
        x = -half;
        y = rnd(y0, y1);
        z = rnd(-half, half);
        tone = 0.8;
      } else if (face === 2) {
        x = half;
        y = rnd(y0, y1);
        z = rnd(-half, half);
        tone = 0.6;
      } else if (face === 3) {
        x = rnd(-half, half);
        y = rnd(y0, y1);
        z = half;
        tone = 0.35;
      } else {
        x = rnd(-half, half);
        y = rnd(y0, y1);
        z = -half;
        tone = 0.75;
      }
      addPoint(x, y, z, mixColor(topColor, sideColor, tone), size);
    }
  }

  function addTaper(halfBottom, halfTop, y0, y1, points, c1, c2, size) {
    var total = count(points);
    for (var i = 0; i < total; i += 1) {
      var t = Math.random();
      var y = y0 + (y1 - y0) * t;
      var half = halfBottom + (halfTop - halfBottom) * t;
      var u = rnd(-half, half);
      var face = Math.floor(Math.random() * 4);
      var x;
      var z;
      if (face === 0) {
        x = -half;
        z = u;
      } else if (face === 1) {
        x = half;
        z = u;
      } else if (face === 2) {
        z = half;
        x = u;
      } else {
        z = -half;
        x = u;
      }
      addPoint(x, y, z, mixColor(c1, c2, t), size);
    }
  }

  function addEdges(halfBottom, halfTop, y0, y1, points, color, size) {
    var signs = [
      [-1, -1],
      [1, -1],
      [1, 1],
      [-1, 1]
    ];
    var perEdge = Math.max(4, Math.round(points / 4));
    signs.forEach(function (sign) {
      for (var i = 0; i < count(perEdge); i += 1) {
        var t = Math.random();
        var half = halfBottom + (halfTop - halfBottom) * t;
        var y = y0 + (y1 - y0) * t;
        addPoint(sign[0] * half, y, sign[1] * half, color, size);
      }
    });
  }

  function addBand(y, half, points, color, size) {
    var total = count(points);
    for (var i = 0; i < total; i += 1) {
      var side = Math.floor(Math.random() * 4);
      var u = rnd(-half, half);
      var x = side % 2 === 0 ? -half : half;
      var z = u;
      if (side > 1) {
        x = u;
        z = side === 2 ? half : -half;
      }
      addPoint(x, y + rnd(-0.008, 0.008), z, color, size);
    }
  }

  function addSpire(y0, y1, radius, points, color, size) {
    var total = count(points);
    for (var i = 0; i < total; i += 1) {
      var t = Math.random();
      var y = y0 + (y1 - y0) * t;
      var r = radius * (1 - t * 0.35);
      var angle = Math.random() * Math.PI * 2;
      addPoint(Math.cos(angle) * r, y, Math.sin(angle) * r, color, size);
    }
  }

  // Stepped base and plinth.
  addBoxTier(1.32, 0, 0.13, 520, palette.blue, palette.deep, 1.05);
  addBoxTier(1.02, 0.13, 0.3, 430, palette.cyan, palette.blue, 1);
  addBoxTier(0.8, 0.3, 0.48, 340, palette.soft, palette.blue, 0.95);
  addBoxTier(0.58, 0.48, 0.8, 280, palette.white, palette.soft, 0.95);
  addBand(0.13, 1.32, 170, palette.cyan, 0.85);
  addBand(0.3, 1.02, 140, palette.blue, 0.8);
  addBand(0.5, 0.8, 120, palette.white, 0.8);

  // Tapered white shaft and its gold bands.
  addTaper(0.5, 0.34, 0.8, 3.12, 1550, palette.white, palette.soft, 1.05);
  addEdges(0.5, 0.34, 0.8, 3.12, 300, palette.cyan, 0.9);
  addBand(0.86, 0.52, 110, palette.gold, 1.1);
  addBand(1.0, 0.49, 100, palette.cyan, 0.85);
  addBand(2.92, 0.37, 95, palette.white, 0.85);
  addBand(3.1, 0.35, 120, palette.gold, 1.05);

  // Crown slabs.
  addBoxTier(0.48, 3.12, 3.25, 190, palette.white, palette.soft, 1);
  addBoxTier(0.41, 3.25, 3.37, 160, palette.soft, palette.blue, 0.95);
  addBoxTier(0.34, 3.37, 3.46, 130, palette.white, palette.soft, 0.95);
  addBand(3.37, 0.42, 75, palette.gold, 1);

  // Open pavilion: four pillars and a tapered roof.
  var pillarPositions = [
    [-0.26, -0.26],
    [0.26, -0.26],
    [0.26, 0.26],
    [-0.26, 0.26]
  ];
  pillarPositions.forEach(function (pos) {
    var half = 0.035;
    for (var i = 0; i < count(65); i += 1) {
      var y = rnd(3.46, 3.96);
      var side = Math.floor(Math.random() * 4);
      var x = pos[0];
      var z = pos[1];
      if (side === 0) x += half;
      else if (side === 1) x -= half;
      else if (side === 2) z += half;
      else z -= half;
      addPoint(x, y, z, palette.white, 0.8);
    }
  });
  addBand(3.46, 0.34, 70, palette.white, 0.8);
  addTaper(0.42, 0.05, 3.96, 4.34, 520, palette.soft, palette.cyan, 1);
  addEdges(0.42, 0.05, 3.96, 4.34, 140, palette.gold, 0.95);

  // Golden finial and small rings.
  addBoxTier(0.09, 4.32, 4.42, 70, palette.gold, palette.blue, 1);
  addSpire(4.42, 5.02, 0.055, 300, palette.gold, 1.1);
  addBand(4.56, 0.1, 35, palette.cyan, 0.85);
  addBand(4.72, 0.075, 28, palette.gold, 0.9);

  var geometry = new THREE.BufferGeometry();
  geometry.setAttribute("position", new THREE.Float32BufferAttribute(chunks.positions, 3));
  geometry.setAttribute("aColor", new THREE.Float32BufferAttribute(chunks.colors, 3));
  geometry.setAttribute("aPhase", new THREE.Float32BufferAttribute(chunks.phases, 1));
  geometry.setAttribute("aSize", new THREE.Float32BufferAttribute(chunks.sizes, 1));

  var pointMaterial = new THREE.ShaderMaterial({
    uniforms: {
      uTime: { value: 0 },
      uPixelRatio: { value: renderer.getPixelRatio() }
    },
    vertexShader: [
      "attribute vec3 aColor;",
      "attribute float aPhase;",
      "attribute float aSize;",
      "uniform float uTime;",
      "uniform float uPixelRatio;",
      "varying vec3 vColor;",
      "void main() {",
      "  vColor = aColor;",
      "  vec3 p = position;",
      "  p.y += sin(uTime * 0.55 + aPhase * 6.2831) * 0.007;",
      "  p.x += sin(uTime * 0.42 + aPhase * 11.0) * 0.005;",
      "  p.z += cos(uTime * 0.47 + aPhase * 8.0) * 0.005;",
      "  vec4 mv = modelViewMatrix * vec4(p, 1.0);",
      "  float shimmer = 0.82 + 0.28 * sin(uTime * 1.15 + aPhase * 20.0);",
      "  gl_PointSize = aSize * shimmer * uPixelRatio * (24.0 / -mv.z);",
      "  gl_Position = projectionMatrix * mv;",
      "}"
    ].join("\n"),
    fragmentShader: [
      "varying vec3 vColor;",
      "void main() {",
      "  vec2 c = gl_PointCoord - 0.5;",
      "  float d = length(c);",
      "  if (d > 0.5) discard;",
      "  float a = smoothstep(0.5, 0.06, d);",
      "  gl_FragColor = vec4(vColor, a * 0.86);",
      "}"
    ].join("\n"),
    transparent: true,
    depthWrite: false,
    blending: THREE.AdditiveBlending
  });

  var points = new THREE.Points(geometry, pointMaterial);
  points.frustumCulled = false;
  monument.add(points);

  // Orbital rings beneath the monument.
  var ringGroup = new THREE.Group();
  ringGroup.position.y = -0.02;
  scene.add(ringGroup);

  var ringDefs = [
    { rx: 1.55, rz: 0.82, color: 0x43d9ff, opacity: 0.24, speed: 0.12, dots: 36, dotSize: 0.032 },
    { rx: 1.98, rz: 1.02, color: 0x287bff, opacity: 0.18, speed: -0.085, dots: 42, dotSize: 0.028 },
    { rx: 2.42, rz: 1.23, color: 0xe6b325, opacity: 0.11, speed: 0.055, dots: 28, dotSize: 0.025 }
  ];
  var rings = [];

  function ellipsePoint(rx, rz, angle) {
    return new THREE.Vector3(Math.cos(angle) * rx, 0, Math.sin(angle) * rz);
  }

  ringDefs.forEach(function (def) {
    var ring = new THREE.Group();

    var curve = new THREE.EllipseCurve(0, 0, def.rx, def.rz, 0, Math.PI * 2, false, 0);
    var lineGeometry = new THREE.BufferGeometry().setFromPoints(
      curve.getPoints(isMobile ? 90 : 150).map(function (p) {
        return new THREE.Vector3(p.x, 0, p.y);
      })
    );
    var lineMaterial = new THREE.LineBasicMaterial({
      color: def.color,
      transparent: true,
      opacity: def.opacity,
      blending: THREE.AdditiveBlending,
      depthWrite: false
    });
    ring.add(new THREE.LineLoop(lineGeometry, lineMaterial));

    var arcCurve = new THREE.EllipseCurve(0, 0, def.rx, def.rz, 0, Math.PI * 0.72, false, 0);
    var arcGeometry = new THREE.BufferGeometry().setFromPoints(
      arcCurve.getPoints(isMobile ? 33 : 56).map(function (p) {
        return new THREE.Vector3(p.x, 0, p.y);
      })
    );
    var arcMaterial = new THREE.LineBasicMaterial({
      color: def.color,
      transparent: true,
      opacity: Math.min(0.9, def.opacity * 3.5),
      blending: THREE.AdditiveBlending,
      depthWrite: false
    });
    ring.add(new THREE.Line(arcGeometry, arcMaterial));

    var dotPositions = [];
    var dotTotal = count(def.dots);
    for (var i = 0; i < dotTotal; i += 1) {
      var angle = (i / dotTotal) * Math.PI * 2;
      var p = ellipsePoint(def.rx, def.rz, angle);
      dotPositions.push(p.x, 0, p.z);
    }
    var dotGeometry = new THREE.BufferGeometry();
    dotGeometry.setAttribute("position", new THREE.Float32BufferAttribute(dotPositions, 3));
    var dotMaterial = new THREE.PointsMaterial({
      color: def.color,
      size: def.dotSize,
      transparent: true,
      opacity: 0.9,
      sizeAttenuation: true,
      blending: THREE.AdditiveBlending,
      depthWrite: false
    });
    ring.add(new THREE.Points(dotGeometry, dotMaterial));

    ring.rotation.x = 0.06;
    ringGroup.add(ring);
    rings.push({ group: ring, speed: def.speed });
  });

  function resize() {
    var w = canvas.clientWidth || root.clientWidth || 280;
    var h = canvas.clientHeight || root.clientHeight || 330;
    renderer.setSize(w, h, false);
    camera.aspect = w / Math.max(1, h);
    camera.updateProjectionMatrix();
    pointMaterial.uniforms.uPixelRatio.value = renderer.getPixelRatio();
  }

  resize();
  root.classList.add("is-ready");

  var visible = true;
  var raf = null;
  var clock = new THREE.Clock();

  function frame() {
    raf = null;
    if (!visible || document.hidden) return;

    var elapsed = clock.getElapsedTime();
    pointMaterial.uniforms.uTime.value = elapsed;
    monument.position.y = Math.sin(elapsed * 0.45) * 0.018;
    rings.forEach(function (ring) {
      ring.group.rotation.y += ring.speed * 0.016;
    });
    ringGroup.position.y = -0.02 + Math.sin(elapsed * 0.5) * 0.01;

    renderer.render(scene, camera);
    raf = window.requestAnimationFrame(frame);
  }

  function wake() {
    if (raf === null) {
      raf = window.requestAnimationFrame(frame);
    }
  }

  if ("IntersectionObserver" in window) {
    var observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          visible = entry.isIntersecting;
          if (visible) wake();
        });
      },
      { rootMargin: "120px 0px" }
    );
    observer.observe(root);
  }

  document.addEventListener("visibilitychange", function () {
    if (!document.hidden) wake();
  });

  if ("ResizeObserver" in window) {
    var ro = new ResizeObserver(function () {
      resize();
      wake();
    });
    ro.observe(canvas);
  } else {
    window.addEventListener("resize", function () {
      resize();
      wake();
    });
  }

  canvas.addEventListener("webglcontextlost", function (event) {
    event.preventDefault();
    showFallback();
  });

  wake();
})();
