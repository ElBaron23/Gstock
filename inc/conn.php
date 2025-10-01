<?php
//$servername = "sql103.infinityfree.com";
//$username = "if0_40034164";
//$password = "wSVjhFx6o8ERXR";
//$dbname = "if0_40034164_gstock";
//$port = 3306;
$servername = "";
$username = "root";
$password = "";
$dbname = "gstock";
$port = 3306;

try {
    $conn = new PDO("mysql:host=$servername;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    // Set PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?> 