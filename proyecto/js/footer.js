document.addEventListener("DOMContentLoaded", function() {
fetch("componentes/footer.html")
    .then(response => response.text())
    .then(data => {
    document.body.insertAdjacentHTML("beforeend", data);
    })
    .catch(error => console.error("Error al cargar el footer:", error));
});