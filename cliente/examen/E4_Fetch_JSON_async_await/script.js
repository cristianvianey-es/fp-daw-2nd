const ruta = document.getElementById("ruta");
const btnCargar = document.getElementById("btnCargar");
const estado = document.getElementById("estado");
const lista = document.getElementById("lista");

async function cargarAlumnos() {
  estado.textContent = "Cargando...";
  btnCargar.disabled = true;
  lista.innerHTML = "";
  try {
    const respuesta = await fetch(ruta.value);           // await pausa la función, no el programa
    if (!respuesta.ok) throw new Error(`HTTP ${respuesta.status}`);   // fetch NO rechaza con 404
    const alumnos = await respuesta.json();              // json() también devuelve una promesa
    alumnos.forEach((a) => {
      const li = document.createElement("li");
      li.textContent = `${a.nombre} (${a.curso}): ${a.nota}`;
      li.classList.add(a.nota >= 5 ? "aprobado" : "suspenso");
      lista.append(li);
    });
    const media = alumnos.reduce((acc, a) => acc + a.nota, 0) / alumnos.length;
    estado.textContent = `${alumnos.length} alumnos · media ${media.toFixed(2)}`;
  } catch (error) {
    estado.textContent = "No se pudo cargar: " + error.message;
    console.error(error);
  } finally {
    btnCargar.disabled = false;                          // siempre se reactiva
    console.log("Carga finalizada");
  }
}
btnCargar.addEventListener("click", cargarAlumnos);

// Misma idea con then / catch / finally (API pública)
document.getElementById("btnUsuario").addEventListener("click", () => {
  const id = document.getElementById("idUsuario").value;
  const salida = document.getElementById("usuario");
  salida.textContent = "Buscando...";
  fetch("https://jsonplaceholder.typicode.com/users/" + id)
    .then((r) => {
      if (!r.ok) throw new Error("Usuario no encontrado");   // id 9999 -> 404
      return r.json();
    })
    .then((u) => (salida.textContent = `${u.name} · ${u.email} · ${u.address.city}`))
    .catch((e) => (salida.textContent = "Error: " + e.message))
    .finally(() => console.log("Búsqueda finalizada"));
});

console.log("Código síncrono");   // sale ANTES que cualquier resultado de fetch
