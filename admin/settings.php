<?php
session_start();

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role_type'] == 1) {
        include("includes/configs.php");
        include("../require/database_connection.php"); // Ensure DB connection

        admin_configs::header();
        admin_configs::nav_bar();
        ?>

        <div class="container-fluid">
            <div class="row">

                <!-- Sidebar -->
                <?php admin_configs::side_bar(); ?>

                <!-- Main Content -->
                <div class="col-md-10 p-4">
                    <h2 class="mb-4">Settings</h2>

                    <div class="row" data-aos="fade-up">
                        <!-- Profile Settings -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-person-circle display-4 text-primary"></i>
                                    <h5 class="mt-3">Profile Settings</h5>
                                    <p class="text-muted small">Update your profile details and password.</p>
                                    <a href="#" class="btn btn-primary btn-sm">Edit Profile</a>
                                </div>
                            </div>
                        </div>

                        <!-- Site Settings -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-gear-fill display-4 text-success"></i>
                                    <h5 class="mt-3">Site Settings</h5>
                                    <p class="text-muted small">Manage website title, logo, and preferences.</p>
                                    <a href="#" class="btn btn-success btn-sm">Edit Site</a>
                                </div>
                            </div>
                        </div>

                        <!-- Security Settings -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-shield-lock-fill display-4 text-danger"></i>
                                    <h5 class="mt-3">Security</h5>
                                    <p class="text-muted small">Configure authentication and permissions.</p>
                                    <a href="#" class="btn btn-danger btn-sm">Update Security</a>
                                </div>
                            </div>
                        </div>

                        <!-- Notification Settings -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-bell-fill display-4 text-warning"></i>
                                    <h5 class="mt-3">Notifications</h5>
                                    <p class="text-muted small">Manage alerts and email notifications.</p>
                                    <a href="#" class="btn btn-warning btn-sm text-white">Edit Notifications</a>
                                </div>
                            </div>
                        </div>

                        <!-- Backup Settings -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-cloud-arrow-down-fill display-4 text-info"></i>
                                    <h5 class="mt-3">Backup & Restore</h5>
                                    <p class="text-muted small">Backup your site data or restore it.</p>
                                    <a href="#" class="btn btn-info btn-sm">Manage Backup</a>
                                </div>
                            </div>
                        </div>

                        <!-- System Logs -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <div class="card-body text-center">
                                    <i class="bi bi-journal-text display-4 text-secondary"></i>
                                    <h5 class="mt-3">System Logs</h5>
                                    <p class="text-muted small">View recent activities and logs.</p>
                                    <a href="#" class="btn btn-secondary btn-sm">View Logs</a>
                                </div>
                            </div>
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
