

<!DOCTYPE html>

<html lang="el">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">

<title>Η εγγραφή μου</title>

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

<h2>Εγγραφή στη βάση δεδομένων της βιβλιοθήκης μας</h2>

<div class="koutakia">


<body>

<form method="POST" action="registerm_handler.php">
<label>Username:</label>
<input type="text" name="username" required><br>
<label>e-mail:</label>
<input type="text" name="email" required><br>
<label>Κωδικός:</label>
<input type="password" name="password" required><br>
<label>Κωδικός εγγραφής:</label>
<input type="text" name="special_code" required><br>

<button type="submit">Σύνδεση</button>

</form>

<p style="font-size: 150%;border: 3px solid black;">Για επιστροφή στην δημόσια σελίδα της βιβλιοθήκη μας πατήστε <a
            href="index.php">εδώ</a></p>

</body>

</html>

