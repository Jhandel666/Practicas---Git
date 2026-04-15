<?php include("conexion.php"); ?>

<h2>Registrar Proveedor</h2>

<form method="POST">
    Razón Social: <input type="text" name="razonsocial"><br>
    Dirección: <input type="text" name="direccion"><br>
    Teléfono: <input type="text" name="telefono"><br><br>
    <input type="submit" name="guardar" value="Guardar">
</form>

<?php
if (isset($_POST['guardar'])) {
    $sql = "INSERT INTO proveedor (razonsocial, direccion, telefono)
            VALUES (:razonsocial, :direccion, :telefono)";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ':razonsocial' => $_POST['razonsocial'],
        ':direccion' => $_POST['direccion'],
        ':telefono' => $_POST['telefono']
    ]);

    echo "Proveedor registrado";
}
?>