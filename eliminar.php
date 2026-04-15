<?php include("conexion.php"); ?>

<h2>Eliminar Proveedor</h2>

<form method="POST">
    ID Proveedor: <input type="number" name="id_proveedor"><br><br>
    <input type="submit" name="eliminar" value="Eliminar">
</form>

<?php
if (isset($_POST['eliminar'])) {

    $sql = "DELETE FROM proveedor WHERE id_proveedor = :id";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':id' => $_POST['id_proveedor']
    ]);

    echo "Proveedor eliminado";
}
?>