<?php

use function PHPSTORM_META\type;

function loadPuzzzDataAsArray($day) {

  $puzzleMainFile = fopen($day . "data.txt", "r") or die("Unable to open file!");
  $puzzleMainData = fread($puzzleMainFile, filesize($day . "data.txt"));
  $puzzleArray = explode(PHP_EOL, $puzzleMainData);

  $puzzleTestFile = fopen($day . "testdata.txt", "r") or die("Unable to open file!");
  $puzzleTestData = fread($puzzleTestFile, filesize($day . "testdata.txt"));
  $puzzleTestArray = explode(PHP_EOL, $puzzleTestData);

  return [$puzzleArray, $puzzleTestArray];
}

function loadPuzzzDataAsText($day) {

  $puzzleMainFile = fopen($day . "data.txt", "r") or die("Unable to open file!");
  $puzzleMainData = fread($puzzleMainFile, filesize($day . "data.txt"));

  $puzzleTestFile = fopen($day . "testdata.txt", "r") or die("Unable to open file!");
  $puzzleTestData = fread($puzzleTestFile, filesize($day . "testdata.txt"));

  return [$puzzleMainData, $puzzleTestData];
}

function say($text) {
  global $debug;
  if ($debug) {

    $type = gettype($text);
    if ($type === 'integer' or $type === 'string') {
      echo $text . PHP_EOL;
    } else if ($type === 'array') {
      print_r($text);
    }
  }
}
