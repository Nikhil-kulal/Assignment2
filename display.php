<?php
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $dob = $_POST["dob"];
    $gender = $_POST["gender"];
    $department = $_POST["department"];
    $address = $_POST["address"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Submitted</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="display">
        <h1>Submitted Details</h1>
        <p><b>Name:</b> <?php echo htmlspecialchars($name); ?></p>
        <p><b>Email:</b> <?php echo htmlspecialchars($email); ?></p>
        <p><b>Phone:</b> <?php echo htmlspecialchars($phone); ?></p>
        <p><b>Date of Birth:</b> <?php echo htmlspecialchars($dob); ?></p>
        <p><b>Gender:</b> <?php echo htmlspecialchars($gender); ?></p>
        <p><b>Department:</b> <?php echo htmlspecialchars($department); ?></p>
        <p><b>Address:</b> <?php echo nl2br(htmlspecialchars($address)); ?></p>
        
        <button class="btn" onclick="window.history.back()">Go Back</button>
    </div>
</body>
</html>
