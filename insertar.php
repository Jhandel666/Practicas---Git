<?php include("conexion.php"); ?>

<h2>Registrar Categoría</h2>

<form method="POST">
    Descripción: <input type="text" name="descripcion"><br><br>
    <input type="submit" name="guardar" value="Guardar">
</form>

<?php
if (isset($_POST['guardar'])) {
    $sql = "INSERT INTO categoria (descripcion) VALUES (:descripcion)";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':descripcion' => $_POST['descripcion']
    ]);
    echo "Categoría registrada";
}
?>