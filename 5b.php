<?php

ini_set('memory_limit', '24048M');
require_once 'adventTools.php';

$debug = true;
$fresh = [];

function compressRanges() {
}

function iterateRange($range) {

    $ranges = explode('-', $range);

    $start = intval($ranges[0]);
    $end   = intval($ranges[1]);

    global $fresh;

    for ($i = $start; $i <= $end; $i++) {
        $index = sizeof($fresh) + 1;
        $fresh[$index] = $i;
    }

    //$fresh = array_unique($fresh);
}

function main() {

    $data = loadPuzzzDataAsArray('5');

    $mainData = $data[0];
    $testData = $data[1];

    $workingData = $testData;
    $ranges = [];
    $ids = [];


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

    foreach ($ranges as $key => $range) {

        $span = explode('-', $range);

        $start = intval($span[0]);
        $end   = intval($span[1]);
        say($range);

        foreach ($ranges as $innerKey => $innerRange) {
            if ($key === $innerKey) {
                continue;
            }

            $innerSpan = explode('-', $innerRange);

            $innerStart = intval($innerSpan[0]);
            $innerEnd   = intval($innerSpan[1]);
            say('checking against ' . $innerRange);

            if ($end < $innerStart) {
                say('no overlap');
            } else if ($start > $innerEnd) {
                say('no overlap');
            } else {
                say('overlap');
            }
        }
    }
    exit;
    // say($ids);


    foreach ($ranges as $range) {
        iterateRange($range);
    }

    global $fresh;
    say($fresh);
    say(sizeof(array_unique($fresh)));
}


main();
