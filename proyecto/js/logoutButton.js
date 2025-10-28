document.addEventListener("DOMContentLoaded", async () => {
  try {
    // Consultar al servidor si hay sesión activa
    const resp = await fetch("server/checkSession.php");
    const data = await resp.json();

    if (data.ok) {
      // Crear el botón flotante
      const boton = document.createElement("a");
      boton.href = "logout.php";
      boton.className = "btn-cerrar-sesion";
      boton.innerHTML = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
          <path d="M16 13v-2H7V8l-5 4 5 4v-3h9zM20 3H9c-1.1 0-2 .9-2 2v4h2V5h11v14H9v-4H7v4c0 1.1.9 2 2 2h11c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/>
        </svg>
        Cerrar sesión
      `;
      document.body.appendChild(boton);
    }
  } catch (error) {
    console.error("Error al verificar la sesión:", error);
  }
});
