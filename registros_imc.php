<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registros IMC - Sistema IMC</title>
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
        
        .form {
            background: #f0f8ff;
            padding: 25px;
            border-radius: 8px;
            border: 2px solid #c8e0f0;
            margin-bottom: 30px;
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
        
        tr:hover {
            background-color: #e8f4fc;
        }
        
        .actions a {
            color: #0c3b6c;
            text-decoration: none;
            font-weight: 600;
            margin: 0 5px;
            padding: 5px 10px;
            border-radius: 4px;
            transition: all 0.3s ease;
        }
        
        .actions a:hover {
            background-color: #0c3b6c;
            color: white;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #c3e6cb;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 6px;
            border: 1px solid #f5c6cb;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .imc-indicator {
            padding: 5px 10px;
            border-radius: 4px;
            font-weight: bold;
            text-align: center;
            display: inline-block;
            min-width: 100px;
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
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .info-box h3 {
            color: #0c3b6c;
            margin-bottom: 10px;
        }
        
        .imc-result {
            background: #0c3b6c;
            color: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            margin: 20px 0;
            font-size: 18px;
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
        
        select.form_input {
            padding: 12px 15px;
            height: 48px;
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
        
        <?php
        // Función para calcular IMC y categoría
        function calcularIMC($peso, $altura) {
            if ($altura <= 0) return array('imc' => 0, 'categoria' => 'Error');
            
            $imc = $peso / ($altura * $altura);
            $imc = round($imc, 2);
            
            if ($imc < 18.5) {
                $categoria = "Bajo peso";
                $clase = "bajo-peso";
            } elseif ($imc >= 18.5 && $imc < 25) {
                $categoria = "Normal";
                $clase = "normal";
            } elseif ($imc >= 25 && $imc < 30) {
                $categoria = "Sobrepeso";
                $clase = "sobrepeso";
            } elseif ($imc >= 30 && $imc < 35) {
                $categoria = "Obesidad I";
                $clase = "obesidad-i";
            } elseif ($imc >= 35 && $imc < 40) {
                $categoria = "Obesidad II";
                $clase = "obesidad-ii";
            } else {
                $categoria = "Obesidad III";
                $clase = "obesidad-iii";
            }
            
            return array('imc' => $imc, 'categoria' => $categoria, 'clase' => $clase);
        }
        
        $conexion = mysqli_connect("localhost","root","","sistema_imc");
        if (!$conexion) {
            die("Error de conexión: " . mysqli_connect_error());
        }
        
        $action = isset($_GET['action']) ? $_GET['action'] : 'form';
        
        // Insertar nuevo registro
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['insert'])) {
            $id_registro = $_POST['id_registro'];
            $id_paciente = $_POST['id_paciente'];
            $fecha = $_POST['fecha'];
            $peso = $_POST['peso'];
            $altura = $_POST['altura'];
            
            // Calcular IMC
            $resultado_imc = calcularIMC($peso, $altura);
            $imc = $resultado_imc['imc'];
            $categoria = $resultado_imc['categoria'];
            
            $sql = "INSERT INTO registros_imc(id_registro, id_paciente, fecha, peso, altura, imc, categoria) 
                      VALUES ('$id_registro', '$id_paciente','$fecha','$peso','$altura','$imc','$categoria')";
            $ejecutar = mysqli_query($conexion, $sql);
            
            if ($ejecutar) {
                echo "<div class='success'>
                        <h2>✅ Registro guardado correctamente</h2>
                        <p>IMC calculado: <strong>$imc</strong> - Categoría: <span class='imc-indicator {$resultado_imc['clase']}'>$categoria</span></p>
                      </div>";
                echo "<script>alert('Registro IMC guardado\\nIMC: $imc\\nCategoría: $categoria');</script>";
            } else {
                echo "<div class='error'><h2>❌ Error al guardar registro</h2></div>";
                echo "<script>alert('Registro NO guardado');</script>";
            }
        }
        
        // Actualizar registro
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
            $id_registro = $_POST['id_registro'];
            $id_paciente = $_POST['id_paciente'];
            $fecha = $_POST['fecha'];
            $peso = $_POST['peso'];
            $altura = $_POST['altura'];
            
            // Recalcular IMC
            $resultado_imc = calcularIMC($peso, $altura);
            $imc = $resultado_imc['imc'];
            $categoria = $resultado_imc['categoria'];
            
            $sql = "UPDATE registros_imc 
                    SET id_paciente='$id_paciente', fecha='$fecha', peso='$peso', altura='$altura', 
                        imc='$imc', categoria='$categoria'
                    WHERE id_registro='$id_registro'";

            if (mysqli_query($conexion, $sql)) {
                echo "<script>alert('Registro actualizado\\nNuevo IMC: $imc\\nCategoría: $categoria');</script>";
                $action = 'show';
            } else {
                echo "<div class='error'>Error al actualizar: " . mysqli_error($conexion) . "</div>";
            }
        }
        
        // Eliminar registro
        if (isset($_GET['delete'])) {
            $id_registro = $_GET['delete'];
            $sql = "DELETE FROM registros_imc WHERE id_registro='$id_registro'";

            if (mysqli_query($conexion, $sql)) {
                echo "<script>alert('Registro eliminado correctamente');</script>";
                $action = 'show';
            } else {
                echo "<div class='error'>Error al eliminar: " . mysqli_error($conexion) . "</div>";
            }
        }
        
        // Obtener lista de pacientes para select
        $pacientes = array();
        $sql_pacientes = "SELECT id_paciente, nombre FROM pacientes ORDER BY nombre";
        $result_pacientes = mysqli_query($conexion, $sql_pacientes);
        while ($row = mysqli_fetch_assoc($result_pacientes)) {
            $pacientes[$row['id_paciente']] = $row['nombre'];
        }
        
        if ($action == 'form') {
        ?>
            <h1>📊 Registrar IMC</h1>
            
            <div class="info-box">
                <h3>📋 Escala de IMC (OMS)</h3>
                <div class="imc-scale">
                    <div class="scale-item" style="background:#3498db; color:white;">&lt; 18.5<br>Bajo peso</div>
                    <div class="scale-item" style="background:#2ecc71; color:white;">18.5-24.9<br>Normal</div>
                    <div class="scale-item" style="background:#f39c12; color:white;">25-29.9<br>Sobrepeso</div>
                    <div class="scale-item" style="background:#e74c3c; color:white;">30-34.9<br>Obesidad I</div>
                    <div class="scale-item" style="background:#c0392b; color:white;">35-39.9<br>Obesidad II</div>
                    <div class="scale-item" style="background:#8b0000; color:white;">&gt;= 40<br>Obesidad III</div>
                </div>
            </div>
            
            <form method="POST" class="form">
                <input type="hidden" name="insert" value="1">
                
                <div class="two-columns">
                    <div>
                        <label class="form_label">ID Registro</label>
                        <input class="form_input" type="text" name="id_registro" required>
                        
                        <label class="form_label">Paciente</label>
                        <select class="form_input" name="id_paciente" required>
                            <option value="">Seleccionar paciente...</option>
                            <?php foreach ($pacientes as $id => $nombre): ?>
                                <option value="<?php echo $id; ?>"><?php echo $nombre; ?> (ID: <?php echo $id; ?>)</option>
                            <?php endforeach; ?>
                        </select>
                        
                        <label class="form_label">Fecha (YYYY-MM-DD)</label>
                        <input class="form_input" type="text" name="fecha" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    
                    <div>
                        <label class="form_label">Peso (kg)</label>
                        <input class="form_input" type="number" step="0.1" name="peso" placeholder="Ej: 70.5" required>
                        
                        <label class="form_label">Altura (m)</label>
                        <input class="form_input" type="number" step="0.01" name="altura" placeholder="Ej: 1.75" required>
                        
                        <div style="margin-top: 40px;">
                            <button type="submit">📥 GUARDAR Y CALCULAR IMC</button>
                            <button type="button" onclick="window.location.href='?action=show'">📋 VER REGISTROS</button>
                        </div>
                    </div>
                </div>
            </form>
        <?php
        }
        
        if ($action == 'edit') {
            $id_registro = $_GET['edit'];
            $sql = "SELECT * FROM registros_imc WHERE id_registro='$id_registro'";
            $resultado = mysqli_query($conexion, $sql);
            $fila = mysqli_fetch_assoc($resultado);
            
            // Obtener nombre del paciente
            $nombre_paciente = "";
            if (!empty($pacientes[$fila['id_paciente']])) {
                $nombre_paciente = $pacientes[$fila['id_paciente']];
            }
        ?>
            <h1>✏️ Modificar Registro IMC</h1>
            
            <?php
            // Calcular IMC actual para mostrar
            $imc_actual = calcularIMC($fila['peso'], $fila['altura']);
            ?>
            
            <div class="imc-result">
                <h3>IMC Actual: <?php echo $fila['imc']; ?></h3>
                <p>Categoría: <span class="imc-indicator <?php echo $imc_actual['clase']; ?>"><?php echo $fila['categoria']; ?></span></p>
            </div>
            
            <form method="POST" class="form">
                <input type="hidden" name="update" value="1">
                <input class="form_input" type="hidden" name="id_registro" value="<?php echo $fila['id_registro']; ?>">
                
                <div class="two-columns">
                    <div>
                        <label class="form_label">Paciente:</label>
                        <select class="form_input" name="id_paciente" required>
                            <option value="<?php echo $fila['id_paciente']; ?>"><?php echo $nombre_paciente; ?> (Actual)</option>
                            <?php foreach ($pacientes as $id => $nombre): ?>
                                <?php if ($id != $fila['id_paciente']): ?>
                                    <option value="<?php echo $id; ?>"><?php echo $nombre; ?></option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                        
                        <label class="form_label">Fecha:</label>
                        <input class="form_input" type="text" name="fecha" value="<?php echo $fila['fecha']; ?>" required>
                    </div>
                    
                    <div>
                        <label class="form_label">Peso (kg):</label>
                        <input class="form_input" type="number" step="0.1" name="peso" value="<?php echo $fila['peso']; ?>" required>
                        
                        <label class="form_label">Altura (m):</label>
                        <input class="form_input" type="number" step="0.01" name="altura" value="<?php echo $fila['altura']; ?>" required>
                        
                        <div style="margin-top: 40px;">
                            <button type="submit">💾 GUARDAR CAMBIOS</button>
                            <button type="button" onclick="window.location.href='?action=show'">❌ CANCELAR</button>
                        </div>
                    </div>
                </div>
            </form>
        <?php
        }
        
        if ($action == 'show') {
        ?>
            <h1>📈 Historial de Registros IMC</h1>
            
            <table>
                <tr>
                    <th>ID Reg.</th>
                    <th>Paciente</th>
                    <th>Fecha</th>
                    <th>Peso (kg)</th>
                    <th>Altura (m)</th>
                    <th>IMC</th>
                    <th>Categoría</th>
                    <th>Acciones</th>
                </tr>
                <?php
                $sql = "SELECT r.*, p.nombre as nombre_paciente 
                        FROM registros_imc r 
                        LEFT JOIN pacientes p ON r.id_paciente = p.id_paciente 
                        ORDER BY r.fecha DESC";
                $resultado = mysqli_query($conexion, $sql);
                
                $total_registros = 0;
                $suma_imc = 0;
                
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    $total_registros++;
                    $suma_imc += $fila['imc'];
                    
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
                    
                    echo "<tr>";
                    echo "<td>".$fila['id_registro']."</td>";
                    echo "<td>".$fila['nombre_paciente']."</td>";
                    echo "<td>".$fila['fecha']."</td>";
                    echo "<td>".$fila['peso']." kg</td>";
                    echo "<td>".$fila['altura']." m</td>";
                    echo "<td><strong>".$fila['imc']."</strong></td>";
                    echo "<td><span class='imc-indicator $clase_css'>".$fila['categoria']."</span></td>";
                    echo "<td class='actions'>
                            <a href='?action=edit&edit=".$fila['id_registro']."'>✏️</a> | 
                            <a href='?action=show&delete=".$fila['id_registro']."' onclick=\"return confirm('¿Eliminar registro del ".$fila['fecha']."?');\">🗑️</a>
                          </td>";
                    echo "</tr>";
                }
                
                if ($total_registros == 0) {
                    echo "<tr><td colspan='8' style='text-align: center; padding: 30px;'>No hay registros de IMC</td></tr>";
                }
                ?>
            </table>
            
            <?php if ($total_registros > 0): ?>
            <div class="info-box" style="margin-top: 20px;">
                <h3>📊 Estadísticas</h3>
                <p>• Total de registros: <strong><?php echo $total_registros; ?></strong></p>
                <p>• IMC promedio: <strong><?php echo round($suma_imc / $total_registros, 2); ?></strong></p>
            </div>
            <?php endif; ?>
            
            <footer style="text-align: center; margin-top: 30px;">
                <button onclick="window.location.href='?action=form'">➕ NUEVO REGISTRO</button>
                <button onclick="window.location.href='calculadora.php'">🧮 CALCULADORA IMC</button>
            </footer>
        <?php
        }
        
        mysqli_close($conexion);
        ?>
    </div>
</body>
</html>