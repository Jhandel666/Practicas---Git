<?php include("conexion.php"); ?>

<h2>Actualizar Cliente</h2>

<form method="POST">
    ID: <input type="number" name="id_cliente"><br>
    Nombres: <input type="text" name="nombres"><br>
    Apellidos: <input type="text" name="apellidos"><br>
    Dirección: <input type="text" name="direccion"><br>
    Teléfono: <input type="text" name="telefono"><br><br>
    <input type="submit" name="actualizar" value="Actualizar">
</form>

<?php
if (isset($_POST['actualizar'])) {

    $sql = "UPDATE clientes 
            SET nombres=:nombres, apellidos=:apellidos, direccion=:direccion, telefono=:telefono
            WHERE id_cliente=:id";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ':nombres' => $_POST['nombres'],
        ':apellidos' => $_POST['apellidos'],
        ':direccion' => $_POST['direccion'],
        ':telefono' => $_POST['telefono'],
        ':id' => $_POST['id_cliente']
    ]);

    echo "Cliente actualizado";
}
?>