<?php
require 'config.inc.php';
$type = isset($_GET['type']) ? $_GET['type'] : 'attached';
$floor = isset($_GET['floor']) ? (int)$_GET['floor'] : 1;
$room = isset($_GET['room']) ? (int)$_GET['room'] : 1;
$bed = isset($_GET['bed']) ? (int)$_GET['bed'] : 1;

$t = mysqli_real_escape_string($conn, $type);
mysqli_query($conn, "DELETE FROM Bed_Booking WHERE Type='$t' AND Floor=$floor AND Room=$room AND Bed=$bed");

header('Location: ../room.php?type='.$type.'&floor='.$floor.'&room='.$room);



