<?php
require_once "../config/config.php";
require_once "../config/auth.php";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("SELECT password FROM users WHERE id=?");
    if (!$stmt) {
    die($conn->error);
}
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if (!password_verify($current_password, $user['password'])) {

        $error = "Current password is incorrect.";

    } elseif ($new_password != $confirm_password) {

        $error = "New password and Confirm password do not match.";

    } elseif(($passwordError=passwordValidationError($new_password))!=='') {
        $error=$passwordError;
    } else {

        $newHash = password_hash($new_password, PASSWORD_DEFAULT);

        $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
        if (!$update) {
    die($conn->error);
}
        $update->bind_param("si", $newHash, $user_id);

        if ($update->execute()) {

            $success = "Password changed successfully.";
            activityLog($conn,'Password Changed','Profile');

        } else {

            $error = "Something went wrong.";

        }

    }

}

include "../includes/header.php";
?>

<div class="wrapper">

    <?php include "../includes/sidebar.php"; ?>

    <div class="main">

        <?php include "../includes/topbar.php"; ?>

        <div class="content">

            <div class="password-card">
            <?php if(isset($error)){ ?>

<div class="alert-error">
    <?= e($error) ?>
</div>

<?php } ?>

<?php if(isset($success)){ ?>

<div class="alert-success">
    <?= e($success) ?>
</div>

<?php } ?>

                <div class="password-header">
                    <h2>🔑 Change Password</h2>
                    <p>Keep your account secure by updating your password regularly.</p>
                </div>

                <form method="POST">

                    <div class="form-group">
                        <label>Current Password</label>
                        <input
                            type="password"
                            name="current_password"
                            placeholder="Enter current password"
                            required>
                    </div>

                    <div class="form-group">
                        <label>New Password</label>
                        <input
                            type="password"
                            name="new_password"
                            placeholder="Enter new password"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input
                            type="password"
                            name="confirm_password"
                            placeholder="Confirm new password"
                            required>
                    </div>

                    <button class="update-btn">
                        Update Password
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?php include "../includes/footer.php"; ?>
