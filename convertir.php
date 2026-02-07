<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Convertidor de Moneda</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 450px;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #444;
        }
        input, select, button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }
        button {
            background-color: #007bff;
            color: white;
            cursor: pointer;
            border: none;
        }
        button:hover {
            background-color: #0056b3;
        }
        .resultado {
            text-align: center;
            margin-top: 15px;
            font-size: 18px;
            font-weight: bold;
            color: #222;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Convertidor de Moneda (USD Base)</h2>

        <input type="number" id="monto" placeholder="Cantidad en USD" min="0" step="any">

        <select id="moneda">
            <option value="">Selecciona moneda destino</option>
            <option value="EUR">Euro (EUR)</option>
            <option value="MXN">Peso Mexicano (MXN)</option>
            <option value="COP">Peso Colombiano (COP)</option>
            <option value="JPY">Yen Japonés (JPY)</option>
            <option value="GBP">Libra Esterlina (GBP)</option>
            <!-- puedes añadir más monedas -->
        </select>

        <button onclick="convertir()">Convertir</button>

        <div class="resultado" id="resultado"></div>
    </div>

    <script>
        async function convertir() {
            const monto = document.getElementById("monto").value;
            const moneda = document.getElementById("moneda").value;
            const resultadoDiv = document.getElementById("resultado");
            resultadoDiv.textContent = "";

            if (!monto || !moneda) {
                resultadoDiv.textContent = "Ingresa monto y moneda destino";
                return;
            }

            try {
                const res = await fetch("https://open.er-api.com/v6/latest/USD");
                const data = await res.json();

                if (data.result !== "success") {
                    resultadoDiv.textContent = "Error al obtener tasas de cambio";
                    return;
                }

                const tasa = data.rates[moneda];
                if (!tasa) {
                    resultadoDiv.textContent = "Moneda no disponible";
                    return;
                }

                const convertido = (parseFloat(monto) * tasa).toFixed(2);
                resultadoDiv.textContent = `${monto} USD = ${convertido} ${moneda}`;
            } catch (err) {
                resultadoDiv.textContent = "Error de conexión o API";
            }
        }
    </script>

<?php
// Lógica PHP para devolver JSON de tasas
if (isset($_GET['rates'])) {
    header("Content-Type: application/json; charset=UTF-8");

    $json = file_get_contents("https://open.er-api.com/v6/latest/USD");
    if ($json === false) {
        echo json_encode(["result" => "error"]);
        exit;
    }

    $data = json_decode($json, true);
    echo json_encode($data);
    exit;
}
?>
</body>
</html>
