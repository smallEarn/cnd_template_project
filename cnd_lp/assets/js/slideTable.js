document.addEventListener("DOMContentLoaded", () => {
  const root = document.querySelector(".overview__slideTable");
  if (!root) return;

  const slides = root.querySelectorAll(".photoCard");
  const prevBtn = root.querySelector(".pager__btn[aria-label='前の写真']");
  const nextBtn = root.querySelector(".pager__btn[aria-label='次の写真']");
  const currentEl = root.querySelector(".pager__current");
  const totalEl = root.querySelector(".pager__total");

  let index = 0;
  const total = slides.length;

  totalEl.textContent = total;

  function update() {
    slides.forEach((slide, i) => {
      slide.classList.toggle("is-active", i === index);
    });
    currentEl.textContent = index + 1;
  }

  prevBtn.addEventListener("click", () => {
    index = (index - 1 + total) % total;
    update();
  });

  nextBtn.addEventListener("click", () => {
    index = (index + 1) % total;
    update();
  });

  update();
});