<?php

require_once 'adventTools.php';

$debug = true;
$dialValue = 50;
$counter = 0;

function rotateLeft($start, $steps) {

  $position = $start;
  global $counter;
  $locStart = $counter;

  if ($position === 0) {
    $position = 100;
  }

  for ($i = 1; $i <= $steps; $i++) {
    $position = $position - 1;
    if ($position === 0) {
      $position = 100;
      $counter++;
    }
  }

  if ($position === 100) {
    $position = 0;
  }

  $locEnd = $counter;
  //say('Going left from ' . $start . ' ' . $steps . ' steps, ends at ' . $position . '. Passing 0 ' . $locEnd - $locStart . ' times.');

  return $position;
}

function rotateRight($start, $steps) {

  $position = $start;
  global $counter;

  if ($position === 100) {
    $position = 0;
  }

  for ($i = 1; $i <= $steps; $i++) {
    $position = $position + 1;
    if ($position === 100) {
      $position = 0;
      $counter++;
    }
  }

  if ($position === 100) {
    $position = 0;
  }

  return $position;
}

function processTurn($instruction) {

  $direction = substr($instruction, 0, 1);
  $amount = substr($instruction, 1);

  global $dialValue;
  global $counter;

  $startingPosition = $dialValue;

  if ($direction === 'L') {
    $dialValue = rotateLeft($dialValue, $amount);
  } else if ($direction === 'R') {
    $dialValue = rotateRight($dialValue, $amount);
  }


  $finishedPosition = $dialValue;
  say($dialValue);
}

function main() {

  $data = loadPuzzzDataAsArray('1');

  $testData = $data[0];

  foreach ($testData as $turn) {
    processTurn($turn);
  }
}


main();
echo $counter;
