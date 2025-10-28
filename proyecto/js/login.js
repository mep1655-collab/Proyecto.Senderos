document.addEventListener("DOMContentLoaded", function () {
  const btn = document.getElementById("btnLogin");
  const mensaje = document.getElementById("mensajeLogin");

  btn.addEventListener("click", async function () {
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    if (!email || !password) {
      mensaje.textContent = "⚠️ Completá todos los campos ⚠️";
      mensaje.style.color = "red";
      return;
    }

    mensaje.textContent = "⏳ Verificando...";
    mensaje.style.color = "blue";

    try {
      const formData = new FormData();
      formData.append("email", email);
      formData.append("password", password);

      const resp = await fetch("server/login.php", {
        method: "POST",
        body: formData,
      });

      const data = await resp.json();

      if (data.ok) {
        mensaje.textContent = `✅ Bienvenido, ${data.nombre}. Redirigiendo...`;
        mensaje.style.color = "green";

        setTimeout(() => {
          window.location.href = "comprar.php"; // ✅ Redirección final
        }, 2500);
      } else {
        mensaje.textContent = "❌ " + data.msg;
        mensaje.style.color = "red";
      }
    } catch (error) {
      console.error("Error:", error);
      mensaje.textContent = "❌ Error al conectar con el servidor.";
      mensaje.style.color = "red";
    }
  });
});