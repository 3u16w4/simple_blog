<?php
include "includes/db.php";
include "includes/header.php";

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    echo "<div class='post'>";
    echo "<h2>" . htmlspecialchars($row['title']) . "</h2>";
    echo "<p>" . htmlspecialchars(substr($row['content'], 0, 150)) . "...</p>";
    echo "<small>By " . htmlspecialchars($row['author']) . " on " . $row['created_at'] . "</small>";
    echo "</div>";
}

include "includes/footer.php";
