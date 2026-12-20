<?php
session_start();

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role_id'] == 2) {
        header("Location: AdminMainPage.php");
    }
    else { 
        header ("Location: MainPage.php");
    }
    exit();
}
?>


<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Δημοτική Βιβλιοθήκη - Αρχική Σελίδα</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    

    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        header { background-color: #2c3e50; color: white; padding: 15px; text-align: center; }
        nav { margin: 15px 0; text-align: center; }
        nav a { margin: 0 10px; padding: 10px 15px; background-color: #3498db; color: white; text-decoration: none; border-radius: 4px; }
        nav a:hover { background-color: #2980b9; }
        #map { height: 350px; width: 100%; margin-top: 20px; border-radius: 8px; }
    </style>




</head>
<body>
    
    <header>
        <h1> Καλωσήρθατε στη Δημοτική Βιβλιοθήκη</h1>
    </header>

    <nav>
        <a href="LoginView.php">Login</a>
        <a href="SignupView.php">Sign Up</a>
    </nav>
    
    <main>
        <section>
            <h2> Σχετικά με τη Βιβλιοθήκη μας</h2>
            <p> Η Δημοτική Βιβλιοθήκη προσφέρει πρόσβαση σε μια ευρεία
                    συλλογή βιβλίων, περιοδικών και ψηφιακών πόρων για όλα
                    τα μέλη της κοινότητας.</p>
        </section>
            <h2> Τοποθεσία Βιβλιοθήκης </h2>
            <div id = "map" style="height: 550px; width 100%; border: 2px solid #ccc; border-radius: 8px"> </div>
            <p><strong>Ωράριο λειτουργίας:</strong> Δευτέρα - Παρασκευή:
            09:00 - 20:00 | Σάββατο 10:00 - 14:00 </p>
        </section>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Making the map
        var map = L.map ('map').setView ([35.3387, 25.1336], 16);

        //Loading OpenStreetMap tiles
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution:  '&copy; OpenStreetMap contributors'
        }).addTo(map);
        
        L.marker([35.3387, 25.1336]).addTo(map)
            .bindPopup ('<b>Δημοτική Βιβλιοθήκη</b><br>Κεντρικό Κτίριο.')
            .openPopup();
    </script>            


</body>
</html>