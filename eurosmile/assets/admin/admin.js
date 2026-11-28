/* Panel «Conținut site»: añadir, mover y borrar elementos, y elegir fotos de la biblioteca de medios */
(() => {
  const form = document.querySelector(".es-admin form");
  if (!form) return;
  let serial = Date.now();

  const pickImage = (box) => {
    const frame = wp.media({ title: "Alege fotografia", button: { text: "Folosește fotografia" }, library: { type: "image" }, multiple: false });
    frame.on("select", () => {
      const file = frame.state().get("selection").first().toJSON();
      box.querySelector("input").value = file.id;
      const img = box.querySelector("img");
      img.src = file.sizes?.medium?.url || file.url;
      img.hidden = false;
    });
    frame.open();
  };

  form.addEventListener("click", (e) => {
    const btn = e.target.closest("button");
    if (!btn) return;
    const item = btn.closest(".es-item");

    if (btn.matches(".es-add")) {
      e.preventDefault();
      const rep = btn.closest(".es-repeater");
      const tpl = rep.querySelector(":scope > template");
      const slot = rep.dataset.slot;
      const holder = document.createElement("div");
      holder.innerHTML = tpl.innerHTML.split(slot).join(String(serial++));
      const fresh = holder.firstElementChild;
      fresh.open = true;
      rep.querySelector(":scope > .es-items").append(fresh);
      fresh.querySelector("input:not([type=hidden]),textarea")?.focus();
    } else if (btn.matches(".es-up")) {
      e.preventDefault();
      item.previousElementSibling?.before(item);
    } else if (btn.matches(".es-down")) {
      e.preventDefault();
      item.nextElementSibling?.after(item);
    } else if (btn.matches(".es-remove")) {
      e.preventDefault();
      if (window.confirm("Ștergeți acest element? Se pierde definitiv după salvare.")) item.remove();
    } else if (btn.matches(".es-pick")) {
      e.preventDefault();
      pickImage(btn.closest(".es-image"));
    } else if (btn.matches(".es-clear")) {
      e.preventDefault();
      const box = btn.closest(".es-image");
      box.querySelector("input").value = "";
      box.querySelector("img").hidden = true;
    }
  });

  // Avisa si se sale de la página sin guardar
  let dirty = false;
  form.addEventListener("input", () => { dirty = true; });
  form.addEventListener("click", (e) => { if (e.target.closest(".es-add,.es-up,.es-down,.es-remove,.es-pick,.es-clear")) dirty = true; });
  form.addEventListener("submit", () => { dirty = false; });
  window.addEventListener("beforeunload", (e) => { if (dirty) e.preventDefault(); });
})();
