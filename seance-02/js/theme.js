const bouton = document.getElementById("theme-bouton");
const page = document.documentElement;

bouton.addEventListener("click", function () {
  const sombre = page.getAttribute("data-bs-theme") === "dark";
  page.setAttribute("data-bs-theme", sombre ? "light" : "dark");
  bouton.textContent = sombre ? "Theme sombre" : "Theme clair";
});
