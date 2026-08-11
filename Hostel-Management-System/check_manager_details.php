<?php
require 'includes/config.inc.php';

echo "<h2>Checking Manager_Details Table Structure</h2>";

// Check if table exists
$checkTable = mysqli_query($conn, "SHOW TABLES LIKE 'Manager_Details'");
if ($checkTable && mysqli_num_rows($checkTable) > 0) {
    echo "<p style='color:green;'>✓ Manager_Details table exists</p>";
    
    // Show actual table structure
    $desc = mysqli_query($conn, "DESCRIBE Manager_Details");
    if ($desc) {
        echo "<h3>Actual Table Structure:</h3><table border='1' cellpadding='5' style='border-collapse:collapse;'>";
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
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color:red;'>✗ Manager_Details table does not exist</p>";
}

mysqli_close($conn);
?>

