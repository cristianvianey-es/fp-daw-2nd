const CLAVE = "pedidoCafeteria";
const carta = document.getElementById("carta");
const listaPedido = document.getElementById("pedido");
const totalSpan = document.getElementById("total");
const btnVaciar = document.getElementById("btnVaciar");
const btnEnviar = document.getElementById("btnEnviar");
const estado = document.getElementById("estado");

// localStorage solo guarda texto -> JSON.parse (getItem da null si no existe -> [])
let pedido = JSON.parse(localStorage.getItem(CLAVE)) || [];

// Contador de visitas persistente
const visitas = Number(localStorage.getItem("visitas") || 0) + 1;
localStorage.setItem("visitas", visitas);
document.getElementById("visitas").textContent = `Visita nº ${visitas}`;

function guardar() {
  localStorage.setItem(CLAVE, JSON.stringify(pedido));
}

function pintarPedido() {
  listaPedido.innerHTML = "";
  pedido.forEach((item) => {
    const li = document.createElement("li");
    li.dataset.id = item.id;                                    // data-id
    li.textContent = `${item.nombre} x${item.cantidad} = ${(item.precio * item.cantidad).toFixed(2)} € `;
    const btnQuitar = document.createElement("button");
    btnQuitar.textContent = "-";
    btnQuitar.classList.add("quitar");
    li.append(btnQuitar);
    listaPedido.append(li);
  });
  const total = pedido.reduce((acc, i) => acc + i.precio * i.cantidad, 0);
  totalSpan.textContent = total.toFixed(2);
  btnEnviar.disabled = pedido.length === 0;
}

// Delegación en la carta
carta.addEventListener("click", (e) => {
  if (!e.target.classList.contains("anadir")) return;
  const li = e.target.parentElement;
  const id = Number(li.dataset.id);
  const existente = pedido.find((i) => i.id === id);
  if (existente) existente.cantidad++;
  else pedido.push({ id, nombre: li.dataset.nombre, precio: parseFloat(li.dataset.precio), cantidad: 1 });
  guardar();
  pintarPedido();
});

// Delegación en el pedido: quitar una unidad
listaPedido.addEventListener("click", (e) => {
  if (!e.target.classList.contains("quitar")) return;
  const id = Number(e.target.parentElement.dataset.id);
  const item = pedido.find((i) => i.id === id);
  item.cantidad--;
  if (item.cantidad === 0) pedido = pedido.filter((i) => i.id !== id);
  guardar();
  pintarPedido();
});

btnVaciar.addEventListener("click", () => {
  if (confirm("¿Vaciar el pedido?")) {
    pedido = [];
    localStorage.removeItem(CLAVE);
    pintarPedido();
  }
});

// Promesa que simula la cocina: 2 s, falla 1 de cada 5 veces
const prepararPedido = (items) => new Promise((resolve, reject) => {
  setTimeout(() => {
    if (Math.random() < 0.2) reject(new Error("La cafetera se ha averiado"));
    else resolve(`Pedido de ${items.length} productos listo`);
  }, 2000);
});

btnEnviar.addEventListener("click", async () => {
  btnEnviar.disabled = true;
  estado.textContent = "Preparando pedido...";
  try {
    const mensaje = await prepararPedido(pedido);
    estado.textContent = mensaje;
    pedido = [];
    localStorage.removeItem(CLAVE);
    pintarPedido();
  } catch (err) {
    estado.textContent = "Error: " + err.message;
    btnEnviar.disabled = false;           // permite reintentar
  } finally {
    console.log("Proceso de pedido terminado");
  }
});

pintarPedido();   // al cargar, recupera lo guardado
