<?php
try {
    $pdo = new PDO('mysql:host=db;dbname=troclivres', 'troclivres', 'troclivres');
    echo "Connexion à la base OK<br>";
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage() . "<br>";
}
echo "intl : " . (extension_loaded('intl') ? 'OK' : 'absent');
