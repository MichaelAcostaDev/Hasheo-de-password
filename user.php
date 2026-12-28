<?php

// Import database connection
require 'includes/config/database.php';
$db = conectarDB();

// Create email and password
$email = "correo@correo.com";
$password = "12345678";

// Hash the password with SHA-256
$passwordHash = hash('sha256', $password);

// Insert the user
$query = "INSERT INTO usuarios (email, password) VALUES ('${email}', '${passwordHash}');";

mysqli_query($db, $query);
