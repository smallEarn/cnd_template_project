const header = document.querySelector('.siteHeader');
const openBtn = document.querySelector('.menuToggle');
const closeBtn = document.querySelector('.menuClose');
const nav = document.querySelector('.mainNav');

openBtn?.addEventListener('click', () => header?.classList.add('is-open'));
closeBtn?.addEventListener('click', () => header?.classList.remove('is-open'));

// close when tapping overlay area
nav?.addEventListener('click', (e) => {
  if (e.target === nav) header?.classList.remove('is-open');
});
