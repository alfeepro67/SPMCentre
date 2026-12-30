<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: admin-login.php");
    exit;
}


require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/mail.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $full_name = trim($_POST["full_name"] ?? "");
    $email = trim($_POST["email"] ?? "");

    if (
        $username === "" ||
        $full_name === "" ||
        $email === ""
    ) {
        $message = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        try {

            // Check whether username or email already exists
            $stmt = $conn->prepare("
    SELECT admin_id
    FROM admin
    WHERE username = ? OR email = ?
");

            $stmt->bind_param("ss", $username, $email);
            $stmt->execute();

            $result = $stmt->get_result();

            $exists = $result->num_rows > 0;

            $stmt->close();

            if ($exists) {

                $message = "Username or email already exists.";
            } else {
                // Generate 6-Digit OTP
                $otp = (string) random_int(100000, 999999);

                // Hash OTP
                $otpHash = password_hash($otp, PASSWORD_DEFAULT);

                // Generate random unusable password for pending account
                $temporaryPassword = password_hash(
                    bin2hex(random_bytes(32)),
                    PASSWORD_DEFAULT
                );

                // OTP expires in 5 minutes
                $expiresAt = date(
                    "Y-m-d H:i:s",
                    time() + 300
                );

                // Insert pending admin account
                $stmt = $conn->prepare("
            INSERT INTO admin
            (
            username,
            full_name,
            email,
            password,
            account_status,
            otp_hash,
            otp_expires_at,
            otp_attempts
            )
            VALUES(?, ?, ?, ?, 'Pending', ?, ?, 0)
            ");

                $stmt->bind_param(
                    "ssssss",
                    $username,
                    $full_name,
                    $email,
                    $temporaryPassword,
                    $otpHash,
                    $expiresAt
                );

                $stmt->execute();

                $adminId = $conn->insert_id;

                $stmt->close();

                try {
                    // Send admin invitation OTP
                    sendAdminInvitationOTP($email, $otp);


                    // Store pending main ID in session
                    $_SESSION["pending_admin_id"] = $adminId;

                    header("Location: verify-admin-otp.php");
                    exit;
                } catch (Throwable $e) {
                    // Remove pending account if email fails
                    $deleteStmt = $conn->prepare("
                DELETE FROM admin
                WHERE admin_id = ?
                AND account_status = 'Pending'
                ");


                    $deleteStmt->bind_param("i", $adminId);
                    $deleteStmt->execute();
                    $deleteStmt->close();

                    error_log($e->getMessage());

                    $message = "Unable to send invitation email. Please try again.";
                }
            }
        } catch (mysqli_sql_exception $e) {

            error_log($e->getMessage());

            $message = "Unable to create admin account. Please try again";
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
            <h2>Create Admin Account</h2>

            <p>
                Enter the details of the new administrator.
                An OTP will be sent to their email address.
            </p>

            <?php if ($message !== ""): ?>
                <p>
                    <?= htmlspecialchars($message) ?>
                </p>

            <?php endif; ?>

            <form action="create-admin.php" method="post">

                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required>

                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required>

                <br>
                <button class="btn btn-primary btn-block" type="submit">
                    Send OTP
                </button>

            </form>

        </section>
    </main>

</body>

</html>