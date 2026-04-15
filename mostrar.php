<?php include("conexion.php"); ?>

<h2>Clientes (ID - Nombres)</h2>

<table border="1">
<tr>
    <th>ID</th>
    <th>Nombres</th>
</tr>

<?php
$sql = $conexion->query("SELECT id_cliente, nombres FROM clientes");

foreach ($sql as $row) {
    echo "<tr>
        <td>{$row['id_cliente']}</td>
        <td>{$row['nombres']}</td>
    </tr>";
}
?>
</table>