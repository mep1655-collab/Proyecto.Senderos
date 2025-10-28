// js/navbar.js
document.addEventListener("DOMContentLoaded", () => {
  const header = document.querySelector("header");

  fetch("componentes/navbar.html")
    .then(response => response.text())
    .then(data => {
      header.innerHTML = data;
    })
    .catch(error => console.error("Error al cargar el navbar:", error));
});