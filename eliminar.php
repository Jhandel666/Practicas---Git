<?php include("conexion.php"); ?>

<h2>Eliminar Categoría</h2>

<form method="POST">
    ID Categoría: <input type="number" name="id_categoria"><br><br>
    <input type="submit" name="eliminar" value="Eliminar">
</form>

<?php
if (isset($_POST['eliminar'])) {

    $sql = "DELETE FROM categoria WHERE id_categoria = :id";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':id' => $_POST['id_categoria']
    ]);

    echo "Categoría eliminada";
}
?>