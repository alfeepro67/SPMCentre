
<?php
require_once __DIR__ . '/../config/db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $username === "" ||
        $full_name === "" ||
        $email === "" ||
        $password === ""
    ) {
        $message = "Please fill in all fields.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";

    } elseif (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";

    } else {
        try {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert admin account
            $stmt = $conn->prepare("
                INSERT INTO `admin`
                (username, full_name, email, password)
                VALUES (?, ?, ?, ?)
            ");

            $stmt->bind_param(
                "ssss",
                $username,
                $full_name,
                $email,
                $hashedPassword
            );

            $stmt->execute();
            $stmt->close();

            $message = "Admin account created successfully!";

        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            $message = "Unable to create account. Username or email may already exist.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Admin | SPMCentre</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<main class="auth-wrap">
    <section class="card auth-card">

        <div class="logo">SPMCentre</div>
        <h2>Create First Admin Account</h2>

        <?php if ($message !== ""): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form action="create-admin.php" method="post">

            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>

            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8" required>

            <button class="btn btn-primary btn-block" type="submit">
                Create Admin Account
            </button>

        </form>

    </section>
</main>

</body>
</html>
