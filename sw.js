/* Modo sin conexión.
   - Páginas (HTML): primero la red (siempre la versión más nueva); si no hay conexión, la copia guardada.
   - Resto (iconos, manifest): la copia guardada y se actualiza en segundo plano.
   Rutas relativas a este archivo: funciona en la raíz de un dominio y dentro de una subcarpeta (GitHub Pages). */
const CACHE = "fp-daw-v4";
const BASE = new URL("./", self.location.href);
const R = p => new URL(p, BASE).href;
const PAGINAS = ["./", "ingles/", "despliegue/", "interfaces/", "cliente/", "servidor/", "manifest.webmanifest", "icono.svg"].map(R);
self.addEventListener("install", e => {
  e.waitUntil(caches.open(CACHE).then(c => c.addAll(PAGINAS)).then(() => self.skipWaiting()));
});
self.addEventListener("activate", e => {
  e.waitUntil(caches.keys().then(ks => Promise.all(ks.filter(k => k !== CACHE).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});
self.addEventListener("fetch", e => {
  const r = e.request, url = new URL(r.url);
  if (r.method !== "GET" || url.origin !== location.origin || !url.href.startsWith(BASE.href)) return;
  const esPagina = r.mode === "navigate" || (r.headers.get("accept") || "").includes("text/html");
  if (esPagina) {
    // misma clave para "cliente/" y "cliente/index.html"
    const clave = url.origin + url.pathname.replace(/index\.html$/, "");
    e.respondWith(fetch(r).then(res => {
        if (res.ok) { const copia = res.clone(); caches.open(CACHE).then(c => c.put(clave, copia)); }
        return res;
      })
      .catch(() => caches.match(clave).then(m => m || (clave === R("./") ? null : caches.match(R("./")))).then(m => m || new Response("Sin conexión y sin copia guardada de esta página.", { status: 503, headers: { "Content-Type": "text/plain; charset=utf-8" } }))));
    return;
  }
  e.respondWith(caches.open(CACHE).then(async c => {
    const guardada = await c.match(r, { ignoreSearch: true });
    const red = fetch(r).then(res => { if (res.ok) c.put(r, res.clone()); return res; }).catch(() => guardada);
    return guardada || red;
  }));
});
