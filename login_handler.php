<?php

//login_handler.php

session_start();
//include 'includes/config.php';
require_once 'includes/config.php';
//include 'config.php';
//$username = $_POST['username'];
$email = $_POST['email'];
$password = md5($_POST['password']);
$sql = "SELECT * FROM users WHERE email = ? AND password = ?" ;
$stmt= $conn->prepare ($sql);
$stmt->bind_param("ss", $email,$password);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows === 1) {
	
	$row=$result->fetch_assoc();
	$username=$row['username'];
	$_SESSION['username'] = $username;
	$_SESSION['user_id'] = $row['user_id'];
	$_SESSION['role_id'] = $row['role_id'];
	
   header("Location: dashboard.php");
}else {

echo '<p style= "font-size: 24px;">ΔΗΜΟΤΙΚΗ ΒΙΒΛΙΟΘΗΚΗ</p>';

echo '<p style= "font-size: 18px;">Λανθασμένο όνομα χρήστη ή κωδικός.</p>';
echo "<br>";
echo "<a href= 'login.php' >Δοκιμάστε ξανά</a>";
}
	
?>