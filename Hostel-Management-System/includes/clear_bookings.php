<?php
require 'config.inc.php';
mysqli_query($conn, "DELETE FROM Bed_Booking");
header('Location: ../allocated_rooms.php');



