
<!DOCTYPE html>

<html lang="el">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<title>Dashboard</title>
</head>

<style>
        body {
            background-color: rgb(196, 199, 191);
        }
	h2 {
    text-align: center;	
	}
</style>
	
	
<header><h1>Καλωσήρθατε στη βάση δεδομένων της Δημοτικής μας Βιβλιοθήκης</h1></header>		


<?php

session_start();
if (!isset($_SESSION['username'])) {
header("Location: login.php");
exit();
}

if ($_SESSION['role_id']===1) {

echo '<p style="font-size: 24px;">Καλώς ήρθατε ' . $_SESSION['username'] . '!  Μέλος </p>';

} else if ($_SESSION['role_id']===2) {
	
	
echo '<p style="font-size: 24px;">Καλώς ήρθατε ' . $_SESSION['username'] . '! Βιβλιοθηκονόμος </p>';
//echo "καλώς ήρθατε " . $_SESSION['username'] . "!  Βιβλιοθηκονόμος ";

//echo "Καλώς ήρθατε, " . $_SESSION['role_id'] . "!";

} else {

echo "Πρόβλημα με την ταυτότητα του χρήστη <a href = 'login.php'>Επανασύνδεση</a>";

	}

?>
<h2>Μενού της βάσης για τα μέλη της βιβλιοθήκησς μας</h2><br>

<p style="background-color: rgb(210,220,280); font-size: 150%; ">Για να δειτε τον κατάλογο με τα βιβλία μας πατήστε <a
            href="catalog.php">εδώ</a></p>	
<p style="background-color: rgb(210,220,280); font-size: 150%; ">Για να δείτε τις κρατήσεις σας πατήστε <a
            href="krathseis.php">εδώ</a></p>	
<p style="background-color: rgb(210,220,280); font-size: 150%; ">Για να δείτε τα βιβλία που έχετε δανειστεί πατήστε <a
            href="my_loans.php">εδώ</a></p>
			
<br>
<br>

<h2>Μενού της βάσης για τους βιβλιοθηκονόμους</h2><br>

<p style="background-color: rgb(210,220,280); font-size: 150%; ">Για διαχείριση των βιβλίων πατήστε <a
            href="books.php">εδώ</a></p>	
<p style="background-color: rgb(210,220,280); font-size: 150%; ">Για να δείτε το σύνολο των ενεργών κρατήσεων πατήστε <a
            href="reserve.php">εδώ</a></p>	
<p style="background-color: rgb(210,220,280); font-size: 150%; ">Για να δείτε τους δανεισμούς σε εξέλιξη πατήστε <a
            href="loans.php">εδώ</a></p>			
	
<br>
	
<?php


echo '<p style= "font-size: 18px;"> <a href = "logout.php">Αποσύνδεση</a></p>';

?>
