<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reportes - Sistema IMC</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            max-width: 1200px;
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
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: #f0f8ff;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #c8e0f0;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #0c3b6c;
            margin: 10px 0;
        }
        
        .stat-label {
            color: #5a6c8d;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .chart-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 2px solid #c8e0f0;
            margin: 20px 0;
        }
        
        .chart-title {
            color: #0c3b6c;
            margin-bottom: 20px;
            text-align: center;
            font-size: 20px;
        }
        
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        @media (max-width: 768px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }
        
        .imc-indicator {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
            display: inline-block;
            margin: 2px;
            font-size: 12px;
        }
        
        .bajo-peso { background-color: #3498db; color: white; }
        .normal { background-color: #2ecc71; color: white; }
        .sobrepeso { background-color: #f39c12; color: white; }
        .obesidad-i { background-color: #e74c3c; color: white; }
        .obesidad-ii { background-color: #c0392b; color: white; }
        .obesidad-iii { background-color: #8b0000; color: white; }
        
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
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        th {
            background: linear-gradient(to right, #0c3b6c, #1a7bc9);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e8f4fc;
        }
        
        tr:nth-child(even) {
            background-color: #f0f8ff;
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
    </style>
</head>
<body>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="menu_imc.html" class="back-button">
                ← Regresar al Menú
            </a>
        </div>
        
        <h1>📈 Reportes y Estadísticas IMC</h1>
        
        <?php
        $conexion = mysqli_connect("localhost","root","","sistema_imc");
        if (!$conexion) {
            die("Error de conexión: " . mysqli_connect_error());
        }
        
        // Estadísticas generales
        $sql_pacientes = "SELECT COUNT(*) as total FROM pacientes";
        $result_pacientes = mysqli_query($conexion, $sql_pacientes);
        $row_pacientes = mysqli_fetch_assoc($result_pacientes);
        $total_pacientes = $row_pacientes['total'];
        
        $sql_registros = "SELECT COUNT(*) as total FROM registros_imc";
        $result_registros = mysqli_query($conexion, $sql_registros);
        $row_registros = mysqli_fetch_assoc($result_registros);
        $total_registros = $row_registros['total'];
        
        $sql_imc = "SELECT AVG(imc) as promedio, MIN(imc) as minimo, MAX(imc) as maximo FROM registros_imc";
        $result_imc = mysqli_query($conexion, $sql_imc);
        $row_imc = mysqli_fetch_assoc($result_imc);
        $promedio_imc = round($row_imc['promedio'], 2);
        $minimo_imc = round($row_imc['minimo'], 2);
        $maximo_imc = round($row_imc['maximo'], 2);
        
        // Distribución por categoría
        $sql_categorias = "SELECT categoria, COUNT(*) as cantidad FROM registros_imc GROUP BY categoria";
        $result_categorias = mysqli_query($conexion, $sql_categorias);
        
        $categorias_data = array();
        $cantidades_data = array();
        $colores_data = array();
        
        $colores = array(
            'Bajo peso' => '#3498db',
            'Normal' => '#2ecc71',
            'Sobrepeso' => '#f39c12',
            'Obesidad I' => '#e74c3c',
            'Obesidad II' => '#c0392b',
            'Obesidad III' => '#8b0000'
        );
        
        while ($row = mysqli_fetch_assoc($result_categorias)) {
            $categorias_data[] = $row['categoria'];
            $cantidades_data[] = $row['cantidad'];
            $colores_data[] = $colores[$row['categoria']];
        }
        
        // IMC por edad
        $sql_edad = "SELECT 
                        CASE 
                            WHEN p.edad < 20 THEN 'Menos de 20'
                            WHEN p.edad BETWEEN 20 AND 29 THEN '20-29'
                            WHEN p.edad BETWEEN 30 AND 39 THEN '30-39'
                            WHEN p.edad BETWEEN 40 AND 49 THEN '40-49'
                            WHEN p.edad >= 50 THEN '50 o más'
                            ELSE 'No especificado'
                        END as rango_edad,
                        COUNT(*) as cantidad,
                        AVG(r.imc) as imc_promedio
                    FROM registros_imc r
                    JOIN pacientes p ON r.id_paciente = p.id_paciente
                    GROUP BY rango_edad
                    ORDER BY FIELD(rango_edad, 'Menos de 20', '20-29', '30-39', '40-49', '50 o más')";
        
        $result_edad = mysqli_query($conexion, $sql_edad);
        $rangos_edad = array();
        $imc_por_edad = array();
        
        while ($row = mysqli_fetch_assoc($result_edad)) {
            $rangos_edad[] = $row['rango_edad'];
            $imc_por_edad[] = round($row['imc_promedio'], 2);
        }
        
        // Últimos registros
        $sql_ultimos = "SELECT r.*, p.nombre as paciente 
                       FROM registros_imc r 
                       JOIN pacientes p ON r.id_paciente = p.id_paciente 
                       ORDER BY r.fecha DESC 
                       LIMIT 10";
        $result_ultimos = mysqli_query($conexion, $sql_ultimos);
        ?>
        
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Pacientes Registrados</div>
                <div class="stat-number"><?php echo $total_pacientes; ?></div>
                <div class="stat-label">Total en sistema</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">Registros IMC</div>
                <div class="stat-number"><?php echo $total_registros; ?></div>
                <div class="stat-label">Mediciones realizadas</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">IMC Promedio</div>
                <div class="stat-number"><?php echo $promedio_imc; ?></div>
                <div class="stat-label">Promedio general</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-label">Rango IMC</div>
                <div class="stat-number"><?php echo $minimo_imc; ?> - <?php echo $maximo_imc; ?></div>
                <div class="stat-label">Mínimo - Máximo</div>
            </div>
        </div>
        
        <div class="info-box">
            <h3>📊 Resumen Estadístico</h3>
            <p>• Se han realizado <strong><?php echo $total_registros; ?></strong> mediciones de IMC a <strong><?php echo $total_pacientes; ?></strong> pacientes.</p>
            <p>• El IMC promedio del sistema es <strong><?php echo $promedio_imc; ?></strong>.</p>
            <p>• El rango de IMC va desde <strong><?php echo $minimo_imc; ?></strong> hasta <strong><?php echo $maximo_imc; ?></strong>.</p>
        </div>
        
        <div class="charts-grid">
            <div class="chart-container">
                <div class="chart-title">📈 Distribución por Categoría IMC</div>
                <canvas id="categoriaChart"></canvas>
            </div>
            
            <div class="chart-container">
                <div class="chart-title">📊 IMC Promedio por Rango de Edad</div>
                <canvas id="edadChart"></canvas>
            </div>
        </div>
        
        <div class="info-box" style="margin-top: 30px;">
            <h3>🔍 Últimos Registros</h3>
            <?php if (mysqli_num_rows($result_ultimos) > 0): ?>
            <table>
                <tr>
                    <th>Paciente</th>
                    <th>Fecha</th>
                    <th>Peso</th>
                    <th>Altura</th>
                    <th>IMC</th>
                    <th>Categoría</th>
                </tr>
                <?php while ($fila = mysqli_fetch_assoc($result_ultimos)): 
                    // Determinar clase CSS para la categoría
                    $clase_css = '';
                    switch($fila['categoria']) {
                        case 'Bajo peso': $clase_css = 'bajo-peso'; break;
                        case 'Normal': $clase_css = 'normal'; break;
                        case 'Sobrepeso': $clase_css = 'sobrepeso'; break;
                        case 'Obesidad I': $clase_css = 'obesidad-i'; break;
                        case 'Obesidad II': $clase_css = 'obesidad-ii'; break;
                        case 'Obesidad III': $clase_css = 'obesidad-iii'; break;
                    }
                ?>
                <tr>
                    <td><?php echo $fila['paciente']; ?></td>
                    <td><?php echo $fila['fecha']; ?></td>
                    <td><?php echo $fila['peso']; ?> kg</td>
                    <td><?php echo $fila['altura']; ?> m</td>
                    <td><strong><?php echo $fila['imc']; ?></strong></td>
                    <td><span class="imc-indicator <?php echo $clase_css; ?>"><?php echo $fila['categoria']; ?></span></td>
                </tr>
                <?php endwhile; ?>
            </table>
            <?php else: ?>
            <p style="text-align: center; padding: 20px;">No hay registros de IMC</p>
            <?php endif; ?>
        </div>
        
        <div style="text-align: center; margin-top: 30px;">
            <button onclick="window.location.href='registros_imc.php?action=show'">📋 VER TODOS LOS REGISTROS</button>
            <button onclick="window.location.href='calculadora.php'">🧮 CALCULADORA IMC</button>
            <button onclick="window.print()">🖨️ IMPRIMIR REPORTE</button>
        </div>
        
        <?php mysqli_close($conexion); ?>
    </div>
    
    <script>
        // Gráfico de distribución por categoría
        const categoriaCtx = document.getElementById('categoriaChart').getContext('2d');
        const categoriaChart = new Chart(categoriaCtx, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($categorias_data); ?>,
                datasets: [{
                    data: <?php echo json_encode($cantidades_data); ?>,
                    backgroundColor: <?php echo json_encode($colores_data); ?>,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right',
                    },
                    title: {
                        display: true,
                        text: 'Distribución de Pacientes por Categoría IMC'
                    }
                }
            }
        });
        
        // Gráfico de IMC por edad
        const edadCtx = document.getElementById('edadChart').getContext('2d');
        const edadChart = new Chart(edadCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($rangos_edad); ?>,
                datasets: [{
                    label: 'IMC Promedio',
                    data: <?php echo json_encode($imc_por_edad); ?>,
                    backgroundColor: 'rgba(12, 59, 108, 0.7)',
                    borderColor: 'rgba(12, 59, 108, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: false,
                        title: {
                            display: true,
                            text: 'IMC Promedio'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Rango de Edad'
                        }
                    }
                },
                plugins: {
                    title: {
                        display: true,
                        text: 'IMC Promedio por Rango de Edad'
                    }
                }
            }
        });
        
        // Función para exportar datos
        function exportarDatos() {
            const datos = {
                pacientes: <?php echo $total_pacientes; ?>,
                registros: <?php echo $total_registros; ?>,
                imc_promedio: <?php echo $promedio_imc; ?>,
                categorias: <?php echo json_encode($categorias_data); ?>,
                cantidades: <?php echo json_encode($cantidades_data); ?>
            };
            
            const datosStr = JSON.stringify(datos, null, 2);
            const blob = new Blob([datosStr], { type: 'application/json' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'reporte_imc_' + new Date().toISOString().split('T')[0] + '.json';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        }
    </script>
</body>
</html>