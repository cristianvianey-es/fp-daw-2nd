/* Modo sin conexión.
   - Páginas (HTML): primero la red (siempre la versión más nueva); si no hay conexión, la copia guardada.
   - Resto (iconos, manifest): la copia guardada y se actualiza en segundo plano. */
const CACHE = "fp-daw-v2";
const PAGINAS = ["/", "/ingles/", "/despliegue/", "/interfaces/", "/cliente/", "/servidor/", "/manifest.webmanifest", "/icono.svg"];
self.addEventListener("install", e => {
  e.waitUntil(caches.open(CACHE).then(c => c.addAll(PAGINAS)).then(() => self.skipWaiting()));
});
self.addEventListener("activate", e => {
  e.waitUntil(caches.keys().then(ks => Promise.all(ks.filter(k => k !== CACHE).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});
self.addEventListener("fetch", e => {
  const r = e.request, url = new URL(r.url);
  if (r.method !== "GET" || url.origin !== location.origin || url.pathname.startsWith("/.netlify/")) return;
  const esPagina = r.mode === "navigate" || (r.headers.get("accept") || "").includes("text/html");
  if (esPagina) {
    e.respondWith(fetch(r).then(res => { if (res.ok) caches.open(CACHE).then(c => c.put(url.pathname, res.clone())); return res; })
      .catch(() => caches.match(url.pathname).then(m => m || caches.match("/"))));
    return;
  }
  e.respondWith(caches.open(CACHE).then(async c => {
    const guardada = await c.match(r, { ignoreSearch: true });
    const red = fetch(r).then(res => { if (res.ok) c.put(r, res.clone()); return res; }).catch(() => guardada);
    return guardada || red;
  }));
});
