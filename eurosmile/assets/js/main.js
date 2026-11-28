/* Eurosmile: cabecera al hacer scroll, menú móvil, recenzii en carrusel, aparición suave y enlaces a casos/tarifas */
(() => {
  const header = document.querySelector("[data-header]");
  const solid = header && header.hasAttribute("data-solid");
  const onScroll = () => header && header.classList.toggle("is-scrolled", solid || window.scrollY > 40);
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  // Menú móvil
  const btn = document.querySelector("[data-menu-btn]");
  const menu = document.querySelector("[data-menu]");
  const setMenu = (open) => {
    if (!btn || !menu) return;
    btn.setAttribute("aria-expanded", String(open));
    menu.hidden = !open;
    header.classList.toggle("menu-open", open);
  };
  btn?.addEventListener("click", () => setMenu(btn.getAttribute("aria-expanded") !== "true"));
  menu?.addEventListener("click", (e) => { if (e.target.closest("a")) setMenu(false); });
  document.addEventListener("keydown", (e) => { if (e.key === "Escape") setMenu(false); });
  window.matchMedia("(min-width: 1080px)").addEventListener("change", (e) => { if (e.matches) setMenu(false); });

  // Enlaces a un caso oculto o a una categoría de tarifas: abre el <details> antes de saltar
  const openTarget = (hash) => {
    const el = hash && hash.length > 1 && document.getElementById(decodeURIComponent(hash.slice(1)));
    if (!el) return;
    let p = el.closest("details");
    while (p) { p.open = true; p = p.parentElement.closest("details"); }
    if (el.tagName === "DETAILS") el.open = true;
  };
  document.addEventListener("click", (e) => {
    const a = e.target.closest('a[href^="#"]');
    if (a) openTarget(a.getAttribute("href"));
  });
  openTarget(location.hash);

  // Recenzii
  const slider = document.querySelector("[data-slider]");
  if (slider) {
    const slides = [...slider.querySelectorAll("[data-slide]")];
    const dots = [...slider.querySelectorAll("[data-dot]")];
    let i = 0, timer;
    const show = (n) => {
      i = (n + slides.length) % slides.length;
      slides.forEach((s, k) => { s.classList.toggle("is-active", k === i); s.setAttribute("aria-hidden", String(k !== i)); });
      dots.forEach((d, k) => d.setAttribute("aria-current", String(k === i)));
    };
    const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const start = () => { if (!reduce) { clearInterval(timer); timer = setInterval(() => show(i + 1), 7000); } };
    dots.forEach((d, k) => d.addEventListener("click", () => { show(k); start(); }));
    slider.addEventListener("mouseenter", () => clearInterval(timer));
    slider.addEventListener("mouseleave", start);
    slider.addEventListener("focusin", () => clearInterval(timer));
    show(0); start();
  }

  // Comparador antes/después: ratón y dedo arrastran; el teclado usa el range oculto
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  document.querySelectorAll("[data-ba]").forEach((ba) => {
    const before = ba.querySelector(".ba-before");
    const handle = ba.querySelector(".ba-handle");
    const range = ba.querySelector(".ba-range");
    let hint = null;
    const set = (pos) => {
      pos = Math.min(100, Math.max(0, pos));
      before.style.clipPath = `inset(0 ${100 - pos}% 0 0)`;
      handle.style.transform = `translateX(${pos - 100}%)`;
      range.value = Math.round(pos);
      range.setAttribute("aria-valuetext", `${Math.round(pos)}% înainte`);
    };
    const stopHint = () => { if (hint) { hint.forEach((a) => a.cancel()); hint = null; } };
    const fromEvent = (e) => { const r = ba.getBoundingClientRect(); return (e.clientX - r.left) / r.width * 100; };
    ba.addEventListener("pointerdown", (e) => {
      stopHint();
      ba.setPointerCapture(e.pointerId);
      ba.classList.add("is-drag");
      if (e.pointerType === "mouse") set(fromEvent(e)); // con el dedo no salta: así se puede hacer scroll encima
    });
    ba.addEventListener("pointermove", (e) => { if (ba.hasPointerCapture(e.pointerId)) set(fromEvent(e)); });
    ["pointerup", "pointercancel"].forEach((t) => ba.addEventListener(t, () => ba.classList.remove("is-drag")));
    range.addEventListener("input", () => { stopHint(); set(+range.value); });
    set(50);

    // Pista, una vez al verlo: la barra va sola al 65 % y vuelve, para que se note que se arrastra
    if (reduceMotion || !("IntersectionObserver" in window) || !before.animate) return;
    const io = new IntersectionObserver(([en]) => {
      if (!en.isIntersecting) return;
      io.disconnect();
      const E = "cubic-bezier(.77,0,.175,1)";
      const opts = { duration: 900, delay: 300 };
      hint = [
        before.animate([{ clipPath: "inset(0 50% 0 0)", easing: E }, { clipPath: "inset(0 35% 0 0)", easing: E }, { clipPath: "inset(0 50% 0 0)" }], opts),
        handle.animate([{ transform: "translateX(-50%)", easing: E }, { transform: "translateX(-35%)", easing: E }, { transform: "translateX(-50%)" }], opts),
      ];
      hint[0].onfinish = () => { hint = null; };
    }, { threshold: .6 });
    io.observe(ba);
  });

  // Fotos de un caso lado a lado: cada una ancha según su forma, así salen igual de altas y sin franjas negras
  document.querySelectorAll(".case-photos > figure, .photo-row > figure").forEach((fig) => {
    const img = fig.querySelector("img");
    const w = +img.getAttribute("width"), h = +img.getAttribute("height");
    if (w && h) fig.style.setProperty("--ar", (w / h).toFixed(3));
  });

  // Foto ampliada: cualquier foto de un caso o de sus etapas se abre a pantalla completa; se cierra tocando
  const lb = document.getElementById("lb");
  if (lb && lb.showModal) {
    const lbImg = lb.querySelector("img");
    const lbCap = lb.querySelector(".lb-cap");
    const thumbs = document.querySelectorAll(".case-photos img, .stages img");
    thumbs.forEach((img) => {
      img.tabIndex = 0;
      img.setAttribute("role", "button");
      img.setAttribute("aria-label", `${img.alt}. Mărește fotografia`);
    });
    const open = (img) => {
      lbImg.src = img.currentSrc || img.src;
      lbImg.alt = img.alt;
      lbImg.style.setProperty("--max", `${img.naturalWidth * 2}px`);
      const label = img.closest("figure")?.querySelector("figcaption")?.textContent;
      const title = img.closest(".case")?.querySelector("h3")?.textContent;
      lbCap.textContent = [label, title].filter(Boolean).join(" · ");
      lb.showModal();
    };
    document.addEventListener("click", (e) => {
      const img = e.target.closest(".case-photos img, .stages img");
      if (img) open(img);
    });
    document.addEventListener("keydown", (e) => {
      const img = e.target.closest && e.target.closest(".case-photos img, .stages img");
      if (img && (e.key === "Enter" || e.key === " ")) { e.preventDefault(); open(img); }
    });
    lb.addEventListener("click", () => lb.close());
  }

  // Filas de tratamientos: la foto se descubre una sola vez, cuando ya se ve un cuarto de la fila
  const rows = document.querySelectorAll(".row");
  if ("IntersectionObserver" in window) {
    const ro = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (en.isIntersecting) { en.target.classList.add("is-in"); ro.unobserve(en.target); }
    }), { threshold: .25 });
    rows.forEach((r) => ro.observe(r));
  } else rows.forEach((r) => r.classList.add("is-in"));

  // Aparición suave
  const items = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window) {
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (en.isIntersecting) { en.target.classList.add("is-in"); io.unobserve(en.target); }
    }), { rootMargin: "0px 0px -8% 0px", threshold: .08 });
    items.forEach((el) => io.observe(el));
  } else items.forEach((el) => el.classList.add("is-in"));

  // Enlace activo en el menú
  const links = [...document.querySelectorAll('.nav a[href^="#"]')];
  const secs = links.map((a) => document.getElementById(a.getAttribute("href").slice(1))).filter(Boolean);
  if (secs.length && "IntersectionObserver" in window) {
    const so = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (!en.isIntersecting) return;
      links.forEach((a) => a.setAttribute("aria-current", String(a.getAttribute("href") === "#" + en.target.id)));
    }), { rootMargin: "-45% 0px -50% 0px" });
    secs.forEach((s) => so.observe(s));
  }
})();
