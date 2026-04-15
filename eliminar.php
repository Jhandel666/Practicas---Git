<?php include("conexion.php"); ?>

<h2>Eliminar Cliente</h2>

<form method="POST">
    ID Cliente: <input type="number" name="id_cliente"><br><br>
    <input type="submit" name="eliminar" value="Eliminar">
</form>

<?php
if (isset($_POST['eliminar'])) {

    $sql = "DELETE FROM clientes WHERE id_cliente = :id";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':id' => $_POST['id_cliente']
    ]);

    echo "Cliente eliminado";
}
?>