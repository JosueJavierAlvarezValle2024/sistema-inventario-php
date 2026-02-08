<?php
include 'conexion.php';

$mensaje = "";

// --- LÓGICA 1: ELIMINAR (DELETE) ---
// Verificamos si la URL trae ?borrar=ID
if (isset($_GET['borrar'])) {
    $id_a_borrar = $_GET['borrar'];
    
    // Ejecutamos la orden de borrado
    $sql_borrar = "DELETE FROM productos WHERE id = $id_a_borrar";
    
    if ($conn->query($sql_borrar) === TRUE) {
        $mensaje = "Producto eliminado correctamente.";
    } else {
        $mensaje = "Error al eliminar: " . $conn->error;
    }
}

// --- LÓGICA 2: GUARDAR NUEVO (INSERT) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $categoria_id = $_POST['categoria_id'];
    $proveedor_id = $_POST['proveedor_id'];

    if(!empty($nombre) && !empty($precio)) {
        $sql_insertar = "INSERT INTO productos (nombre, precio, stock, categoria_id, proveedor_id) 
                         VALUES ('$nombre', '$precio', '$stock', '$categoria_id', '$proveedor_id')";

        if ($conn->query($sql_insertar) === TRUE) {
            $mensaje = "¡Producto registrado correctamente!";
        } else {
            $mensaje = "Error al guardar: " . $conn->error;
        }
    }
}

// --- CONSULTAS PARA LLENAR LA TABLA Y SELECTS ---
$lista_categorias = $conn->query("SELECT * FROM categorias");
$lista_proveedores = $conn->query("SELECT * FROM proveedores");

$sql_inventario = "SELECT p.id, p.nombre, p.precio, p.stock, c.nombre AS nombre_cat, pr.nombre AS nombre_prov 
                   FROM productos p 
                   INNER JOIN categorias c ON p.categoria_id = c.id 
                   INNER JOIN proveedores pr ON p.proveedor_id = pr.id
                   ORDER BY p.id DESC";
$resultado_inventario = $conn->query($sql_inventario);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Inventario</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; margin: 0; padding: 20px; }
        .contenedor { max-width: 1000px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; }
        h1 { text-align: center; color: #2c3e50; }
        
        /* Formulario */
        .fila-formulario { display: flex; gap: 15px; margin-bottom: 15px; }
        .campo { flex: 1; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; }
        button { width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background-color: #219150; }

        /* Tabla */
        table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #34495e; color: white; }
        
        /* Botón Eliminar (Estilo Rojo) */
        .btn-borrar {
            background-color: #e74c3c;
            color: white;
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-borrar:hover { background-color: #c0392b; }

        .alerta { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
    </style>
</head>
<body>

<div class="contenedor">
    <h1>Gestión de Inventario</h1>

    <?php if ($mensaje != ""): ?>
        <div class="alerta"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST" action="index.php">
        <div class="fila-formulario">
            <div class="campo">
                <label>Nombre:</label>
                <input type="text" name="nombre" required>
            </div>
            <div class="campo">
                <label>Precio:</label>
                <input type="number" step="0.01" name="precio" required>
            </div>
            <div class="campo">
                <label>Stock:</label>
                <input type="number" name="stock" required>
            </div>
        </div>
        <div class="fila-formulario">
            <div class="campo">
                <select name="categoria_id" required>
                    <option value="">-- Categoría --</option>
                    <?php while($cat = $lista_categorias->fetch_assoc()) { echo "<option value='".$cat['id']."'>".$cat['nombre']."</option>"; } ?>
                </select>
            </div>
            <div class="campo">
                <select name="proveedor_id" required>
                    <option value="">-- Proveedor --</option>
                    <?php while($prov = $lista_proveedores->fetch_assoc()) { echo "<option value='".$prov['id']."'>".$prov['nombre']."</option>"; } ?>
                </select>
            </div>
        </div>
        <button type="submit">Guardar Producto</button>
    </form>

    <hr>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cat / Prov</th>
                <th>Acciones</th> </tr>
        </thead>
        <tbody>
            <?php
            if ($resultado_inventario->num_rows > 0) {
                while($fila = $resultado_inventario->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $fila['id'] . "</td>";
                    echo "<td>" . $fila['nombre'] . "</td>";
                    echo "<td>$" . number_format($fila['precio'], 2) . "</td>";
                    echo "<td>" . $fila['nombre_cat'] . " / " . $fila['nombre_prov'] . "</td>";
                    
                    // --- AQUÍ ESTÁ EL BOTÓN DE ELIMINAR ---
                    // Crea un enlace que envía el ID a borrar por la URL (GET)
                    echo "<td>";
                    echo "<a href='index.php?borrar=" . $fila['id'] . "' class='btn-borrar' onclick='return confirm(\"¿Estás seguro de eliminar este producto?\");'>Eliminar</a>";
                    echo "</td>";
                    
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' style='text-align:center'>Vacío</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>