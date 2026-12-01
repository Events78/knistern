// Knistern Service Worker: hält das Spiel offline verfügbar.
// Nach jeder Änderung an index.html die Versionsnummer erhöhen, damit Geräte das Update laden.
const VERSION = "knistern-v2";
const CORE = ["./", "index.html", "install.html", "manifest.webmanifest", "icons/icon-192.png", "icons/icon-512.png", "icons/apple-touch-icon.png",
  "fonts/fraunces-latin-500-normal.woff2", "fonts/fraunces-latin-500-italic.woff2", "fonts/fraunces-latin-600-normal.woff2", "fonts/fraunces-latin-600-italic.woff2",
  "fonts/plus-jakarta-sans-latin-400-normal.woff2", "fonts/plus-jakarta-sans-latin-600-normal.woff2", "fonts/plus-jakarta-sans-latin-700-normal.woff2", "fonts/plus-jakarta-sans-latin-800-normal.woff2"];

self.addEventListener("install", e => {
  e.waitUntil(caches.open(VERSION).then(c => c.addAll(CORE)).then(() => self.skipWaiting()));
});

self.addEventListener("activate", e => {
  e.waitUntil(caches.keys().then(keys => Promise.all(keys.filter(k => k !== VERSION).map(k => caches.delete(k)))).then(() => self.clients.claim()));
});

self.addEventListener("fetch", e => {
  const req = e.request;
  const url = new URL(req.url);
  if (req.method !== "GET" || url.pathname.includes("/api/")) return; // Codeprüfung nie aus dem Speicher
  // Seiten: zuerst Netz (für Updates), sonst Speicher
  if (req.mode === "navigate") {
    e.respondWith(fetch(req).then(r => { const copy = r.clone(); caches.open(VERSION).then(c => c.put("index.html", copy)); return r; })
      .catch(() => caches.match("index.html")));
    return;
  }
  // Alles andere (Schriften, Lesehilfen für Word/PDF, Icons): zuerst Speicher, dann Netz und merken
  e.respondWith(caches.match(req).then(hit => hit || fetch(req).then(r => {
    if (r.ok || r.type === "opaque") { const copy = r.clone(); caches.open(VERSION).then(c => c.put(req, copy)); }
    return r;
  })));
});
