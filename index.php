
<html lang="el">

<head>
<meta charset="UTF-8">
<meta name ="viewport" content="width=device-width, initial-scale=1.0">

<title>Δημοτική βιβλιοθήκη</title>

<link rel="stylesheet" href="style.css">

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

</head>

<style>
        body {
            background-color: rgb(196, 199, 191);
        }

        table {
            border: 1px solid black;
            text-align: center;
        }
         form {
            text-align: center;
         }
        td,
        th {
            border: 1px solid black
        }

        th {
            font-size: large;
            background-color: rgb(163, 190, 190);
            color: rgb(9, 2, 16);
        }

        td {
            background-color: rgb(210, 210, 224);
            color: rgb(51, 42, 100);
        }
		
		#map {
	height:500px;
	width:80%;
}

    </style>


<body>

<header><h1>Καλωσήρθατε στη Δημοτική μας Βιβλιοθήκη</h1></header>

<h2> Ποιοί Είμαστε</h2>
    <P style="background-color: rgb(171, 236, 236);font-size: 150%;"> Ο Δήμος μας έχει δημιουργήσει την πολύ φιλική δανειστική του βιβλιοθήκη 
	από το 2010 με σκοπό να εξυπηρετεί όλους τους δημότες μας που ενδιαφέρονται να περάσουν μερικές ώρες ευχάριστα διαβάζοντας κάποιο από τα πολλά βιβλία της ή ακόμη 
	και μελετώντας κάποιο συγκεκριμένο θέμα ανάλογα με τα ενδιαφέροντα τους.
   	</P>

<div class="lalala">
        <img src="pictures/cityhall.jpg" alt="cityhall_photo" width="600" height="440">
        <p>Download Free Images on Unsplash</p>
        <p>Δικαιώματα χρήσης : Δωρεάν για προσωπική χρήση </p>
    </div>


<h2>Κατηγορίες βιβλίων που θα βρείτε στην βιβλιοθήκη μας για ενοικίαση</h2>

<P style="background-color: rgb(171, 236, 236);font-size: 150%;"> Η βιβλιοθήκη μας περιλαμβάνει πάνω από 20.000 τίτλους βιβλίων μερικοί από τους οποίους είναι αρκετά 
    παλιές εκδόσεις και μπορούν να χρησιμοποιηθούν για συλλογή στοιχείων ιστορικής σημασίας. 
   	</P>
<p style= "font-size: 120%;"> Οι γενικές κατηγορίες βιβλίων που θα βρείτε στη βιβλιοθήκη μας είναι οι παρακάτω</p> 
	
    <ul style="font-size: 120%;">
        <li>Ιστορία
        <ul>
            <li>Ελληνική </li>
            <li>Παγκόσμια</li>
        </ul>
        </li>
        <li>Φιλοσοφία
        <ul>
            <li>Αρχαία Ελληνική</li>
            <li>Μοντέρνα</li>
        </ul>
        </li>
        <li>Λογοτεχνία
        <ul>
            <li>Μυθοπλασία</li>
            <li>Λογοτεχνικά δοκίμια</li>
			<li>Ποίηση</li>
        </ul>
        </li>
        <li>Κοινωνικές επιστήμες
        <ul>
            <li>Ψυχολογία</li>
            <li>Κοινωνιολογία</li>
       </ul>
        </li>
    </ul>
    <br>
<div class="lalala">
        <img src="pictures/books.jpg" alt="books_photo" width="600" height="440">
        <p>Download Free Images on Unsplash</p>
        <p>Δικαιώματα χρήσης : Δωρεάν για προσωπική χρήση </p>
    </div>
	
<h2>Πως μπορείτε να χρησιμοποιήσετε την βιβλιοθήκη μας</h2>
<P style="background-color: rgb(171, 236, 236);font-size: 150%;"> Για να δανειστείτε ένα ή περισσότερα βιβλία θα πρέπει να κάνετε εγγραφή και να 
    αποκτήσετε έτσι την ιδιότητα του μέλους της βιβλιοθήκης. Με αυτό τον τρόπο θα έχετε πρόσβαση στην βάση δεδομένων της βιβλιοθήκης μας ώστε να 
	μπορείτε από το κινητό σας, tablet ή υπολογιστή να δείτε τον κατάλογο με τα βιβλία μας, καθώς επίσης να κάνετε κράτηση για δανεισμό βιβλίου.
	</p>
<P style="background-color: rgb(171, 236, 236);font-size: 150%;">	
	Αν επίσης σας ενδιαφέρει, μπορείτε να συνεργαστείτε με την βιβλιοθήκη σαν βιβλιοθηκονόμος εφ' οσον διαθέτετε την απαιτούμενη ειδίκευση.
	Επικοινωνήστε μαζί μας για να σας δώσουμε τους σχετικούς κωδικούς ώστε να προχωρήσετε σε εγγραφή είτε σαν μέλος, είτε σαν βιβλιοθηκονόμος. 
   	</P>
	
<p style="font-size: 150%;border: 3px solid black;">Αν έχετε ήδη κάνει εγγραφή πατήστε για εισαγωγή στη βιβλιοθήκη μας <a
            href="login.php">εδώ</a></p>	
<p style="font-size: 150%;border: 3px solid black;">Για εγγραφή στη βιβλιοθήκη μας πατήστε <a
            href="register.php">εδώ</a></p>		
	
<h2>Που θα μας βρείτε για να παραλάβετε ή/και να παραδώσετε τα βιβλία μας</h2>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="map.js"></script>

<br>
<br>

<p style="font-size: 150%;"></p>
			
<p style="font-size: 150%;"></p>		

<?php

?>

</body>

</html>





