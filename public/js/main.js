/* Frank Ibrahim · Farmers Insurance — interactions */
(function () {
  "use strict";

  /* ---- Sticky header ---- */
  var header = document.querySelector(".header");
  function onScroll() {
    if (!header) return;
    if (window.scrollY > 20) header.classList.add("scrolled");
    else header.classList.remove("scrolled");
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  onScroll();

  /* ---- Mobile nav ---- */
  var toggle = document.querySelector(".nav-toggle");
  var body = document.body;
  if (toggle) {
    toggle.addEventListener("click", function () {
      body.classList.toggle("nav-open");
    });
  }
  document.querySelectorAll(".nav-links a, .nav-scrim").forEach(function (el) {
    el.addEventListener("click", function () { body.classList.remove("nav-open"); });
  });

  /* ---- Scroll reveal ---- */
  var reveals = document.querySelectorAll("[data-reveal]");
  if ("IntersectionObserver" in window && reveals.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); }
      });
    }, { threshold: 0.12, rootMargin: "0px 0px -60px 0px" });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add("in"); });
  }

  /* ---- Count-up stats ---- */
  var counters = document.querySelectorAll("[data-count]");
  function animateCount(el) {
    var target = parseFloat(el.getAttribute("data-count"));
    var suffix = el.getAttribute("data-suffix") || "";
    var prefix = el.getAttribute("data-prefix") || "";
    var dec = (target % 1 !== 0) ? 1 : 0;
    var start = 0, dur = 1600, t0 = null;
    function step(ts) {
      if (!t0) t0 = ts;
      var p = Math.min((ts - t0) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      var val = (start + (target - start) * eased).toFixed(dec);
      el.textContent = prefix + Number(val).toLocaleString() + suffix;
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }
  if ("IntersectionObserver" in window && counters.length) {
    var cio = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { animateCount(e.target); cio.unobserve(e.target); }
      });
    }, { threshold: 0.6 });
    counters.forEach(function (el) { cio.observe(el); });
  }

  /* ---- Accordion ---- */
  document.querySelectorAll(".acc-q").forEach(function (q) {
    q.addEventListener("click", function () {
      var acc = q.closest(".acc");
      var ans = acc.querySelector(".acc-a");
      var open = acc.classList.contains("open");
      if (open) {
        acc.classList.remove("open");
        ans.style.maxHeight = null;
      } else {
        acc.classList.add("open");
        ans.style.maxHeight = ans.scrollHeight + "px";
      }
    });
  });

  /* ---- Coverage chips ---- */
  document.querySelectorAll(".chip").forEach(function (chip) {
    var input = chip.querySelector("input");
    chip.addEventListener("click", function () {
      if (input) { input.checked = !input.checked; }
      chip.classList.toggle("on");
    });
  });

  /* ---- Multi-step form wizard ---- */
  document.querySelectorAll("form[data-wizard]").forEach(function (form) {
    var steps = Array.prototype.slice.call(form.querySelectorAll(".form-step"));
    if (!steps.length) return;
    var bar = form.querySelector(".wiz-bar");
    var curLabel = form.querySelector(".wiz-cur");
    var totalLabel = form.querySelector(".wiz-total");
    var back = form.querySelector(".wiz-back");
    var next = form.querySelector(".wiz-next");
    var submit = form.querySelector(".wiz-submit");
    var i = 0;
    if (totalLabel) totalLabel.textContent = steps.length;

    function render() {
      steps.forEach(function (s, idx) { s.classList.toggle("active", idx === i); });
      if (bar) bar.style.width = ((i + 1) / steps.length * 100) + "%";
      if (curLabel) curLabel.textContent = i + 1;
      if (back) back.style.display = i === 0 ? "none" : "";
      if (next) next.style.display = i === steps.length - 1 ? "none" : "";
      if (submit) submit.style.display = i === steps.length - 1 ? "" : "none";
    }
    function stepValid() {
      var fields = steps[i].querySelectorAll("input, select, textarea");
      for (var k = 0; k < fields.length; k++) {
        if (!fields[k].checkValidity()) { fields[k].reportValidity(); return false; }
      }
      return true;
    }
    function scrollTop() {
      var card = form.closest(".contact-form-card") || form.closest(".form-wrap") || form;
      var y = card.getBoundingClientRect().top + window.scrollY - 100;
      window.scrollTo({ top: y, behavior: "smooth" });
    }
    if (next) next.addEventListener("click", function () {
      if (stepValid()) { i = Math.min(i + 1, steps.length - 1); render(); scrollTop(); }
    });
    if (back) back.addEventListener("click", function () {
      i = Math.max(i - 1, 0); render(); scrollTop();
    });
    // Enter advances instead of submitting (except on last step / textareas)
    form.addEventListener("keydown", function (e) {
      if (e.key === "Enter" && e.target.tagName !== "TEXTAREA" && i < steps.length - 1) {
        e.preventDefault();
        if (next) next.click();
      }
    });
    render();
  });

  /* ---- Fake form submit (front-end demo) ---- */
  document.querySelectorAll("form[data-demo]").forEach(function (form) {
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      var wrap = form.closest(".form-wrap") || form.parentNode;
      var success = wrap.querySelector(".form-success");
      form.style.display = "none";
      if (success) {
        success.classList.add("show");
        success.scrollIntoView({ behavior: "smooth", block: "center" });
      }
    });
  });

  /* ---- Quote confirmation modal ---- */
  var quoteModal = document.getElementById("quoteModal");
  if (quoteModal) {
    var lastFocus = document.activeElement;
    document.body.style.overflow = "hidden";

    var closeModal = function () {
      quoteModal.classList.add("closing");
      document.body.style.overflow = "";
      window.setTimeout(function () {
        quoteModal.remove();
        if (lastFocus && lastFocus.focus) lastFocus.focus();
      }, 200);
      // Drop the #quote hash so a refresh doesn't re-anchor onto a dismissed modal
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, "", window.location.pathname);
      }
    };

    quoteModal.querySelectorAll("[data-modal-close]").forEach(function (btn) {
      btn.addEventListener("click", closeModal);
    });
    quoteModal.addEventListener("click", function (e) {
      if (e.target === quoteModal) closeModal();
    });
    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape" && document.body.contains(quoteModal)) closeModal();
    });

    var ok = quoteModal.querySelector(".quote-modal-ok");
    if (ok) ok.focus();
  }

  /* ---- Tabs (coverage) ---- */
  document.querySelectorAll(".tabs").forEach(function (tabs) {
    var btns = tabs.querySelectorAll(".tab-btn");
    var panels = tabs.querySelectorAll(".tab-panel");
    btns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        var id = btn.getAttribute("data-tab");
        btns.forEach(function (b) { b.classList.remove("active"); });
        panels.forEach(function (p) { p.classList.remove("active"); });
        btn.classList.add("active");
        var panel = tabs.querySelector("#tab-" + id);
        if (panel) panel.classList.add("active");
      });
    });
  });

  /* ---- Footer year ---- */
  var yr = document.getElementById("year");
  if (yr) yr.textContent = new Date().getFullYear();
})();
