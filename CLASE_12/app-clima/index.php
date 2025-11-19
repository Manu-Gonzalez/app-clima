<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>App Clima - Testing</title>
  <link rel="stylesheet" href="interface.css" />
  <style>
    /* Pequeños estilos para que se vea ordenado */
    #controls { display: flex; gap: 20px; align-items: center; }
    .sensor { display: flex; align-items: center; gap: 8px; font-family: sans-serif; }
    .sensor #* { } /* placeholder, no rompe nada */
    .sensor-int { font-size: 48px; }
    .sensor-col { font-size: 16px; }
  </style>
</head>
<body>
  <div id="controls">
    <!-- TEMPERATURA -->
    <div id="temp" class="sensor">
      <div id="temp-int" class="sensor-int">00</div>
      <div id="temp-col" class="sensor-col">
        <div id="temp-unit">ºC</div>
        <div id="temp-dec">.00</div>
      </div>
    </div>

    <!-- HUMEDAD -->
    <div id="humedad" class="sensor">
      <div id="humedad-int" class="sensor-int">00</div>
      <div id="humedad-col" class="sensor-col">
        <div id="humedad-unit">%</div>
        <div id="humedad-dec">.00</div>
      </div>
    </div>

    <!-- VIENTO -->
    <div id="viento" class="sensor">
      <div id="viento-int" class="sensor-int">00</div>
      <div id="viento-col" class="sensor-col">
        <div id="viento-unit">km/h</div>
        <div id="viento-dec">.00</div>
      </div>
    </div>

    <!-- INCENDIO -->
    <div id="incendio" class="sensor">
      <div id="incendio-int" class="sensor-int">00</div>
      <div id="incendio-col" class="sensor-col">
        <div id="incendio-unit">nivel</div>
        <div id="incendio-dec">.00</div>
      </div>
    </div>
  </div>

  <script src="refresh.js"></script>
</body>
</html>
