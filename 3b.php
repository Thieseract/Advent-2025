<?php

require_once 'adventTools.php';

$debug = true;
$maximums = [];

function findMaxInt(array $parts, $start, $end) {

    for ($i = 9; $i > 0; $i--) {
        //say('checking ' . $i);
        foreach ($parts as $index => $part) {
            if ($index < $start or $index > $end) {
                continue;
            }
            if ($part == $i) {
                return [$part, $index];
                break 2;
            }
        }
    }
}

function splitBySize($string, $size) {

    $length = strlen($string);
    $parts = [];

    for ($i = 0; $i < $length; $i += $size) {
        $parts[] = substr($string, $i, $size);
        //say($i);
    }

    return $parts;
}

function main() {

    $data = loadPuzzzDataAsArray('3');

    $mainData = $data[0];
    $testData = $data[1];

    $workingData = $mainData;
    say($workingData);

    foreach ($workingData as $bank) {
        $parts = splitBySize($bank, 1);
        say($parts);
        // say(sizeof($parts));
        // exit;
        $start = 0;
        $values = '';

        for ($i = 0; $i < 12; $i++) {
            $end = sizeof($parts) - (12 - $i);
            //say($start . ' ' . $end);
            $digit = findMaxInt($parts, $start, $end);
            $values .= $digit[0];
            $start = $digit[1] + 1;
        }

        //say($values);
        // $firstDigit = findMaxInt($parts, 0, sizeof($parts) - 12);

        // $firstValue = $firstDigit[0];
        // $firstIndex = $firstDigit[1];

        // $secondDigit = findMaxInt($parts, $firstIndex + 1, sizeof($parts) - 11);

        // $secondValue = $secondDigit[0];
        // $SecondIndex = $secondDigit[1];

        // $thirdDigit = findMaxInt($parts, $SecondIndex + 1, sizeof($parts) - 10);

        // $thirdValue = $thirdDigit[0];
        // $thirdIndex = $thirdDigit[1];

        global $maximums;
        $maximums[] = $values;
    }
}


main();

$total = 0;
foreach ($maximums as $max) {
    $total += $max;
}

say($maximums);

say($total);
