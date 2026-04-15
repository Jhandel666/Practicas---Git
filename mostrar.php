<?php include("conexion.php"); ?>

<h2>Clientes (Tabla Completa)</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombres</th>
    <th>Apellidos</th>
    <th>Dirección</th>
    <th>Teléfono</th>
</tr>

<?php
$sql = $conexion->query("SELECT * FROM clientes");

foreach ($sql as $row) {
    echo "<tr>
        <td>{$row['id_cliente']}</td>
        <td>{$row['nombres']}</td>
        <td>{$row['apellidos']}</td>
        <td>{$row['direccion']}</td>
        <td>{$row['telefono']}</td>
    </tr>";
}
?>
</table>