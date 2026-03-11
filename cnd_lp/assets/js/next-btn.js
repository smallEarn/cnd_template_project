document.addEventListener("DOMContentLoaded", function () {

  const items = document.querySelectorAll(".news__item");
  const nextBtn = document.querySelector(".news__next");
  const pageLinks = document.querySelectorAll(".news__page");

  const perPage = 6;
  const totalItems = items.length;
  const totalPages = Math.ceil(totalItems / perPage);

  let currentPage = 1;

  function showPage(page) {
    currentPage = page;

    items.forEach(item => item.style.display = "none");

    const start = (page - 1) * perPage;
    const end = start + perPage;

    for (let i = start; i < end && i < totalItems; i++) {
      items[i].style.display = "";
    }
    pageLinks.forEach(link => link.classList.remove("is-active"));

    pageLinks.forEach(link => {
      if (parseInt(link.textContent) === page) {
        link.classList.add("is-active");
      }
    });

    if (page >= totalPages) {
      nextBtn.classList.add("is-disabled");
    } else {
      nextBtn.classList.remove("is-disabled");
    }
  }
  nextBtn.addEventListener("click", function (e) {
    e.preventDefault();
    if (currentPage < totalPages) {
      showPage(currentPage + 1);
    }
  });

  pageLinks.forEach(link => {
    link.addEventListener("click", function (e) {
      e.preventDefault();
      const page = parseInt(this.textContent);
      showPage(page);
    });
  });

  // Initial load
  showPage(1);

});