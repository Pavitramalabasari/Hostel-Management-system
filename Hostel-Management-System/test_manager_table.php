<?php
// Test script to check Manager_Details table creation
require 'includes/config.inc.php';

echo "<h2>Testing Manager_Details Table</h2>";

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
echo "<p style='color:green;'>✓ Database connection successful</p>";

// Check if table exists
$checkTable = mysqli_query($conn, "SHOW TABLES LIKE 'Manager_Details'");
if (!$checkTable) {
    echo "<p style='color:red;'>✗ Error checking table: " . mysqli_error($conn) . "</p>";
} else if (mysqli_num_rows($checkTable) == 0) {
    echo "<p style='color:orange;'>⚠ Manager_Details table does not exist. Attempting to create...</p>";
    
    $createTable = "CREATE TABLE IF NOT EXISTS Manager_Details (
      Manager_detail_id INT(10) NOT NULL AUTO_INCREMENT,
      `Name` VARCHAR(255) NOT NULL,
      Phone_number VARCHAR(255) NOT NULL,
      Email VARCHAR(255) NOT NULL,
      Username VARCHAR(255) NOT NULL,
      Password VARCHAR(255) NOT NULL,
      Signup_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (Manager_detail_id),
      UNIQUE KEY Username (Username),
      UNIQUE KEY Email (Email)
    ) ENGINE=InnoDB DEFAULT CHARSET=latin1";
    
    if (mysqli_query($conn, $createTable)) {
        echo "<p style='color:green;'>✓ Manager_Details table created successfully</p>";
    } else {
        echo "<p style='color:red;'>✗ Error creating table: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color:green;'>✓ Manager_Details table exists</p>";
    
    // Show table structure
    $desc = mysqli_query($conn, "DESCRIBE Manager_Details");
    if ($desc) {
        echo "<h3>Table Structure:</h3><table border='1' cellpadding='5'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th></tr>";
        while ($row = mysqli_fetch_assoc($desc)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Field']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Type']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Null']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Key']) . "</td>";
            echo "<td>" . htmlspecialchars($row['Default'] ?? 'NULL') . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
}

// Check Hostel_Manager table
echo "<h3>Checking Hostel_Manager table:</h3>";
$checkHM = mysqli_query($conn, "SHOW TABLES LIKE 'Hostel_Manager'");
if ($checkHM && mysqli_num_rows($checkHM) > 0) {
    echo "<p style='color:green;'>✓ Hostel_Manager table exists</p>";
    
    // Check for Email column
    $checkEmail = mysqli_query($conn, "SHOW COLUMNS FROM Hostel_Manager LIKE 'Email'");
    if (mysqli_num_rows($checkEmail) == 0) {
        echo "<p style='color:orange;'>⚠ Email column missing. Adding...</p>";
        if (mysqli_query($conn, "ALTER TABLE Hostel_Manager ADD COLUMN Email VARCHAR(255) DEFAULT NULL")) {
            echo "<p style='color:green;'>✓ Email column added</p>";
        } else {
            echo "<p style='color:red;'>✗ Error adding Email column: " . mysqli_error($conn) . "</p>";
        }
    } else {
        echo "<p style='color:green;'>✓ Email column exists</p>";
    }
} else {
    echo "<p style='color:red;'>✗ Hostel_Manager table does not exist</p>";
}

mysqli_close($conn);
?>

