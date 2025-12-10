<?php

require_once 'adventTools.php';

$debug = true;


function checkIdInRange($id, $range) {

    $ranges = explode('-', $range);

    $start = intval($ranges[0]);
    $end   = intval($ranges[1]);

    if ($id >= $start and $id <= $end) {
        return true;
    }
}

function main() {

    $data = loadPuzzzDataAsArray('5');

    $mainData = $data[0];
    $testData = $data[1];

    $workingData = $mainData;
    $ranges = [];
    $ids = [];
    $fresh = [];

    foreach ($workingData as $line) {

        if (str_contains($line, '-')) {
            $ranges[] = $line;
        } else {
            if ($line != '') {
                $ids[] = $line;
            }
        }
    }
    say($ranges);
    say($ids);

    foreach ($ids as $id) {
        foreach ($ranges as $range) {
            $inRange = checkIdInRange($id, $range);
            if ($inRange) {
                say($id . ' in ' . $range);
                $fresh[] = $id;
            }
        }
    }

    say(sizeof(array_unique($fresh)));
}


main();
