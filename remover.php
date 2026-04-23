<?php
$CONN = mysqli_connect('localhost', 'root', '', 'rekt_dashboard');

if (!$CONN) {
    die("Připojení selhalo: " . mysqli_connect_error());
}

$USER_ID = $_POST['id'];
$USERNAME = $_POST['username'];

$STMT = $CONN->prepare("DELETE FROM uzivatele WHERE ID = ?");
$STMT->bind_param("i", $USER_ID);
$STMT->execute();


$STMT->close();
$CONN->close();
header("Location: dashboard.php");
?>