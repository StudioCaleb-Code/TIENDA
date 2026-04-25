document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("loginForm");
  const inputPassword = document.getElementById("userPassword");
  const toggleEye = document.getElementById("togglePassword");
  const mensaje = document.getElementById("mensaje");
  const btnLogin = document.getElementById("btnLogin");

  // RESET: Asegurarnos de que el botón esté habilitado al cargar la página
  btnLogin.disabled = false;
  btnLogin.innerHTML = "Ingresar";

  // Mostrar / Ocultar contraseña
  toggleEye.addEventListener("click", () => {
    const isHidden = inputPassword.type === "password";
    inputPassword.type = isHidden ? "text" : "password";

    toggleEye.classList.toggle("bi-eye-fill", !isHidden);
    toggleEye.classList.toggle("bi-eye-slash-fill", isHidden);
  });

  // Validación antes de enviar
  form.addEventListener("submit", (e) => {
    const user = document.getElementById("userName").value.trim();
    const pass = inputPassword.value.trim();

    if (!user || !pass) {
      e.preventDefault();
      showMessage("Todos los campos son obligatorios", "error");
      return;
    }

    // Si pasa la validación, mostramos el estado de carga
    btnLogin.innerHTML = `<span class="spinner-border spinner-border-sm"></span> Cargando...`;
    btnLogin.disabled = true;

    // OPCIONAL: Si después de 5 segundos no ha redirigido, habilitar el botón de nuevo
    setTimeout(() => {
      if (btnLogin.disabled) {
        btnLogin.disabled = false;
        btnLogin.innerHTML = "Ingresar";
      }
    }, 5000);
  });

  function showMessage(text, type) {
    mensaje.textContent = text;
    mensaje.className = `mensaje ${type}`;
    mensaje.style.display = "block";
    mensaje.style.color = type === "error" ? "red" : "green";
  }
});
