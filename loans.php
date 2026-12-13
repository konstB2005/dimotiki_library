<?php

session_start();
if (!isset($_SESSION['username'])) {
header("Location: login.php");
exit();
}
echo "Η σελίδα είναι ακόμη σε επεξεργασία<br>";
echo "<br>";


if ($_SESSION['role_id']===1) {
	
	echo '<p style= "font-size: 24px;">Απαγορεύεται η πρόσβαση σε μέλος</p>';
//	echo '<p style= "font-size: 18px;"> <a href = "logout.php">Αποσύνδεση</a></p>';
}

echo '<p style= "font-size: 18px;"> <a href = "logout.php">Αποσύνδεση</a></p>';

?>

	