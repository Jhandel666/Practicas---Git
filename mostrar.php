<?php include("conexion.php"); ?>

<h2>Clientes (ID - Nombres - Apellidos)</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombres</th>
    <th>Apellidos</th>
</tr>

<?php
$sql = $conexion->query("SELECT id_cliente, nombres, apellidos FROM clientes");

foreach ($sql as $row) {
    echo "<tr>
        <td>{$row['id_cliente']}</td>
        <td>{$row['nombres']}</td>
        <td>{$row['apellidos']}</td>
    </tr>";
}
?>
</table>