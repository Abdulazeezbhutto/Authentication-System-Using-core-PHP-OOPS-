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
                    <h2 class="mb-4">Manage Posts</h2>

                    <!-- Posts Cards -->
                    <div class="row" data-aos="fade-up">
                        <!-- Card 1 -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Post Image">
                                <div class="card-body">
                                    <h5 class="card-title">How to Learn PHP</h5>
                                    <p class="card-text text-muted">By John Doe | Programming</p>
                                    <span class="badge bg-primary">Published</span>
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <a href="#" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this post?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2 -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Post Image">
                                <div class="card-body">
                                    <h5 class="card-title">Top 10 HTML Tips</h5>
                                    <p class="card-text text-muted">By Jane Smith | Web Design</p>
                                    <span class="badge bg-danger">Draft</span>
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <a href="#" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this post?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3 -->
                        <div class="col-md-4 mb-4">
                            <div class="card shadow-sm h-100">
                                <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Post Image">
                                <div class="card-body">
                                    <h5 class="card-title">JavaScript Best Practices</h5>
                                    <p class="card-text text-muted">By Michael Brown | Programming</p>
                                    <span class="badge bg-primary">Published</span>
                                </div>
                                <div class="card-footer d-flex justify-content-between">
                                    <a href="#" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this post?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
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
