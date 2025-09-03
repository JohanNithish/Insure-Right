<?
extract($_REQUEST);
session_start();
include 'dilg/cnt/join.php';
date_default_timezone_set('Asia/Kolkata');
$currentDate = date('Y-m-d');
$model = $_POST['model'];
$sql_model=mysqli_query($conn,"select type from model where status='1' and model='$model' ORDER BY model asc"); 
$row_model=mysqli_fetch_array($sql_model);
echo $row_model['type'];
?>