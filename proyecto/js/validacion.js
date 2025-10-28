document.getElementById('registroForm').addEventListener('submit', async function (e) {
  e.preventDefault();

  const nombre = document.getElementById('nombre').value.trim();
  const email = document.getElementById('email').value.trim();
  const password = document.getElementById('password').value;
  const confirmPassword = document.getElementById('confirmPassword').value;
  const mensaje = document.getElementById('mensaje');

  // Validar campos vacíos
  if (!nombre || !email || !password || !confirmPassword) {
    mensaje.textContent = "⚠️ Por favor completá todos los campos ⚠️";
    mensaje.style.color = "red";
    return;
  }

  // Confirmar contraseñas
  if (password !== confirmPassword) {
    mensaje.textContent = "⚠️ Las contraseñas no coinciden ⚠️";
    mensaje.style.color = "red";
    return;
  }

  // Mostrar mensaje de envío
  mensaje.textContent = "⏳ Enviando datos...";
  mensaje.style.color = "blue";

  // Enviar al servidor (PHP)
  try {
    const formData = new FormData();
    formData.append("nombre", nombre);
    formData.append("email", email);
    formData.append("password", password);

    const respuesta = await fetch("server/registro.php", {
      method: "POST",
      body: formData
    });

    const data = await respuesta.json();

    if (data.ok) {
      mensaje.textContent = "✅ Registro exitoso. Redirigiendo...";
      mensaje.style.color = "green";

      setTimeout(() => {
        window.location.href = "ingresar.html";
      }, 3000);
    } else {
      mensaje.textContent = "⚠️ " + (data.msg || "Error al registrar.");
      mensaje.style.color = "red";
    }

  } catch (error) {
    console.error("Error:", error);
    mensaje.textContent = "❌ Error al conectar con el servidor.";
    mensaje.style.color = "red";
  }
});