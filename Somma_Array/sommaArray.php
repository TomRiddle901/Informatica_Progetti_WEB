<?php
    $arrayNumeri[] = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
    $somma = 0;

    for ($i = 0; $i < array_count_values($arrayNumeri); $i++){
        $somma += $arrayNumeri[$i];
    }