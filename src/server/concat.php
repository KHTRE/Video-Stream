<?php
// concat.php

// Directory where the video files are stored
$videoDir = __DIR__ . '/video';

// Output file name
$outputDir = __DIR__ . '/output';
$outputFile = $outputDir . '/merged-' . time() . '.webm';

// Read the file list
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

echo 'Concatenation finished! Output file: ' . $outputFile;
?>