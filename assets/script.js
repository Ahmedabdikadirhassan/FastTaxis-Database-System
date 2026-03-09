// (optional) confirm delete links
document.addEventListener("click", (e) => {
  const el = e.target.closest("[data-confirm]");
  if (!el) return;
  const msg = el.getAttribute("data-confirm") || "Are you sure?";
  if (!confirm(msg)) e.preventDefault();
});