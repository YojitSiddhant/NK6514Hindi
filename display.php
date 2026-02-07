<?php
// ---------- DB CONNECTION ----------
$host     = "localhost";
$username = "root";
$password = "";              // empty for XAMPP by default
$dbname   = "nk6514_db";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// ---------- GET RECORD ----------
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$sql = "SELECT * FROM nk6514 WHERE id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Record not found.");
}

$row = $result->fetch_assoc();
$conn->close();
?>
<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <title>किसान प्रमाणपत्र - NK 6110</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #e5e5e5;
            font-family: "Noto Sans Devanagari", "Noto Sans", Arial, sans-serif;
        }

        .page-wrapper {
            width: 900px;
            margin: 20px auto;
            text-align: center;
        }

        .banner {
            position: relative;
            width: 800px;
            height: 800px;
            margin: 0 auto;
        }

        .banner img.bg-template {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
        }

        /* BLUE TEXT – your positions kept EXACTLY as you set them */
        .field {
            position: absolute;
            z-index: 2;
            color: #ffffff;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            line-height: 22px;   /* keeps each value nicely inside its cell */
        }

        .field.name     { top: 215px; left: 270px; }
        .field.packets  { top: 270px; left: 270px; }
        .field.village  { top: 325px; left: 270px; }
        .field.taluka   { top: 370px; left: 270px; }
        .field.district { top: 415px; left: 270px; }
        /* PHOTO BOX – keep YOUR pixel values */
.photo-box {
    position: absolute;
    z-index: 2;

    top: 215px;    /* your value */
    left: 520px;   /* your value */
    width: 208px;  /* your value */
    height: 273px; /* your value */

    /* new: center the image inside this box */
    display: flex;
    align-items: center;
    justify-content: center;

    overflow: hidden;  /* safety, image never escapes the box */
}

.photo-box img {
    /* make the entire photo fit INSIDE the box */
    max-width: 100%;
    max-height: 100%;
    width: auto;
    height: auto;

    object-fit: contain;  /* keep full image, no cropping */
    display: block;
}

        .download-btn {
            margin-top: 20px;
        }

        .download-btn button {
            padding: 8px 20px;
            border-radius: 4px;
            border: none;
            background: #21a34a;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
        }

        .download-btn button:hover {
            background: #19823a;
        }

        /* Debug helper for alignment – turn on only while adjusting
        .photo-box { border: 1px solid red; }
        .field { border: 1px solid rgba(255,0,0,0.3); }
        */
    </style>
</head>
<body>
<div class="page-wrapper">

    <div class="banner">
        <!-- Template background -->
        <img src="images/nk6110-hindi.jpg"
             alt="NK 6110 Hindi Template"
             class="bg-template">

        <!-- Data in right column -->
        <div class="field name">
            <?= htmlspecialchars(strtoupper($row['name'])) ?>
        </div>

        <div class="field packets">
            <?= htmlspecialchars($row['packets_purchased']) ?>
        </div>

        <div class="field village">
            <?= htmlspecialchars(strtoupper($row['village'])) ?>
        </div>

        <div class="field taluka">
            <?= htmlspecialchars(strtoupper($row['taluka'])) ?>
        </div>

        <div class="field district">
            <?= htmlspecialchars(strtoupper($row['district'])) ?>
        </div>

        <!-- PHOTO BOX -->
        <div class="photo-box">
            <?php if (!empty($row['photo'])): ?>
                <img src="uploads/<?= htmlspecialchars($row['photo']) ?>" alt="Farmer Photo">
            <?php endif; ?>
        </div>
    </div>

    <div class="download-btn">
        <button onclick="window.print()">Download / Print</button>
    </div>

</div>
</body>
</html>