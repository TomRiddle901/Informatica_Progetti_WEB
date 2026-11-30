<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Info Salvataggio Dati</title>
    <style>
        p{
            font-size: 16px;
        }
    </style>

</head>
<body>
    <h1>Info Salvataggio Dati</h1>
    <?php
        // Salvataggio dei dati ricevuti dal form
        $nome = $_POST["inputNome"];
        $cognome = $_POST["inputCognome"];
        $numeroTelefono = $_POST["inputNumeroTelefono"];
        $email = $_POST["inputEmail"];

        // Controllo corretto passaggio dei dati
        if (!isset($nome) && !isset($cognome) && !isset($numeroTelefono) && !isset($email)){
            echo "<p style='color: #ff0000'>Errore: i dati non sono stati ricevuti correttamente</p>";
            exit(1);
        }

        // Crea un array di dati per il file json
        $datiJson = ["nome" => $nome,
                    "cognome" => $cognome,
                    "numeroTelefono" => $numeroTelefono,
                    "email" => $email];

        // Controllo dell'esistenza dei dati nel json
        if (file_exists("rubrica.json")){
            $utenteEsiste = false;
            $contenutoJson = file_get_contents("rubrica.json"); // Prende il contenuto del file json
            $datiDecodificati = json_decode($contenutoJson, true); // Decodifica il file json

            for ($i = 0; $i < count($datiDecodificati); $i++){
                if ($datiDecodificati[$i]['nome'] == $nome && $datiDecodificati[$i]['cognome'] == $cognome ||
                $datiDecodificati[$i]['numeroTelefono'] == $numeroTelefono || $datiDecodificati[$i]['email'] == $email){
                    $utenteEsiste = true;
                }
            }

            if ($utenteEsiste){
                echo "<p style='color: #ff6e00'>L'utente da te inserito esiste già</p>";
            }else{
                // Aggiunglo all'elenco se l'utente non esiste
                $datiDecodificati[] = $datiJson;
                $jsonFormattato = json_encode($datiDecodificati, JSON_PRETTY_PRINT);
                file_put_contents("rubrica.json", $jsonFormattato);

                echo "<p style='color: #00cb12'>Utente inserito correttamente</p>";
            }
        }else{
            $jsonFormattato = json_encode([$datiJson], JSON_PRETTY_PRINT);
            file_put_contents("rubrica.json", $jsonFormattato);

            echo "<p style='color: #00cb12'>Rubrica creata correttamente</p>";
            echo "<p style='color: #00cb12'>Utente inserito correttamente</p>";
        }
    ?>

    <button type="button" id="tornaIndietroBtn" onclick="window.location.href = 'index.php'">
        Torna Indietro
    </button>
</body>
</html>