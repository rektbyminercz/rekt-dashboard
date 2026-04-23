<?php
$conn = mysqli_connect('localhost', 'root', '', 'rekt_dashboard');

if (!$conn) {
    die("Připojení selhalo: " . mysqli_connect_error());
}

$USERNAME = $_POST['username'];
$PASSWORD = $_POST['password'];
$CONFIRM_PASSWORD = $_POST['confirm_password'];

if (empty($USERNAME) || empty($PASSWORD) || empty($CONFIRM_PASSWORD)) {
    echo "All fields are required!";
    header("Location: dashboard.php");
    exit();
} else {
    if ($PASSWORD != $CONFIRM_PASSWORD) {
    echo "Passwords do not match!";
    exit();
} else {
    $HASHED_PASSWORD = password_hash($PASSWORD, PASSWORD_DEFAULT);

    // 1. V prepare použijeme OTАZNÍKY
    $stmt = $conn->prepare("INSERT INTO uzivatele (NICKNAME, PASSWORD) VALUES (?, ?)");
    
    // 2. Tady ty otazníky propojíme s reálnými daty
    $stmt->bind_param("ss", $USERNAME, $HASHED_PASSWORD);

    if ($stmt->execute()) {
        // Registrace proběhla, přesměrujeme
        $stmt->close();
        $conn->close();
        header("Location: dashboard.php?success=1");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
} else if ($NICKNAME == .$uzivatele['NICKNAME']) {
        echo "Username already exists!";
        exit();
    }



$conn->close();
?>