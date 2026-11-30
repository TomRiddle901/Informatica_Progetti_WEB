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

        // Controllo corretto passaggio dei dati
        if (!isset($nome) && !isset($cognome) && !isset($numeroTelefono) && !isset($email)){
            echo "<p style='color: #ff0000'>Errore: i dati non sono stati ricevuti correttamente</p>";
        }

        // Controllo dell'esistenza dei dati nel json
        if (file_exists("rubrica.json")){
            $contenutoJson = file_get_contents("rubrica.json");

            $datiDecodificati = json_decode($contenutoJson);

            for ($i = 0; $i < sizeof($datiDecodificati); $i++){
                if ($datiDecodificati['nome'] == $nome && $datiDecodificati['cognome'] == $cognome &&
                $datiDecodificati['numeroTelefono'] == $numeroTelefono && $datiDecodificati['email'] == $email){
                    echo "<p style='color: #ff6e00'>L'utente da te inserito esiste già</p>";
                }
            }
        }
    ?>
</body>
</html>