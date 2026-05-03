// Frontend entry point.
// Keep this file thin. Once it grows, split into src/js/modules/.

document.addEventListener('DOMContentLoaded', () => {
  const yearEl = document.getElementById('year');
  if (yearEl) {
    yearEl.textContent = new Date().getFullYear();
  }
});
