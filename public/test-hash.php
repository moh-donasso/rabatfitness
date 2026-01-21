<?php
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "<h1>Générer un hash de mot de passe</h1>";
echo "<p><strong>Mot de passe :</strong> $password</p>";
echo "<p><strong>Hash :</strong></p>";
echo "<textarea style='width:100%; height:80px;'>$hash</textarea>";
echo "<hr>";
echo "<h2>Test de vérification</h2>";
if (password_verify($password, $hash)) {
    echo "<p style='color:green;'>✅ La vérification fonctionne !</p>";
} else {
    echo "<p style='color:red;'>❌ La vérification échoue !</p>";
}

echo "<hr>";
echo "<h2>Requête SQL à exécuter :</h2>";
echo "<textarea style='width:100%; height:150px;'>";
echo "USE salledesport;\n\n";
echo "DELETE FROM admins WHERE username = 'admin';\n\n";
echo "INSERT INTO admins (username, email, password, nom, prenom) VALUES (\n";
echo "    'admin',\n";
echo "    'admin@salledesport.ma',\n";
echo "    '$hash',\n";
echo "    'Admin',\n";
echo "    'Système'\n";
echo ");";
echo "</textarea>";
?>