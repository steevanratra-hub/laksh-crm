<?php

require_once "../config/config.php";
require_once "../config/auth.php";

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id=?");
$stmt->bind_param("i",$user_id);
$stmt->execute();

$user=$stmt->get_result()->fetch_assoc();

include "../includes/header.php";

?>

<div class="wrapper">

<?php include "../includes/sidebar.php"; ?>

<div class="main">

<?php include "../includes/topbar.php"; ?>

<div class="content">

<div class="profile-card">

<div class="profile-header">

    <div class="profile-user">

        <?php if(!empty($user['profile_photo'])){ ?>

        <img
        src="../uploads/profile/<?= $user['profile_photo']; ?>"
        class="profile-image">

        <?php }else{ ?>

        <div class="profile-avatar">
            <?= strtoupper(substr($user['full_name'],0,1)); ?>
        </div>

        <?php } ?>

        <div class="profile-info">
            <h2><?= htmlspecialchars($user['full_name']); ?></h2>
            <p><?= ucfirst($user['role']); ?></p>
        </div>

    </div>

</div>

<form
id="profileForm"
method="POST"
enctype="multipart/form-data">

<div class="profile-grid">

<div class="form-group">

<label>Full Name</label>

<input
type="text"
class="form-control"
name="full_name"
value="<?= htmlspecialchars($user['full_name']); ?>">

</div>

<div class="form-group">

<label>Username</label>

<input
type="text"
class="form-control"
name="username"
value="<?= htmlspecialchars($user['username']); ?>">

</div>

<div class="form-group">

<label>Email</label>

<input
type="email"
class="form-control"
name="email"
value="<?= e($user['email'] ?? ''); ?>">

</div>

<div class="form-group">

<label>Mobile</label>

<input
type="text"
class="form-control"
name="mobile"
value="<?= e($user['mobile'] ?? ''); ?>">
</div>

</div>

<div class="form-group">

<label>Address</label>

<textarea
class="form-control"
rows="4"
name="address"><?= e($user['address'] ?? ''); ?></textarea>

</div>

<div class="form-group">

<label>Profile Photo</label>

<input
type="file"
name="profile_photo"
class="form-control">

</div>

</form>

</div>
<div class="form-actions">
    <button
        type="submit"
        class="profile-save-btn">
        💾 Save Changes
    </button>
</div>

</div>

</div>

</div>


<?php include "../includes/footer.php"; ?>
