document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.js-example-toggle').forEach(toggle => {
    toggle.addEventListener('click', () => {
      toggle.closest('.example')?.classList.toggle('is-open');
    });
  });
});