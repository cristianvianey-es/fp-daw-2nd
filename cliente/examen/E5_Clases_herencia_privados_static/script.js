// Error propio
class ValidacionError extends Error {
  constructor(mensaje) { super(mensaje); this.name = "ValidacionError"; }
}

class Vehiculo {
  #matricula;                 // privados: se declaran antes y se inicializan en el constructor
  #km;
  static total = 0;           // atributo de clase

  constructor(marca, matricula, km) {
    this.marca = marca;
    this.matricula = matricula;   // llama al setter (valida)
    this.km = km;
    Vehiculo.total++;
  }
  get matricula() { return this.#matricula; }
  set matricula(m) {              // nombre distinto (#matricula) -> sin recursividad infinita
    if (!/^\d{4}[BCDFGHJKLMNPRSTVWXYZ]{3}$/.test(m)) throw new ValidacionError(`Matrícula no válida: ${m}`);
    this.#matricula = m;
  }
  get km() { return this.#km; }
  set km(valor) {
    const n = Number(valor);
    if (isNaN(n) || n < 0) throw new RangeError("Los km deben ser un número >= 0");
    this.#km = n;
  }
  ruedas() { return 0; }
  toString() { return `${this.marca} [${this.matricula}] ${this.km} km, ${this.ruedas()} ruedas`; }
  static compararKm(a, b) { return a.km - b.km; }     // se usa sin instanciar
}

class Coche extends Vehiculo {
  constructor(marca, matricula, km, puertas) {
    super(marca, matricula, km);                         // primero super
    this.puertas = puertas;
  }
  ruedas() { return 4; }
  toString() { return "Coche: " + super.toString() + `, ${this.puertas} puertas`; }
}

class Moto extends Vehiculo {
  constructor(marca, matricula, km, cilindrada) {
    super(marca, matricula, km);
    this.cilindrada = cilindrada;
  }
  ruedas() { return 2; }
  toString() { return "Moto: " + super.toString() + `, ${this.cilindrada} cc`; }
}

// Patrón factoría: crea un tipo u otro según el parámetro
function crearVehiculo(tipo, marca, matricula, km, extra) {
  switch (tipo) {
    case "coche": return new Coche(marca, matricula, km, extra);
    case "moto":  return new Moto(marca, matricula, km, extra);
    default: throw new ValidacionError("Tipo desconocido");
  }
}

const garaje = [];
const form = document.getElementById("formVehiculo");
const error = document.getElementById("error");
const listaGaraje = document.getElementById("garaje");
const total = document.getElementById("total");

function pintarGaraje() {
  listaGaraje.innerHTML = "";
  [...garaje].sort(Vehiculo.compararKm).forEach((v) => {    // copia para no alterar el original
    const li = document.createElement("li");
    li.textContent = v.toString();                            // polimorfismo
    li.style.fontWeight = v instanceof Coche ? "bold" : "normal";
    listaGaraje.append(li);
  });
  total.textContent = `Vehículos creados: ${Vehiculo.total}`;
}

form.addEventListener("submit", (e) => {
  e.preventDefault();
  try {
    const v = crearVehiculo(form.tipo.value, form.marca.value.trim(),
      form.matricula.value.trim().toUpperCase(), form.km.value, form.extra.value);
    garaje.push(v);
    error.textContent = "";
    form.reset();
    pintarGaraje();
  } catch (err) {
    if (err instanceof ValidacionError || err instanceof RangeError) {
      error.textContent = `${err.name}: ${err.message}`;
    } else {
      throw err;                       // error inesperado: no se oculta
    }
  } finally {
    console.log("Intento de alta terminado");
  }
});
