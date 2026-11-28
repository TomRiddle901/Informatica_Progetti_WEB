<?php
    $arrayNumeri[] = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    $somma = 0;

    for ($i = 0; $i < array_count_values($arrayNumeri); $i++){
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
    Somma dei numeri presente nell'array:<br>
    <?php echo $somma; ?>
</body>
</html>