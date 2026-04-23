<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'rekt_dashboard');

if (!$conn) {
    die("Připojení selhalo: " . mysqli_connect_error());
}

$USERNAME = $_POST['username'];
$PASSWORD = $_POST['password'];

// Připravíme dotaz (ochrana proti SQL Injection)
$stmt = $conn->prepare("SELECT ID, PASSWORD FROM uzivatele WHERE NICKNAME = ?");
$stmt->bind_param("s", $USERNAME);
$stmt->execute();
$result = $stmt->get_result();

// Zkusíme vytáhnout řádek s uživatelem
if ($user = $result->fetch_assoc()) {
    // TADY probíhá to "ověření" místo unhashování
    if (password_verify($PASSWORD, $user['PASSWORD'])) {
        // Heslo sedí!
        $_SESSION['user_id'] = $user['ID'];
        $_SESSION['username'] = $USERNAME; // Hodí se pro výpis "Vítej, uživateli"
        
        header("Location: index.php");
        exit();
    } else {
        echo "Incorrect password!";
        echo '<br><a href="index.php">Zpět na hlavní stránku</a>';
    }
} else {
    echo "User not found!";
    echo '<br><a href="index.php">Zpět na hlavní stránku</a>';
}

$stmt->close();
$conn->close();
?>