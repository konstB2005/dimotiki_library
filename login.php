
<!DOCTYPE html>

<html lang="el">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<title>Ηεφαρμογή μου</title>
</head>

<style>
        body {
            background-color: rgb(196, 199, 191);
        }
	h2 {
    text-align: center;	
	}
</style>
	
	
<header><h1>Καλωσήρθατε στη Δημοτική μας Βιβλιοθήκη</h1></header>;		
		
		
<body>

<h2>Εισαγωγή στη βάση δεδομένων της βιβλιοθήκης μας</h2>

<div class="koutakia">

<form method="POST" action="login_handler.php"  >

<label>e-mail:</label>
<input type="email" name="email" required><br>

<!--<label>Όνομα χρήστη:</label>-->
<!--<input type="text" name="username" required><br>-->

<label>Κωδικός:</label>
<input type="password" name="password" required><br>

<button type="submit">Σύνδεση</button>

</form>

</div>

<p style="font-size: 150%;border: 3px solid black;">Για επιστροφή στην δημόσια σελίδα της βιβλιοθήκη μας πατήστε <a
            href="index.php">εδώ</a></p>


</body>

</html>

