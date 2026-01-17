<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pacientes - Sistema IMC</title>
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
            max-width: 1000px;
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
        
        select.form_input {
            padding: 12px 15px;
            height: 48px;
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
        $conexion = mysqli_connect("localhost","root","","sistema_imc");
        if (!$conexion) {
            die("Error de conexión: " . mysqli_connect_error());
        }
        
        $action = isset($_GET['action']) ? $_GET['action'] : 'form';
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['insert'])) {
            $id_paciente = $_POST['id_paciente'];
            $nombre = $_POST['nombre'];
            $edad = $_POST['edad'];
            $sexo = $_POST['sexo'];
            $telefono = $_POST['telefono'];
            
            $sql = "INSERT INTO pacientes(id_paciente, nombre, edad, sexo, telefono) 
                      VALUES ('$id_paciente', '$nombre','$edad','$sexo','$telefono')";
            $ejecutar = mysqli_query($conexion, $sql);
            
            if ($ejecutar) {
                echo "<div class='success'><h2>✅ Paciente registrado correctamente</h2></div>";
                echo "<script>alert('Paciente registrado correctamente');</script>";
            } else {
                echo "<div class='error'><h2>❌ Error al registrar paciente</h2></div>";
                echo "<script>alert('Paciente NO registrado');</script>";
            }
        }
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
            $id_paciente = $_POST['id_paciente'];
            $nombre = $_POST['nombre'];
            $edad = $_POST['edad'];
            $sexo = $_POST['sexo'];
            $telefono = $_POST['telefono'];
            
            $sql = "UPDATE pacientes 
                    SET nombre='$nombre', edad='$edad', sexo='$sexo', telefono='$telefono'
                    WHERE id_paciente='$id_paciente'";

            if (mysqli_query($conexion, $sql)) {
                echo "<script>alert('Paciente actualizado correctamente');</script>";
                $action = 'show';
            } else {
                echo "<div class='error'>Error al actualizar: " . mysqli_error($conexion) . "</div>";
            }
        }
        
        if (isset($_GET['delete'])) {
            $id_paciente = $_GET['delete'];
            $sql = "DELETE FROM pacientes WHERE id_paciente='$id_paciente'";

            if (mysqli_query($conexion, $sql)) {
                echo "<script>alert('Paciente eliminado correctamente');</script>";
                $action = 'show';
            } else {
                echo "<div class='error'>Error al eliminar: " . mysqli_error($conexion) . "</div>";
            }
        }
        
        if ($action == 'form') {
        ?>
            <h1>📋 Registro de Pacientes</h1>
            <form method="POST" class="form">
                <input type="hidden" name="insert" value="1">
                <label class="form_label">ID Paciente</label>
                <input class="form_input" type="text" name="id_paciente" required>
                <label class="form_label">Nombre Completo</label>
                <input class="form_input" type="text" name="nombre" required>
                <label class="form_label">Edad</label>
                <input class="form_input" type="number" name="edad" min="1" max="120" required>
                <label class="form_label">Sexo</label>
                <select class="form_input" name="sexo" required>
                    <option value="">Seleccionar...</option>
                    <option value="Masculino">Masculino</option>
                    <option value="Femenino">Femenino</option>
                    <option value="Otro">Otro</option>
                </select>
                <label class="form_label">Teléfono</label>
                <input class="form_input" type="text" name="telefono" required>
                <button type="submit">GUARDAR PACIENTE</button>
                <button type="button" onclick="window.location.href='?action=show'">VER PACIENTES</button>
            </form>
        <?php
        }
        
        if ($action == 'edit') {
            $id_paciente = $_GET['edit'];
            $sql = "SELECT * FROM pacientes WHERE id_paciente='$id_paciente'";
            $resultado = mysqli_query($conexion, $sql);
            $fila = mysqli_fetch_assoc($resultado);
        ?>
            <h1>✏️ Modificar Paciente</h1>
            <form method="POST" class="form">
                <input type="hidden" name="update" value="1">
                <input class="form_input" type="hidden" name="id_paciente" value="<?php echo $fila['id_paciente']; ?>">
                <label class="form_label">Nombre Completo:</label>
                <input class="form_input" type="text" name="nombre" value="<?php echo $fila['nombre']; ?>" required>
                <label class="form_label">Edad:</label>
                <input class="form_input" type="number" name="edad" value="<?php echo $fila['edad']; ?>" min="1" max="120" required>
                <label class="form_label">Sexo:</label>
                <select class="form_input" name="sexo" required>
                    <option value="Masculino" <?php echo ($fila['sexo'] == 'Masculino') ? 'selected' : ''; ?>>Masculino</option>
                    <option value="Femenino" <?php echo ($fila['sexo'] == 'Femenino') ? 'selected' : ''; ?>>Femenino</option>
                    <option value="Otro" <?php echo ($fila['sexo'] == 'Otro') ? 'selected' : ''; ?>>Otro</option>
                </select>
                <label class="form_label">Teléfono:</label>
                <input class="form_input" type="text" name="telefono" value="<?php echo $fila['telefono']; ?>" required>
                
                <button type="submit">GUARDAR CAMBIOS</button>
                <button type="button" onclick="window.location.href='?action=show'">CANCELAR</button>
            </form>
        <?php
        }
        
        if ($action == 'show') {
        ?>
            <h1>👥 Lista de Pacientes</h1>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Edad</th>
                    <th>Sexo</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
                <?php
                $sql = "SELECT * FROM pacientes ORDER BY nombre";
                $resultado = mysqli_query($conexion, $sql);
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    echo "<tr>";
                    echo "<td>".$fila['id_paciente']."</td>";
                    echo "<td>".$fila['nombre']."</td>";
                    echo "<td>".$fila['edad']." años</td>";
                    echo "<td>".$fila['sexo']."</td>";
                    echo "<td>".$fila['telefono']."</td>";
                    echo "<td class='actions'>
                            <a href='?action=edit&edit=".$fila['id_paciente']."'>✏️</a> | 
                            <a href='?action=show&delete=".$fila['id_paciente']."' onclick=\"return confirm('¿Eliminar paciente ".$fila['nombre']."?');\">🗑️</a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </table>
            <footer style="text-align: center; margin-top: 30px;">
                <button onclick="window.location.href='?action=form'">➕ NUEVO PACIENTE</button>
            </footer>
        <?php
        }
        
        mysqli_close($conexion);
        ?>
    </div>
</body>
</html>