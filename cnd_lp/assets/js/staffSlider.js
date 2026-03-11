// staff-slider.js
(() => {
  const root = document.querySelector("[data-staff-slider]");
  if (!root) return;

  const track = root.querySelector("[data-track]");
  const prevBtn = root.querySelector("[data-prev]");
  const nextBtn = root.querySelector("[data-next]");

  let index = 0;
  let perView = 3;
  let slideStep = 0;
  let maxIndex = 0;

  const clamp = (n, min, max) => Math.max(min, Math.min(max, n));

  const calc = () => {
    const slides = Array.from(track.children);
    if (!slides.length) return;

    const w = window.innerWidth;
    perView = w <= 640 ? 1 : w <= 980 ? 2 : 3;

    // step = slide width + gap
    const first = slides[0];
    const slideWidth = first.getBoundingClientRect().width;
    const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || "0");
    slideStep = slideWidth + gap;

    maxIndex = Math.max(0, slides.length - perView);
    index = clamp(index, 0, maxIndex);

    update();
  };

  const update = () => {
    track.style.transform = `translateX(${-index * slideStep}px)`;
    prevBtn.disabled = index <= 0;
    nextBtn.disabled = index >= maxIndex;
  };

  prevBtn.addEventListener("click", () => {
    index = clamp(index - 1, 0, maxIndex);
    update();
  });

  nextBtn.addEventListener("click", () => {
    index = clamp(index + 1, 0, maxIndex);
    update();
  });

  window.addEventListener("resize", () => {
    // small debounce
    clearTimeout(window.__staffResizeTimer);
    window.__staffResizeTimer = setTimeout(calc, 120);
  });

  // init
  calc();
})();
