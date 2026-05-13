<?php

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "iotech_contacts";
$port = 3307;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    http_response_code(500);
    die("Connection failed: " . mysqli_connect_error());
}


mysqli_query($conn, "
    CREATE TABLE IF NOT EXISTS contacts (
        id       INT AUTO_INCREMENT PRIMARY KEY,
        date     DATETIME,
        name     VARCHAR(100),
        phone    VARCHAR(30),
        email    VARCHAR(100),
        service  VARCHAR(50),
        location VARCHAR(100),
        message  TEXT,
        contact  VARCHAR(30)
    )
");


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST["name"]           ?? "";
    $phone    = $_POST["phone"]          ?? "";
    $email    = $_POST["email"]          ?? "";
    $service  = $_POST["service"]        ?? "";
    $location = $_POST["location"]       ?? "";
    $message  = $_POST["message"]        ?? "";
    $contact  = $_POST["contact-method"] ?? "";
    $date     = date("Y-m-d H:i:s");

    if (empty($name) || empty($phone)) {
        http_response_code(400);
        die("Error: Name and Phone are required.");
    }

    $stmt = mysqli_prepare($conn, "
        INSERT INTO contacts (date, name, phone, email, service, location, message, contact)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    mysqli_stmt_bind_param($stmt, "ssssssss", $date, $name, $phone, $email, $service, $location, $message, $contact);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    http_response_code(200);
    echo "success";
    exit();

} else {
    http_response_code(405);
    echo "Method not allowed";
    exit();
}

mysqli_close($conn);
?>
