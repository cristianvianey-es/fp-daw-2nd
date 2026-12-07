const productos = [
  { id: 1, nombre: "Café con leche", categoria: "bebida", precio: 1.5, stock: 20 },
  { id: 2, nombre: "Zumo de naranja", categoria: "bebida", precio: 2.2, stock: 0 },
  { id: 3, nombre: "Tostada con tomate", categoria: "comida", precio: 2.0, stock: 15 },
  { id: 4, nombre: "Bocadillo de jamón", categoria: "comida", precio: 3.5, stock: 8 },
  { id: 5, nombre: "Tarta de queso", categoria: "postre", precio: 3.8, stock: 0 },
  { id: 6, nombre: "Croissant", categoria: "postre", precio: 1.2, stock: 12 }
];

const buscar = document.getElementById("buscar");
const categoria = document.getElementById("categoria");
const orden = document.getElementById("orden");
const disponibles = document.getElementById("disponibles");
const cuerpo = document.getElementById("cuerpo");
const resumen = document.getElementById("resumen");

// Pinta la tabla con la lista recibida
function pintar(lista) {
  cuerpo.innerHTML = "";                                   // vaciar
  if (lista.length === 0) {
    cuerpo.innerHTML = '<tr><td colspan="4">No hay productos</td></tr>';
  }
  lista.forEach((p) => {
    const tr = document.createElement("tr");
    if (p.stock === 0) tr.classList.add("agotado");
    tr.innerHTML = `<td>${p.nombre}</td><td>${p.categoria}</td><td>${p.precio.toFixed(2)} €</td><td>${p.stock}</td>`;
    cuerpo.append(tr);
  });
  // reduce: suma y el de mayor precio
  const suma = lista.reduce((acc, p) => acc + p.precio, 0);
  const media = lista.length > 0 ? suma / lista.length : 0;
  const masCaro = lista.length > 0 ? lista.reduce((a, b) => (b.precio > a.precio ? b : a)) : null;
  resumen.textContent = `${lista.length} productos · media ${media.toFixed(2)} €` +
    (masCaro ? ` · más caro: ${masCaro.nombre}` : "");
}

// Aplica filtros encadenados y luego ordena (filter devuelve un array nuevo: no toca el original)
function aplicarFiltros() {
  const texto = buscar.value.trim().toLowerCase();
  const resultado = productos
    .filter((p) => p.nombre.toLowerCase().includes(texto))
    .filter((p) => categoria.value === "todas" || p.categoria === categoria.value)
    .filter((p) => !disponibles.checked || p.stock > 0);

  switch (orden.value) {
    case "precio-asc":  resultado.sort((a, b) => a.precio - b.precio); break;
    case "precio-desc": resultado.sort((a, b) => b.precio - a.precio); break;
    case "nombre":      resultado.sort((a, b) => (a.nombre < b.nombre ? -1 : 1)); break;
  }
  pintar(resultado);
}

buscar.addEventListener("input", aplicarFiltros);                     // en vivo
[categoria, orden, disponibles].forEach((el) => el.addEventListener("change", aplicarFiltros));

// Extra: contar productos por categoría con reduce
const porCategoria = productos.reduce((acc, p) => {
  acc[p.categoria] = (acc[p.categoria] || 0) + 1;
  return acc;
}, {});
console.table(porCategoria);

aplicarFiltros();     // pintado inicial
