<?php
session_start();

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role_type'] == 1) {
        include("includes/configs.php");
        include("../require/database_connection.php"); // Make sure DB connection is included

        admin_configs::header();
        admin_configs::nav_bar();
        ?>

        <div class="container-fluid">
            <div class="row">

                <!-- Sidebar -->
                <?php admin_configs::side_bar(); ?>

                <!-- Main Content -->
                <div class="col-md-10 p-4">
                    <h2 class="mb-4">Manage Users</h2>

                    <!-- Users Table -->
                    <div class="card shadow" data-aos="fade-up">
                        <div class="card-header bg-primary text-white">
                            Users List
                        </div>
                        <div class="card-body table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Status</th>
                                        <th class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>John Doe</td>
                                        <td>john@example.com</td>
                                        <td><span class="badge bg-success">Admin</span></td>
                                        <td><span class="badge bg-primary">Active</span></td>
                                        <td class="text-center">
                                            <a href="#" class="btn btn-sm btn-warning me-2">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this user?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>Jane Smith</td>
                                        <td>jane@example.com</td>
                                        <td><span class="badge bg-secondary">User</span></td>
                                        <td><span class="badge bg-danger">Inactive</span></td>
                                        <td class="text-center">
                                            <a href="#" class="btn btn-sm btn-warning me-2">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this user?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td>Michael Brown</td>
                                        <td>michael@example.com</td>
                                        <td><span class="badge bg-secondary">User</span></td>
                                        <td><span class="badge bg-primary">Active</span></td>
                                        <td class="text-center">
                                            <a href="#" class="btn btn-sm btn-warning me-2">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this user?');">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <?php
        admin_configs::footer();
    } else {
        header('location:../user/dashboard.php');
    }
} else {
    header('location: ../auth/login.php?msg=please login first');
}
?>