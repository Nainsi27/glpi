<?PHP
date_default_timezone_set('Asia/Kolkata');
$mysql_db_hostname = "localhost";
$mysql_db_user = "root";
$mysql_db_password = "";
$db = "glpi_helpdesk_db";
$con = new mysqli($mysql_db_hostname, $mysql_db_user, $mysql_db_password, $db) or die(mysqli_connect_errno($con));
mysqli_set_charset($con, "utf8mb4");

//ini_set('display_errors', '1');
//error_reporting(E_ALL);
// $cemail = 'recruitment.online@jaipuriaschools.ac.in';
// $cpass = 'eclmxsewdyiwlthe';
// $emailid = 'recruitment.online@jaipuriaschools.ac.in';
// $emailpass = 'eclmxsewdyiwlthe';
// victorious
// breza
// Check connection
if ($con->connect_error) {
  die("Connection failed: " . $con->connect_error);
}
//echo "Connected successfully";

// Lucent@543215
// nainsi.pandey@jaipuria.ac.in
