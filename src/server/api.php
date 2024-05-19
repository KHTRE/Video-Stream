<?php
// В URL с которой идет обращение должен быть этот пароль
$pwdTrue = "PASSword";
$pwd     = $_SERVER["HTTP_X_PWD"];
if ($pwdTrue !== $pwd) exit;

// Get user's IP address
$userIP = $_SERVER['REMOTE_ADDR'];

// Create a folder path based on the user's IP address
$userFolderPath = "video/$userIP/";

// Create the folder if it doesn't exist
if (!file_exists($userFolderPath)) {
  mkdir($userFolderPath, 0777, true); // Ensure that the folder is writable
}

// Read the data from the request
$data = file_get_contents("php://input");

// Generate a unique filename based on timestamp
$flName = date("ymd-His") . ".webm";

// Save the data to the user's folder
file_put_contents($userFolderPath . $flName, $data);
?>