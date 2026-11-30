<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Info Salvataggio Dati</title>
</head>
<body>
    <?php
        // Salvataggio dei dati ricevuti dal form
        $nome = $_POST["inputNome"];
        $cognome = $_POST["inputCognome"];
        $numeroTelefono = $_POST["inputNumeroTelefono"];
        $email = $_POST["inputEmail"];

        // Controllo esistenza dati
        if (!isset($nome) && !isset($cognome) && !isset($numeroTelefono) && !isset($email)){
            echo "<p style='color: #ff0000'>Errore: i dati non sono stati ricevuti correttamente</p>";
        }
    ?>
</body>
</html>