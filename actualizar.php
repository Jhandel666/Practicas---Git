<?php include("conexion.php"); ?>

<h2>Actualizar Categoría</h2>

<form method="POST">
    ID: <input type="number" name="id_categoria"><br>
    Nueva Descripción: <input type="text" name="descripcion"><br><br>
    <input type="submit" name="actualizar" value="Actualizar">
</form>

<?php
if (isset($_POST['actualizar'])) {
    $sql = "UPDATE categoria 
            SET descripcion = :descripcion 
            WHERE id_categoria = :id";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':descripcion' => $_POST['descripcion'],
        ':id' => $_POST['id_categoria']
    ]);

    echo "Categoría actualizada";
}
?>