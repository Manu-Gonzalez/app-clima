document.addEventListener("DOMContentLoaded", () => {
  refreshDatos();
  refreshId = setInterval(refreshDatos, 10000)
})

function incrementInt(id){
  let el = document.querySelector("#" + id + "-int");
  if(!el) return;
  // intenta parsear, si no es número lo deja en 0
  let val = parseInt(el.innerHTML) || 0;
  el.innerHTML = (val + 1).toString().padStart(2, '0');
}

function refreshDatos(cont){
  // temperatura
  incrementInt("temp");

  // humedad
  incrementInt("humedad");

  // viento
  incrementInt("viento");

  // incendio
  incrementInt("incendio");
}
