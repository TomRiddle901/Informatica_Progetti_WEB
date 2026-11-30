<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Rubrica Telefonica</title>
    <style>
        table{
            border: #000000 2px solid;
            border-collapse: collapse;
        }

        th, td{
            border: #000000 1px solid;
        }
    </style>
</head>
<body>
    <h1>Rubrica Telefonica</h1>
    <?php
        if (file_exists("rubrica.json") && filesize("rubrica.json") > 0){
            $json = file_get_contents("rubrica.json");
            $jsonDecodificato = json_decode($json, true);
        }else{
            echo "<p style='color: #ff0000'>Errore nella lettura del file <code>rubrica.json</code></p>";
            echo "<p style='color: #ff0000'>Il file vuoto o inesistente</p>";
        }
    ?>
    <table>
        <tr>
            <th>Nome</th>
            <th>Cognome</th>
            <th>Numero di Telefono</th>
            <th>Email</th>
        </tr>
        <?php
            for ($i = 0; $i < sizeof($jsonDecodificato); $i++){
                echo "<tr>";
                echo "<th>" . $jsonDecodificato[$i]['nome'] . "</th>";
                echo "<th>" . $jsonDecodificato[$i]['cognome'] . "</th>";
                echo "<th>" . $jsonDecodificato[$i]['numeroTelefono'] . "</th>";
                echo "<th>" . $jsonDecodificato[$i]['email'] . "</th>";
                echo "</tr>";
            }
        ?>
    </table><br>

    <a href="index.php">
        <button type="button" id="tornaIndietroBtn">Torna indietro</button>
    </a>
</body>
</html>