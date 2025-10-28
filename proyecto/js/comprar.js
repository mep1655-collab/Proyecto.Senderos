document.addEventListener("DOMContentLoaded", () => {
  const botonesAgregar = document.querySelectorAll(".agregar");
  const listaCarrito = document.getElementById("carrito");
  const totalElemento = document.getElementById("total");
  const btnFinalizar = document.getElementById("finalizar");
  const metodoPago = document.getElementById("pago");

  const modal = new bootstrap.Modal(document.getElementById("modalCompra"));
  const resumen = document.getElementById("resumen");
  const resumenTotal = document.getElementById("resumenTotal");
  const resumenPago = document.getElementById("resumenPago");
  const confirmarCompra = document.getElementById("confirmarCompra");

  let carrito = [];

  // 🔹 Agregar producto
  botonesAgregar.forEach(boton => {
    boton.addEventListener("click", () => {
      const nombre = boton.dataset.nombre;
      const precio = parseFloat(boton.dataset.precio);

      carrito.push({ nombre, precio });
      actualizarCarrito();
    });
  });

  function actualizarCarrito() {
    listaCarrito.innerHTML = "";
    let total = 0;

    carrito.forEach(item => {
      const li = document.createElement("li");
      li.textContent = `${item.nombre} - $${item.precio}`;
      listaCarrito.appendChild(li);
      total += item.precio;
    });

    totalElemento.textContent = total;
  }

  // 🔹 Finalizar compra (mostrar modal)
  btnFinalizar.addEventListener("click", () => {
    if (carrito.length === 0) {
      alert("⚠️ No hay productos en el carrito.");
      return;
    }

    resumen.innerHTML = "";
    let total = 0;
    carrito.forEach(item => {
      const li = document.createElement("li");
      li.textContent = `${item.nombre} - $${item.precio}`;
      resumen.appendChild(li);
      total += item.precio;
    });

    resumenTotal.textContent = total;
    resumenPago.textContent = metodoPago.value.toUpperCase();
    modal.show();
  });

  // 🔹 Confirmar compra
  confirmarCompra.addEventListener("click", () => {
    modal.hide();
    alert("✅ ¡Compra confirmada! Gracias por tu compra.");
    carrito = [];
    actualizarCarrito();
  });
});