<?php
if (isset($_GET['message'])) {
    echo "<div class='bg-green-500 text-white p-2 rounded mb-4'>" . htmlspecialchars($_GET['message']) . "</div>";
}
?>