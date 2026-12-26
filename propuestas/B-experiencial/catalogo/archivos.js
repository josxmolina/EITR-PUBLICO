// Rutas relativas a este archivo, compartidas por la página y el visor.
const catalogoB = {
  visor: new URL('visor.html', document.currentScript.src).href,
  pdf: new URL('folleto.pdf', document.currentScript.src).href
}
