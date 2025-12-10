<?php

require_once 'adventTools.php';

$debug = true;
$count = 0;
$grid = [];
$newGrid = [];

function checkIndex($x, $y) {

    global $grid;
    $character = $grid[$y][$x];
    //say($x . ' and ' . $y . ' is a ' . $character);
    return ($character);
}

function checkAround($x, $y) {

    $localCount = 0;
    global $count;

    $topLeft  = [$x - 1, $y - 1];
    $top      = [$x, $y - 1];
    $topRight = [$x + 1, $y - 1];
    $left     = [$x - 1, $y];
    $right    = [$x + 1, $y];
    $botLeft  = [$x - 1, $y + 1];
    $bottom   = [$x, $y + 1];
    $botRight = [$x + 1, $y + 1];

    $toCheck = [$topLeft, $top, $topRight, $left, $right, $botLeft, $bottom, $botRight];

    //say('Checking ' . $x . ' ' . $y);
    foreach ($toCheck as $index) {
        $char = checkIndex($index[0], $index[1]);
        if ($char === '@') {
            $localCount++;
        }
    }
    //say('count for this one is ' . $localCount);
    if ($localCount < 4) {
        $count++;
        global $newGrid;

        $tempGrid = $newGrid;
        $tempGrid[$y][$x] = '.';
        $newGrid = $tempGrid;
    }
}

function main() {

    $data = loadPuzzzDataAsArray('4');

    $mainData = $data[0];
    $testData = $data[1];

    $workingData = $mainData;

    global $grid;
    global $newGrid;
    global $count;

    $grid = $workingData;
    $newGrid = $workingData;
    $startCount = $count;
    say($workingData);

    while (true) {
        foreach ($workingData as $y => $line) {

            //skip first and last line of padding data
            if ($y === 0 or $y > sizeof($workingData) - 2) {
                continue;
            }

            $chars = str_split($line, 1);

            foreach ($chars as $x => $char) {
                if ($x === 0 or $x > sizeof($chars) - 2) {
                    continue;
                }
                if (checkIndex($x, $y) === '@') {
                    checkAround($x, $y);
                } else {
                    //say($x . ' and ' . $y . ' is not a roll');
                }
            }
        }

        say($newGrid);
        $grid = $newGrid;
        $endCount = $count;
        say($startCount . ' ' . $endCount);
        if ($startCount === $endCount) {
            break;
        }
    }
}


main();
say($count);
