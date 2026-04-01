<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = htmlspecialchars(trim($_POST['firstName']));
    $lastName = htmlspecialchars(trim($_POST['lastName']));
    $phoneNumber = htmlspecialchars(trim($_POST['phoneNumber']));
    $address = htmlspecialchars(trim($_POST['address']));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Personal Data Form</title>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="container">
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($firstName)): ?>
            <div class="card">
                <h2 class="heading">Your Data</h2>
                <div class="data-item"><span class="label">Name:</span> <?= $firstName . " " . $lastName ?></div>
                <div class="data-item"><span class="label">Phone Number:</span> <?= $phoneNumber ?></div>
                <div class="data-item"><span class="label">Address:</span> <?= $address ?></div>
                <form method="get">
                    <button class="btn" type="submit">Back</button>
                </form>
            </div>
        <?php else: ?>
            <form method="post" class="card">
                <h2 class="heading">Personal Data Form</h2>
                <input type="text" name="firstName" placeholder="First Name" required autocomplete="given-name" />
                <input type="text" name="lastName" placeholder="Last Name" required autocomplete="family-name" />
                <input type="tel" name="phoneNumber" placeholder="Phone Number" pattern="[0-9+\-\s]*" required autocomplete="tel" />
                <input type="text" name="address" placeholder="Address" required autocomplete="street-address" />
                <button class="btn" type="submit">Submit</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>