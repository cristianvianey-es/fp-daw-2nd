// Elementos del DOM (const: no se reasignan)
const input = document.getElementById("nuevaTarea");
const btnAgregar = document.getElementById("btnAgregar");
const lista = document.getElementById("lista");
const aviso = document.getElementById("aviso");
const contador = document.getElementById("contador");
const btnLimpiar = document.getElementById("btnLimpiar");

// Cuenta los li que NO tienen la clase completada
function actualizarContador() {
  contador.textContent = lista.querySelectorAll("li:not(.completada)").length;
}

// Crea <li><span>texto</span> <button class="borrar">X</button></li>
function agregarTarea() {
  const texto = input.value.trim();
  if (texto === "") {                       // validación: no admite vacías
    aviso.textContent = "Escribe una tarea";
    input.focus();
    return;
  }
  aviso.textContent = "";
  const li = document.createElement("li");
  const span = document.createElement("span");
  span.textContent = texto;                 // textContent: más seguro que innerHTML
  const btnBorrar = document.createElement("button");
  btnBorrar.textContent = "X";
  btnBorrar.classList.add("borrar");
  li.append(span, " ", btnBorrar);
  lista.append(li);
  input.value = "";
  input.focus();
  actualizarContador();
}

btnAgregar.addEventListener("click", agregarTarea);
input.addEventListener("keydown", (e) => {   // Enter también añade
  if (e.key === "Enter") agregarTarea();
});

// Delegación de eventos: un solo listener en el padre
lista.addEventListener("click", (e) => {
  if (e.target.classList.contains("borrar")) {
    e.target.parentElement.remove();                       // borra el li
  } else if (e.target.tagName === "SPAN") {
    e.target.parentElement.classList.toggle("completada"); // marca / desmarca
  }
  actualizarContador();
});

btnLimpiar.addEventListener("click", () => {
  lista.querySelectorAll(".completada").forEach((li) => li.remove());
  actualizarContador();
});
