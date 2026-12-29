const html = document.documentElement;
const bouton = document.getElementById("switch-theme");

function appliquer(theme) {
  html.setAttribute("data-bs-theme", theme);
  bouton.textContent = theme === "dark" ? "Thème clair" : "Thème sombre";
}

bouton.addEventListener("click", () => {
  const actuel = html.getAttribute("data-bs-theme");
  appliquer(actuel === "dark" ? "light" : "dark");
});