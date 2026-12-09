const navLinks = document.querySelectorAll(".nav-link");
const pages = document.querySelectorAll(".page");

navLinks.forEach((link) => {
  link.addEventListener("click", () => {
    const targetPage = link.dataset.page;

    navLinks.forEach((item) => item.classList.remove("active"));
    pages.forEach((page) => page.classList.remove("active"));

    link.classList.add("active");
    document.getElementById(targetPage).classList.add("active");
  });
});

// Fitur pencarian nama guru
const searchInput = document.getElementById("searchGuru");
const teacherCards = document.querySelectorAll(".teacher-card");
const emptyMessage = document.getElementById("emptyMessage");

searchInput.addEventListener("input", () => {
  const keyword = searchInput.value.toLowerCase().trim();
  let visibleCount = 0;

  teacherCards.forEach((card) => {
    const match = card.textContent.toLowerCase().includes(keyword);
    card.style.display = match ? "flex" : "none";
    if (match) visibleCount++;
  });

  emptyMessage.hidden = visibleCount !== 0;
});
