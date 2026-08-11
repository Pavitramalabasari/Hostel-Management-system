<?php
require 'includes/config.inc.php';

// Vacate all beds in room 1, floor 1 for both attached and non-attached
$floor = 1;
$room = 1;

// Delete all bookings for room 1 on floor 1 (both types)
mysqli_query($conn, "DELETE FROM Bed_Booking WHERE Floor=$floor AND Room=$room");

$deleted = mysqli_affected_rows($conn);

echo "Vacated room $room on floor $floor. Deleted $deleted booking(s).\n";
echo "<br><a href='services.php'>Go to Hostels</a>";



