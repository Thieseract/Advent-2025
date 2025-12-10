<?php

require_once 'adventTools.php';

$debug = true;
$invalidIDs = [];

function evaluateParts(array $parts) {

  if (count(array_unique($parts)) === 1) {
    say('This one');
    return true;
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

function processNumber($number) {

  $length = strlen($number);
  $parts = [];
  global $invalidIDs;

  for ($i = 1; $i <= $length / 2; $i++) {
    say('splitting by ' . $i);
    $parts = splitBySize($number, $i);
    if (evaluateParts($parts)) {
      $invalidIDs[] = $number;
      break;
    }
  }

  //only process numbers that can be split evenly
  // if ($length % 2 == 0) {
  //   $aPart = substr($number, 0, $length / 2);
  //   $bpart = subStr($number, $length / 2);

  //   say($aPart . '==' . $bpart);
  //   if ($aPart === $bpart) {
  //     global $invalidIDs;
  //     $invalidIDs[] = $number;
  //   }
  // }
}

function cycleSeries($series) {

  $seriesPoints = explode('-', $series);

  $start = $seriesPoints[0];
  $end   = $seriesPoints[1];

  foreach (range($start, $end) as $checkValue) {
    say($checkValue);
    processNumber($checkValue);
  }
}

function main() {

  $data = loadPuzzzDataAsText('2');

  $mainData = $data[0];
  $testData = $data[1];

  $workingData = explode(',', $mainData);

  foreach ($workingData as $series) {
    say('Checking Series :' . $series);
    cycleSeries($series);
  }

  global $invalidIDs;
  $sum = 0;
  foreach ($invalidIDs as $id) {
    $sum = $sum + $id;
  }

  say($sum);
}


main();
