<?php

//register_handler.php

session_start();

require_once 'includes/config.php';

$username = $_POST['username'];
$email= $_POST['email'];
$password = md5($_POST['password']);
$special_code= $_POST['special_code'];

//echo "ftanei edw?";

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Invalid email!";
    echo "<a href= 'register.php' >Δοκιμάστε ξανά</a>";	

 exit(); 
}

if ($special_code === "MEMB2026") {

$role_id=1;

}else if ($special_code === "LIBR2026"){

$role_id=2;

}else {
	
$role_id=200;

}

if($role_id==1||$role_id==2) {
	
$stmt = $conn->prepare("INSERT INTO users (username, email, password, role_id) VALUES (?,?,?,?)");
$stmt->bind_param("sssi", $username, $email, $password, $role_id);

if($stmt->execute()) {
	
echo " H Εγγραφή μέλους πραγματοποιήθηκε με επιτυχία";
}else{
	echo "Σφάλμα κατά την εγγραφή¨". $stmt->error;
}

$stmt->close();

}else {
echo '<p style= "font-size: 24px;">ΔΗΜΟΤΙΚΗ ΒΙΒΛΙΟΘΗΚΗ</p>';
echo '<p style= "font-size: 18px;">Λανθασμένος κωδικός εγγραφής</p>';
echo "<br>";
echo "<a href= 'register.php' >Δοκιμάστε ξανά</a>";

}
	
?>