<?php 
$DB_USERNAME = "";

  if (!defined('DB_SERVER'))     define('DB_SERVER',     '127.0.0.1');
if (!defined('DB_USERNAME'))   define('DB_USERNAME',   'root');
if (!defined('DB_PASSWORD'))   define('DB_PASSWORD',   '');
if (!defined('DB_DATABASE'))   define('DB_DATABASE',   'asistencia');
if (!defined('DB_CHARSET'))    define('DB_CHARSET',    'utf8mb4');
  $db = mysqli_connect(DB_SERVER,DB_USERNAME,DB_PASSWORD,DB_DATABASE);


$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "asistencia";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} 

$hostname = "127.0.0.1";
$username = "root";
$password = "";
$databaseName = "asistencia";

$connect = mysqli_connect($hostname, $username, $password, $databaseName);
?>

