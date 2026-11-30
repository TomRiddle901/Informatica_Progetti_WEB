<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Gestore Rubrica Telefonica</title>
</head>
<body>
    <h1>Gestore Rubrica Telefonica</h1>

    <form id="formRubrica" method="post" action="salvaJson.php">
        <label for="inputNome" id="inputNomeLbl">Nome: </label>
        <input type="text" id="inputNome" name="inputNome" required><br>

        <label for="inputCognome" id="inputCognomeLbl">Cognome: </label>
        <input type="text" id="inputCognome" name="inputCognome" required><br>

        <label for="inputNumeroTelefono" id="inputNumeroTelefonoLbl">Numero di telefono: </label>
        <input type="tel" id="inputNumeroTelefono" name="inputNumeroTelefono" required><br>

        <label for="inputEmail" id="inputEmailLbl">Email: </label>
        <input type="email" id="inputEmail" name="inputEmail" required><br>

        <button type="submit" id="inviaInformazioni">Aggiungi numero</button>
    </form>

    <button type="button" id="mostrRubrica" onclick="window.location.href = 'mostraRubrica.php">
        Mostra Rubrica Telefonica
    </button>
</body>
</html>