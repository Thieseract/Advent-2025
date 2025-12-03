<?php


require_once 'adventTools.php';
$debug = true;
$dialValue = 50;
$counter = 0;

function correctValue($value) {
  if ($value < 0) {
    $value = 100 - abs($value);
  }

  if ($value > 99) {
    while ($value > 99) {
      $value = $value - 100;
    }
  }

  return $value;
}

function processTurn($instruction) {

  $direction = substr($instruction, 0, 1);
  $amount = substr($instruction, 1);

  if (strlen($amount) > 2) {
    $amount = substr($amount, -2);
  }

  say($direction . '  ' . $amount);

  global $dialValue;
  global $counter;
  if ($direction === 'L') {
    $dialValue = $dialValue - $amount;
  } else if ($direction === 'R') {
    $dialValue = $dialValue + $amount;
  }
  $dialValue = correctValue($dialValue);
  say($dialValue);
  if ($dialValue == 0) {
    $counter++;
  }
}

function main() {

  $data = loadPuzzzDataAsArray('1');

  $testData = $data[0];

  //say($testData);

  foreach ($testData as $turn) {
    processTurn($turn);
  }
}


main();
echo $counter;
