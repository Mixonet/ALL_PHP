<?php

echo "ЧЕГО СКАЗАТЬ-ТО ХОТЕЛ, МИЛОК?!\n";

$byeCount = 0;

while (true) {
    echo "> ";
    $input = trim(fgets(STDIN));

    if (mb_strtoupper($input, 'UTF-8') == 'ПОКА!') {
        $byeCount++;
        if ($byeCount == 3) {
            echo "ДО СВИДАНИЯ, МИЛЫЙ!\n";
            break;
        }
        $year = rand(1930, 1950);
        echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
    } else {
        $byeCount = 0;

        if (substr($input, -1) == '!') {
            $year = rand(1930, 1950);
            echo "НЕТ, НИ РАЗУ С $year ГОДА!\n";
        } else {
            echo "АСЬ?! ГОВОРИ ГРОМЧЕ, ВНУЧЕК!\n";
        }
    }
}