<?php
    $arrayNumeri = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    $somma = 0;

    for ($i = 0; $i < count($arrayNumeri); $i++){
        $somma += $arrayNumeri[$i];
    }
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Somma Array</title>
</head>
<body>
    <h1>Somma Array</h1>
    Somma dei numeri presenti nell'array:<br>
    <b><?php echo $somma; ?></b>
</body>
</html>