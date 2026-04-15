<?php include("conexion.php"); ?>

<h2>Actualizar Proveedor</h2>

<form method="POST">
    ID: <input type="number" name="id_proveedor"><br>
    Razón Social: <input type="text" name="razonsocial"><br>
    Dirección: <input type="text" name="direccion"><br>
    Teléfono: <input type="text" name="telefono"><br><br>
    <input type="submit" name="actualizar" value="Actualizar">
</form>

<?php
if (isset($_POST['actualizar'])) {
    $sql = "UPDATE proveedor 
            SET razonsocial=:razonsocial, direccion=:direccion, telefono=:telefono
            WHERE id_proveedor=:id";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':razonsocial' => $_POST['razonsocial'],
        ':direccion' => $_POST['direccion'],
        ':telefono' => $_POST['telefono'],
        ':id' => $_POST['id_proveedor']
    ]);

    echo "Proveedor actualizado";
}
?>