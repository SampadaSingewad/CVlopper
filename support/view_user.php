<?php
include '../includes/connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM user_registration WHERE id=$id";
    $result = mysqli_query($connection, $query);
    $user = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0"><i class="bi bi-person-circle me-2"></i>User Details</h3>
                </div>

                <div class="card-body p-4">
                    <?php if ($user): ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <tbody>
                                    <tr>
                                        <th>Full Name</th>
                                        <td><?= htmlspecialchars($user['first_name']) . " " . htmlspecialchars($user['last_name']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td><?= htmlspecialchars($user['email']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Phone</th>
                                        <td><?= htmlspecialchars($user['contact_number']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Experience</th>
                                        <td><?= htmlspecialchars($user['experience']); ?></td>
                                    </tr>
                                    <tr>
                                        <th>Role</th>
                                        <td><span class="badge bg-info text-dark"><?= htmlspecialchars($user['role']); ?></span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="user_list.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                            <div>
                                <a href="edit_user.php?id=<?= $user['id']; ?>" class="btn btn-success me-2">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="delete_user.php?id=<?= $user['id']; ?>" 
                                   onclick="return confirm('Are you sure you want to delete this user?')" 
                                   class="btn btn-danger">
                                    <i class="bi bi-trash"></i> Delete
                                </a>
                            </div>
                        </div>

                    <?php else: ?>
                        <div class="alert alert-warning text-center">
                            No user found!
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
