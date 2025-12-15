<?php
// Initialize variables
$nameErr = $emailErr = $passwordErr = $confirmPasswordErr = "";
$name = $email = "";

// JSON file path
$jsonFile = 'user.json';

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $valid = true;

    // Validate Name
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
        $valid = false;
    } else {
        $name = htmlspecialchars(trim($_POST["name"]));
    }

    // Validate Email
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $valid = false;
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
            $valid = false;
        }
    }

    // Validate Password
    if (empty($_POST["password"])) {
        $passwordErr = "Password is required";
        $valid = false;
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 6) {
            $passwordErr = "Password must be at least 6 characters";
            $valid = false;
        } elseif (!preg_match("/[!@#$%^&*(),.?\":{}|<>]/", $password)) {
            $passwordErr = "Password must contain at least one special character";
            $valid = false;
        }
    }

    // Confirm password
    if (empty($_POST["confirm_password"])) {
        $confirmPasswordErr = "Please confirm your password";
        $valid = false;
    } else {
        $confirm_password = $_POST["confirm_password"];
        if ($confirm_password !== $password) {
            $confirmPasswordErr = "Passwords do not match";
            $valid = false;
        }
    }

    // If errors exist, show them
    if (!$valid) {
        echo "<h3>Validation Errors:</h3><ul>";
        if ($nameErr) echo "<li>$nameErr</li>";
        if ($emailErr) echo "<li>$emailErr</li>";
        if ($passwordErr) echo "<li>$passwordErr</li>";
        if ($confirmPasswordErr) echo "<li>$confirmPasswordErr</li>";
        echo "</ul>";
        exit;
    }

    // Save data to JSON
    if (file_exists($jsonFile)) {
        $existingData = json_decode(file_get_contents($jsonFile), true);
        if (!is_array($existingData)) {
            $existingData = [];
        }
    } else {
        $existingData = [];
    }

    // Add user
    $existingData[] = [
        "name" => $name,
        "email" => $email,
        "password" => password_hash($password, PASSWORD_DEFAULT)
    ];

    file_put_contents($jsonFile, json_encode($existingData, JSON_PRETTY_PRINT));

    echo "<h2>Registration Successful!</h2>";
    echo "Name: $name<br>Email: $email<br>";
    echo "<a href='index.php'>Go Back</a>";
}
?>
