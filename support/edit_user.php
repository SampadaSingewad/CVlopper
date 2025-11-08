<?php
include '../includes/connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM user_registration WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $user = mysqli_fetch_assoc($result);
}

if (isset($_POST['update'])) {
    $name = $_POST['first_name'];
    $email = $_POST['email'];
    $phone = $_POST['contact_number'];
    $experience = $_POST['experience'];
    $role = $_POST['role'];

    $update = "UPDATE user_registration SET first_name='$name', email='$email', contact_number='$phone', experience='$experience', role='$role' WHERE id=$id";
    mysqli_query($connection, $update);

    header("Location: user_list.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit User</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-lg">
                <div class="card-header bg-success text-white text-center">
                    <h4 class="mb-0">✏️ Edit User</h4>
                </div>
                <div class="card-body p-4">
                    <form method="POST">
                        <div class="mb-3">
                            <label>First Name</label>
                            <input type="text" name="first_name" value="<?= $user['first_name']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= $user['email']; ?>" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Phone</label>
                            <input type="text" name="contact_number" value="<?= $user['contact_number']; ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Experience</label>
                            <input type="text" name="experience" value="<?= $user['experience']; ?>" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label>Role</label>
                            <input type="text" name="role" value="<?= $user['role']; ?>" class="form-control">
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="user_list.php" class="btn btn-secondary">⬅ Cancel</a>
                            <button type="submit" name="update" class="btn btn-primary">💾 Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
