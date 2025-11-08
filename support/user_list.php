<?php
session_start();
include("header.php"); 
include '../includes/connection.php';
?>

<div class="container-fluid mt-4 px-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient-primary text-white text-center py-3">
                    <h3 class="mb-0">User List (Team ID: <?= htmlspecialchars($_SESSION['id']); ?>)</h3>
                </div>
                <div class="card-body bg-light">
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle text-center table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">ID</th>
                                    <th width="15%">Name</th>
                                    <th width="20%">Email</th>
                                    <th width="15%">Phone</th>
                                    <th width="15%">Experience</th>
                                    <th width="15%">User Role</th>
                                    <th width="15%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Fetch users with specific team ID
                                $team_id = $_SESSION['id'];
                                $query = "SELECT * FROM user_registration WHERE team_id = $team_id";
                                $query_run = mysqli_query($connection, $query);
                                
                                if (mysqli_num_rows($query_run) > 0) {
                                    while ($users = mysqli_fetch_assoc($query_run)) {
                                ?>
                                <tr>
                                    <td><?= htmlspecialchars($users['id']); ?></td>
                                    <td><?= htmlspecialchars($users['first_name']) . " " . htmlspecialchars($users['last_name']); ?></td>
                                    <td><?= htmlspecialchars($users['email']); ?></td>
                                    <td><?= htmlspecialchars($users['contact_number']); ?></td>
                                    <td><?= htmlspecialchars($users['experience']); ?></td>
                                    <td>
                                        <span class="badge bg-info text-dark px-3 py-2"><?= htmlspecialchars($users['role']); ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="view_user.php?id=<?= $users['id']; ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            <a href="edit_user.php?id=<?= $users['id']; ?>" class="btn btn-sm btn-outline-success">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>
                                            <a href="delete_user.php?id=<?= $users['id']; ?>" 
                                               onclick="return confirm('Are you sure you want to delete this user?')" 
                                               class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center text-muted'>No Record Found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
