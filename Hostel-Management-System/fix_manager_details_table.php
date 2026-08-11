<?php
require 'includes/config.inc.php';

echo "<h2>Fixing Manager_Details Table</h2>";

// Drop and recreate the table with correct structure
$drop = mysqli_query($conn, "DROP TABLE IF EXISTS Manager_Details");
if ($drop) {
    echo "<p style='color:green;'>✓ Dropped old table (if existed)</p>";
}

$createTable = "CREATE TABLE Manager_Details (
  Manager_detail_id INT(10) NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(255) NOT NULL,
  `Phone_number` VARCHAR(255) NOT NULL,
  Email VARCHAR(255) NOT NULL,
  Username VARCHAR(255) NOT NULL,
  Password VARCHAR(255) NOT NULL,
  Signup_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (Manager_detail_id),
  UNIQUE KEY Username (Username),
  UNIQUE KEY Email (Email)
) ENGINE=InnoDB DEFAULT CHARSET=latin1";

if (mysqli_query($conn, $createTable)) {
    echo "<p style='color:green;'>✓ Manager_Details table created successfully with correct structure</p>";
    
    // Show the structure
    $desc = mysqli_query($conn, "DESCRIBE Manager_Details");
    if ($desc) {
        echo "<h3>Table Structure:</h3><table border='1' cellpadding='5' style='border-collapse:collapse;'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        while ($row = mysqli_fetch_assoc($desc)) {
            echo "<tr>";
            echo "<td><strong>" . htmlspecialchars($row['Field']) . "</strong></td>";
            echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "<p style='color:green; font-weight:bold;'>✓ Table is ready! You can now try signing up again.</p>";
    }
} else {
    echo "<p style='color:red;'>✗ Error creating table: " . mysqli_error($conn) . "</p>";
}

mysqli_close($conn);
?>

