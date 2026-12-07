const form = document.getElementById("registro");
const resultado = document.getElementById("resultado");

// Regla por campo: expresión regular + mensaje (las regex van en const)
const reglas = {
  nombre:   { re: /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ ]{3,40}$/, msg: "Solo letras, de 3 a 40" },
  email:    { re: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,       msg: "Email no válido" },
  dni:      { re: /^\d{8}[A-Za-z]$/,                  msg: "8 números y una letra" },
  telefono: { re: /^[679]\d{8}$/,                      msg: "9 dígitos que empiecen por 6, 7 o 9" },
  password: { re: /^(?=.*[A-Z])(?=.*\d).{8,}$/,       msg: "Mín. 8, una mayúscula y un número" }
};

// Escribe el error junto al campo y pone la clase valido/invalido
function mostrarError(nombre, texto) {
  document.getElementById("error-" + nombre).textContent = texto;
  const campo = form.elements[nombre];
  if (campo.classList) {                      // los radios (RadioNodeList) no tienen classList
    campo.classList.toggle("invalido", texto !== "");
    campo.classList.toggle("valido", texto === "");
  }
}

// La letra del DNI es la del resto de dividir el número entre 23
function letraDNIcorrecta(dni) {
  const letras = "TRWAGMYFPDXBNJZSQVHLCKE";
  return letras[parseInt(dni.slice(0, 8), 10) % 23] === dni[8].toUpperCase();
}

// Valida un campo de texto y devuelve true/false
function validarCampo(campo) {
  const valor = campo.value.trim();
  let error = "";
  if (valor === "") error = "Campo obligatorio";
  else if (reglas[campo.name] && !reglas[campo.name].re.test(valor)) error = reglas[campo.name].msg;
  else if (campo.name === "dni" && !letraDNIcorrecta(valor)) error = "La letra del DNI no es correcta";
  else if (campo.name === "confirmar" && valor !== form.password.value) error = "Las contraseñas no coinciden";
  mostrarError(campo.name, error);
  return error === "";
}

const camposTexto = form.querySelectorAll('input[type="text"], input[type="email"], input[type="password"]');
camposTexto.forEach((campo) => {
  campo.addEventListener("blur", () => validarCampo(campo));             // al salir
  campo.addEventListener("input", () => {                                // corrige en vivo
    if (campo.classList.contains("invalido")) validarCampo(campo);
  });
});

form.addEventListener("submit", (e) => {
  e.preventDefault();                          // nunca recarga; decidimos nosotros
  let primerError = null;

  camposTexto.forEach((campo) => {
    if (!validarCampo(campo) && primerError === null) primerError = campo;
  });

  // Select
  if (form.ciclo.value === "") {
    mostrarError("ciclo", "Elige un ciclo");
    if (primerError === null) primerError = form.ciclo;
  } else mostrarError("ciclo", "");

  // Radio: se busca el marcado del grupo (mismo name)
  const turno = form.querySelector('input[name="turno"]:checked');
  if (!turno) {
    mostrarError("turno", "Elige un turno");
    if (primerError === null) primerError = form.querySelector('input[name="turno"]');
  } else mostrarError("turno", "");

  // Checkbox
  if (!form.acepto.checked) {
    mostrarError("acepto", "Debes aceptar");
    if (primerError === null) primerError = form.acepto;
  } else mostrarError("acepto", "");

  if (primerError !== null) {
    primerError.focus();                        // foco en el primer campo erróneo
    resultado.textContent = "";
    return;
  }

  const datos = Object.fromEntries(new FormData(form));   // { nombre, email, ... }
  resultado.textContent = `Registro correcto: ${datos.nombre} (${datos.email}), ${datos.ciclo}, turno de ${datos.turno}`;
  console.log(datos);
  form.reset();
  form.querySelectorAll(".valido").forEach((c) => c.classList.remove("valido"));
});
