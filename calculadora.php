<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calculadora IMC - Sistema IMC</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #0c3b6c 0%, #1a7bc9 100%);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #0c3b6c 0%, #2ecc71 100%);
        }
        
        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(to right, #0c3b6c, #1a7bc9);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(12, 59, 108, 0.3);
        }
        
        .back-button:hover {
            background: linear-gradient(to right, #2ecc71, #27ae60);
            transform: translateX(-5px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }
        
        h1 {
            color: #0c3b6c;
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            position: relative;
            padding-bottom: 15px;
        }
        
        h1::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background-color: #2ecc71;
            border-radius: 2px;
        }
        
        .calculator {
            background: #f0f8ff;
            padding: 30px;
            border-radius: 8px;
            border: 2px solid #c8e0f0;
        }
        
        .form_label {
            display: block;
            color: #0c3b6c;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 15px;
        }
        
        .form_input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #c8e0f0;
            border-radius: 6px;
            font-size: 15px;
            transition: all 0.3s ease;
            background-color: white;
            margin-bottom: 20px;
        }
        
        .form_input:focus {
            outline: none;
            border-color: #0c3b6c;
            box-shadow: 0 0 0 3px rgba(12, 59, 108, 0.2);
        }
        
        button {
            background: linear-gradient(to right, #0c3b6c, #1a7bc9);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 10px;
            margin-bottom: 10px;
            box-shadow: 0 4px 15px rgba(12, 59, 108, 0.3);
        }
        
        button:hover {
            background: linear-gradient(to right, #2ecc71, #27ae60);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 204, 113, 0.4);
        }
        
        .result-box {
            margin-top: 30px;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            display: none;
        }
        
        .imc-value {
            font-size: 48px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .imc-category {
            font-size: 24px;
            padding: 10px 20px;
            border-radius: 6px;
            display: inline-block;
            margin: 10px 0;
        }
        
        .bajo-peso { 
            background-color: #3498db; 
            color: white; 
            border: 3px solid #2980b9;
        }
        .normal { 
            background-color: #2ecc71; 
            color: white; 
            border: 3px solid #27ae60;
        }
        .sobrepeso { 
            background-color: #f39c12; 
            color: white; 
            border: 3px solid #d68910;
        }
        .obesidad-i { 
            background-color: #e74c3c; 
            color: white; 
            border: 3px solid #c0392b;
        }
        .obesidad-ii { 
            background-color: #c0392b; 
            color: white; 
            border: 3px solid #922b21;
        }
        .obesidad-iii { 
            background-color: #8b0000; 
            color: white; 
            border: 3px solid #660000;
        }
        
        .imc-scale {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            text-align: center;
        }
        
        .scale-item {
            flex: 1;
            padding: 10px;
            margin: 0 2px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .info-box {
            background: #e8f4fc;
            border-left: 4px solid #0c3b6c;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        
        .info-box h3 {
            color: #0c3b6c;
            margin-bottom: 10px;
        }
        
        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .two-columns {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="menu_imc.html" class="back-button">
                ← Regresar al Menú
            </a>
        </div>
        
        <h1>🧮 Calculadora de IMC</h1>
        
        <div class="info-box">
            <h3>ℹ️ ¿Qué es el IMC?</h3>
            <p>El Índice de Masa Corporal (IMC) es un indicador simple de la relación entre el peso y la talla que se utiliza frecuentemente para identificar el sobrepeso y la obesidad en los adultos.</p>
            <p><strong>Fórmula:</strong> IMC = peso (kg) / [altura (m)]²</p>
        </div>
        
        <div class="calculator">
            <div class="two-columns">
                <div>
                    <label class="form_label">Peso (kilogramos)</label>
                    <input class="form_input" type="number" id="peso" step="0.1" placeholder="Ej: 70.5" required>
                    
                    <label class="form_label">Altura (metros)</label>
                    <input class="form_input" type="number" id="altura" step="0.01" placeholder="Ej: 1.75" required>
                    
                    <button onclick="calcularIMC()">📊 CALCULAR IMC</button>
                    <button onclick="limpiarCampos()">🧹 LIMPIAR</button>
                </div>
                
                <div>
                    <div class="imc-scale">
                        <div class="scale-item" style="background:#3498db; color:white;">&lt; 18.5<br>Bajo peso</div>
                        <div class="scale-item" style="background:#2ecc71; color:white;">18.5-24.9<br>Normal</div>
                        <div class="scale-item" style="background:#f39c12; color:white;">25-29.9<br>Sobrepeso</div>
                        <div class="scale-item" style="background:#e74c3c; color:white;">30-34.9<br>Obesidad I</div>
                        <div class="scale-item" style="background:#c0392b; color:white;">35-39.9<br>Obesidad II</div>
                        <div class="scale-item" style="background:#8b0000; color:white;">&gt;= 40<br>Obesidad III</div>
                    </div>
                    
                    <div class="result-box" id="resultado">
                        <h3>📈 RESULTADO</h3>
                        <div class="imc-value" id="imc-valor">0.00</div>
                        <div class="imc-category" id="imc-categoria">-</div>
                        <p id="imc-recomendacion"></p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="info-box" style="margin-top: 30px;">
            <h3>💡 Recomendaciones Generales</h3>
            <p><strong>Bajo peso:</strong> Consulta con un nutricionista para ganar peso saludablemente.</p>
            <p><strong>Normal:</strong> ¡Excelente! Mantén una dieta balanceada y ejercicio regular.</p>
            <p><strong>Sobrepeso:</strong> Considera aumentar la actividad física y mejorar hábitos alimenticios.</p>
            <p><strong>Obesidad:</strong> Consulta con un profesional de la salud para un plan personalizado.</p>
        </div>
    </div>
    
    <script>
        function calcularIMC() {
            const peso = parseFloat(document.getElementById('peso').value);
            const altura = parseFloat(document.getElementById('altura').value);
            const resultadoDiv = document.getElementById('resultado');
            const imcValor = document.getElementById('imc-valor');
            const imcCategoria = document.getElementById('imc-categoria');
            const recomendacion = document.getElementById('imc-recomendacion');
            
            // Validar entradas
            if (isNaN(peso) || isNaN(altura) || peso <= 0 || altura <= 0) {
                alert('Por favor ingresa valores válidos para peso y altura.');
                return;
            }
            
            if (altura > 3) {
                alert('¿Estás seguro de la altura en METROS? Ej: 1.75 (no 175)');
                return;
            }
            
            // Calcular IMC
            const imc = peso / (altura * altura);
            const imcRedondeado = imc.toFixed(2);
            
            // Determinar categoría
            let categoria = '';
            let claseCSS = '';
            let recomendacionTexto = '';
            
            if (imc < 18.5) {
                categoria = 'Bajo peso';
                claseCSS = 'bajo-peso';
                recomendacionTexto = 'Considera consultar con un nutricionista para ganar peso saludablemente.';
            } else if (imc >= 18.5 && imc < 25) {
                categoria = 'Normal';
                claseCSS = 'normal';
                recomendacionTexto = '¡Excelente! Mantén una dieta balanceada y ejercicio regular.';
            } else if (imc >= 25 && imc < 30) {
                categoria = 'Sobrepeso';
                claseCSS = 'sobrepeso';
                recomendacionTexto = 'Considera aumentar la actividad física y mejorar hábitos alimenticios.';
            } else if (imc >= 30 && imc < 35) {
                categoria = 'Obesidad I';
                claseCSS = 'obesidad-i';
                recomendacionTexto = 'Consulta con un profesional de la salud para un plan personalizado.';
            } else if (imc >= 35 && imc < 40) {
                categoria = 'Obesidad II';
                claseCSS = 'obesidad-ii';
                recomendacionTexto = 'Es importante buscar atención médica para manejar tu peso.';
            } else {
                categoria = 'Obesidad III';
                claseCSS = 'obesidad-iii';
                recomendacionTexto = 'Se recomienda atención médica especializada inmediata.';
            }
            
            // Mostrar resultados
            imcValor.textContent = imcRedondeado;
            imcCategoria.textContent = categoria;
            imcCategoria.className = 'imc-category ' + claseCSS;
            recomendacion.textContent = recomendacionTexto;
            
            resultadoDiv.style.display = 'block';
            resultadoDiv.style.background = '#e8f4fc';
            resultadoDiv.style.border = '2px solid #0c3b6c';
        }
        
        function limpiarCampos() {
            document.getElementById('peso').value = '';
            document.getElementById('altura').value = '';
            document.getElementById('resultado').style.display = 'none';
        }
        
        // Calcular automáticamente al presionar Enter
        document.getElementById('peso').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') calcularIMC();
        });
        
        document.getElementById('altura').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') calcularIMC();
        });
    </script>
</body>
</html>