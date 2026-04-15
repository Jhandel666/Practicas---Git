<?php include("conexion.php"); ?>

<h2>Registrar Cliente</h2>

<form method="POST">
    Nombres: <input type="text" name="nombres"><br>
    Apellidos: <input type="text" name="apellidos"><br>
    Dirección: <input type="text" name="direccion"><br>
    Teléfono: <input type="text" name="telefono"><br><br>
    <input type="submit" name="guardar" value="Guardar">
</form>

<?php
if (isset($_POST['guardar'])) {

    $sql = "INSERT INTO clientes (nombres, apellidos, direccion, telefono)
            VALUES (:nombres, :apellidos, :direccion, :telefono)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ':nombres' => $_POST['nombres'],
        ':apellidos' => $_POST['apellidos'],
        ':direccion' => $_POST['direccion'],
        ':telefono' => $_POST['telefono']
    ]);

    echo "Cliente registrado";
}
?>