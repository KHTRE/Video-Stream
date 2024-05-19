<?php
// concat.php

// Get user's IP address
$userIP = $_SERVER['REMOTE_ADDR'];

// Directory where the video files are stored for this user
$videoDir = __DIR__ . '/video/' . $userIP;

// Output directory
$outputDir = __DIR__ . '/output';

// Ensure the output directory exists
if (!file_exists($outputDir)) {
  mkdir($outputDir, 0777, true);
}

// Output file name
$outputFile = $outputDir . '/merged-' . time() . '.webm';

// Read the file list from the user's directory
$files = glob($videoDir . '/*.webm');

if (count($files) < 2) {
  echo 'Need at least two files to concatenate.';
  exit;
}

// Open output file for writing
$outputHandle = fopen($outputFile, 'wb');

if (!$outputHandle) {
  echo 'Failed to open output file.';
  exit;
}

// Iterate over each video file and append its contents to the output file
foreach ($files as $file) {
  $inputHandle = fopen($file, 'rb');
  if (!$inputHandle) {
    echo "Failed to open input file: $file";
    fclose($outputHandle);
    exit;
  }
  // Read from input file and write to output file
  while (!feof($inputHandle)) {
    fwrite($outputHandle, fread($inputHandle, 8192));
  }
  fclose($inputHandle);
}

fclose($outputHandle);

// After concatenation, delete the video parts
foreach ($files as $file) {
  if (!unlink($file)) {
    echo "Failed to delete file: $file";
  }
}
// Remove the user-specific directory
rmdir($videoDir);

echo 'Concatenation finished! Output file: ' . $outputFile;
?>