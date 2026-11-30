<?php
    $json = file_get_contents("rubrica.json");
    $jsonDecodificato = json_decode($json, true);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Rubrica Telefonica</title>
</head>
<body>
    <h1>Rubrica Telefonica</h1>
    <?php
        if (!isset($jsonDecodificato)){
            echo "<p style='color: #ff0000'>Errore nella lettura del file <code>rubrica.json</code></p>";
        }
    ?>
    <table>
        <tr>
            <th>Nome</th>
            <th>Cognome</th>
            <th>Numero di Telefono</th>
            <th>Email</th>
        </tr>
    </table>
</body>
</html>