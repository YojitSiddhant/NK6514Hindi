<?php
// DB connection
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "nk6514_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Read form fields
$name             = $_POST["name"]             ?? "";
$packetsPurchased = $_POST["packetsPurchased"] ?? "";
$village          = $_POST["village"]          ?? "";
$taluka           = $_POST["taluka"]           ?? "";
$district         = $_POST["district"]         ?? "";

// Ensure integer for packets
$packetsPurchased = (int)$packetsPurchased;

// Handle photo upload
$photoFileName = "";

if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] === UPLOAD_ERR_OK) {
    $originalName = $_FILES["photo"]["name"];
    $tmpPath      = $_FILES["photo"]["tmp_name"];

    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if (!in_array($ext, ["jpg", "jpeg", "png", "gif", "webp"])) {
        $ext = "jpg";
    }

    // Generate unique filename
    $photoFileName = time() . "_" . bin2hex(random_bytes(4)) . "." . $ext;

    $uploadDir  = __DIR__ . "/uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $targetPath = $uploadDir . $photoFileName;
    move_uploaded_file($tmpPath, $targetPath);
}

// Insert into DB
$sql  = "INSERT INTO nk6514 (name, packets_purchased, village, taluka, district, photo)
         VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sissss", $name, $packetsPurchased, $village, $taluka, $district, $photoFileName);
$stmt->execute();

$newId = $stmt->insert_id;

$stmt->close();
$conn->close();

// Redirect to certificate page
header("Location: display.php?id=" . $newId);
exit;

?>
