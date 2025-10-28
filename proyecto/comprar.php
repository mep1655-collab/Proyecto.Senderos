<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
  header("Location: ingresar.html");
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Comprar - EcoSenderos Mdz</title>
  <link rel="stylesheet" href="css/estilos.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- ======== NAVBAR ======== -->
<header></header>

<!-- ======== CONTENIDO PRINCIPAL ======== -->
<div class="contenido-con-fondo">
  <main class="container contenido-transparente mt-4">

    <!-- 🔹 Mensaje de bienvenida -->
    <h2 class="text-center mb-4">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?> 👋</h2>

    <!-- ==========================
         SECCIÓN DE PRODUCTOS
    =========================== -->
    <section>
      <h3 class="text-center">🛍️ Productos disponibles</h3>
      <div class="row text-center mt-3">

        <!-- Producto 1 -->
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            <img src="Fotos/tienda/mochila.jpg" alt="Mochila de trekking" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Mochila Trekking</h5>
              <p class="card-text">Resistente al agua, 40L.</p>
              <p><strong>$25.000</strong></p>
              <button class="btn btn-success agregar" data-nombre="Mochila Trekking" data-precio="25000">Agregar</button>
            </div>
          </div>
        </div>

        <!-- Producto 2 -->
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            <img src="Fotos/tienda/baston.png" alt="Bastón de senderismo" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Bastón de Senderismo</h5>
              <p class="card-text">Aluminio ligero y ajustable.</p>
              <p><strong>$12.000</strong></p>
              <button class="btn btn-success agregar" data-nombre="Bastón de Senderismo" data-precio="12000">Agregar</button>
            </div>
          </div>
        </div>

        <!-- Producto 3 -->
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            <img src="Fotos/tienda/botella.jpg" alt="Botella térmica" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Botella Térmica</h5>
              <p class="card-text">Acero inoxidable 750ml.</p>
              <p><strong>$8.500</strong></p>
              <button class="btn btn-success agregar" data-nombre="Botella Térmica" data-precio="8500">Agregar</button>
            </div>
          </div>
        </div>

        <!-- Producto 4 -->
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            <img src="Fotos/tienda/gorra.jpeg" alt="Gorra deportiva" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Gorra Deportiva</h5>
              <p class="card-text">Tela respirable con protección UV.</p>
              <p><strong>$6.000</strong></p>
              <button class="btn btn-success agregar" data-nombre="Gorra Deportiva" data-precio="6000">Agregar</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================
         SECCIÓN DE EXCURSIONES
    =========================== -->
    <section class="mt-5">
      <h3 class="text-center">🥾 Excursiones disponibles</h3>
      <div class="row text-center mt-3">

        <!-- Excursion 1 -->
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            <img src="Fotos/tienda/andes.jpeg" alt="Excursión Andes" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Cordillera de los Andes</h5>
              <p class="card-text">Caminata guiada por la precordillera.</p>
              <p><strong>$18.000</strong></p>
              <button class="btn btn-success agregar" data-nombre="Cordillera de los Andes" data-precio="18000">Agregar</button>
            </div>
          </div>
        </div>

        <!-- Excursion 2 -->
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            <img src="Fotos/tienda/valle.png" alt="Excursión Valle" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Valle de Uco</h5>
              <p class="card-text">Recorrido por viñedos y paisajes naturales.</p>
              <p><strong>$15.000</strong></p>
              <button class="btn btn-success agregar" data-nombre="Valle de Uco" data-precio="15000">Agregar</button>
            </div>
          </div>
        </div>

        <!-- Excursion 3 -->
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            <img src="Fotos/tienda/potrerillo.jpg" alt="Excursión Potrerillos" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Lago Potrerillos</h5>
              <p class="card-text">Día completo con trekking y picnic.</p>
              <p><strong>$22.000</strong></p>
              <button class="btn btn-success agregar" data-nombre="Lago Potrerillos" data-precio="22000">Agregar</button>
            </div>
          </div>
        </div>

        <!-- Excursion 4 -->
        <div class="col-md-3 mb-4">
          <div class="card h-100">
            <img src="Fotos/tienda/aconcagua.jpeg" alt="Excursión Aconcagua" class="card-img-top">
            <div class="card-body">
              <h5 class="card-title">Parque Aconcagua</h5>
              <p class="card-text">Aventura con guías certificados.</p>
              <p><strong>$28.000</strong></p>
              <button class="btn btn-success agregar" data-nombre="Parque Aconcagua" data-precio="28000">Agregar</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ==========================
         CARRITO Y CHECKOUT
    =========================== -->
    <section class="mt-5 text-center">
      <h3>🧾 Carrito de compras</h3>
      <ul id="carrito" class="list-unstyled mt-3"></ul>
      <h4 class="mt-3">Total: $<span id="total">0</span></h4>

      <div class="mt-4">
        <label for="pago"><strong>Método de pago:</strong></label>
        <select id="pago" class="form-select w-auto d-inline-block">
          <option value="efectivo">Efectivo</option>
          <option value="debito">Tarjeta de Débito</option>
          <option value="credito">Tarjeta de Crédito</option>
        </select>
      </div>

      <button class="btn btn-primary mt-3" id="finalizar">Finalizar compra</button>
    </section>
  </main>
</div>

<!-- ==========================
     MODAL DE RESUMEN DE COMPRA
=========================== -->
<div class="modal fade" id="modalCompra" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Resumen de tu compra</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul id="resumen" class="list-unstyled"></ul>
        <h5 class="mt-3">Total a pagar: $<span id="resumenTotal"></span></h5>
        <p><strong>Método de pago:</strong> <span id="resumenPago"></span></p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button class="btn btn-success" id="confirmarCompra">Confirmar</button>
      </div>
    </div>
  </div>
</div>

<!-- ======== SCRIPTS ======== -->
<script>
  const carrito = [];
  const lista = document.getElementById('carrito');
  const total = document.getElementById('total');
  const modal = new bootstrap.Modal(document.getElementById('modalCompra'));

  document.querySelectorAll('.agregar').forEach(boton => {
    boton.addEventListener('click', () => {
      const nombre = boton.dataset.nombre;
      const precio = parseInt(boton.dataset.precio);
      carrito.push({ nombre, precio });
      actualizarCarrito();
    });
  });

  function actualizarCarrito() {
    lista.innerHTML = '';
    let suma = 0;
    carrito.forEach(item => {
      const li = document.createElement('li');
      li.textContent = `${item.nombre} - $${item.precio}`;
      lista.appendChild(li);
      suma += item.precio;
    });
    total.textContent = suma;
  }

  document.getElementById('finalizar').addEventListener('click', () => {
    if (carrito.length === 0) {
      alert("⚠️ No hay productos en el carrito.");
      return;
    }

    const resumen = document.getElementById('resumen');
    resumen.innerHTML = '';
    let suma = 0;
    carrito.forEach(item => {
      const li = document.createElement('li');
      li.textContent = `${item.nombre} - $${item.precio}`;
      resumen.appendChild(li);
      suma += item.precio;
    });
    document.getElementById('resumenTotal').textContent = suma;
    document.getElementById('resumenPago').textContent = document.getElementById('pago').value.toUpperCase();

    modal.show();
  });

  document.getElementById('confirmarCompra').addEventListener('click', () => {
    modal.hide();
    alert("✅ ¡Compra confirmada! Gracias por tu compra.");
    carrito.length = 0;
    actualizarCarrito();
  });
</script>
<script src="js/comprar.js"></script>
<script src="js/navbar.js"></script>
<script src="js/footer.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/logoutButton.js"></script>
</body>
</html>