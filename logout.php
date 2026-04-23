<?php
session_start();
session_unset(); // Vymažeme všechny session proměnné
session_destroy(); // Zničíme session
header("Location: index.php"); // Přesměrujeme zpět na hlavní stránku
exit();
?>