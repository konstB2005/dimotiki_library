<?php

session_start();
if (!isset($_SESSION['username'])) {
header("Location: login.php");
exit();
}
echo "Η σελίδα είναι ακόμη σε επεξεργασία<br>";
echo "<br>";
echo '<p style= "font-size: 18px;"> <a href = "logout.php">Αποσύνδεση</a></p>';



?>

	