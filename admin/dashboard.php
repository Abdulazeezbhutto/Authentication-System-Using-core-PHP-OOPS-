<?php
session_start();

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role_type'] == 1) {
        include("includes/configs.php");

        admin_configs::header();
        admin_configs::nav_bar();

        ?>

        <div class="container-fluid">
            <div class="row">

                <!-- Sidebar -->
                <?php
                admin_configs::side_bar();
                
                ?>

                <!-- Main Content -->
                <div class="col-md-10 p-4">
                    <h2 class="mb-4">Welcome, <?php echo $_SESSION['user']['first_name']." ".$_SESSION['user']['last_name'] ??""?> 👋</h2>

                    <!-- Statistic Cards -->
                    <div class="row g-4">
                        <div class="col-md-4" data-aos="fade-up">
                            <div class="card shadow p-3">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3"><i class="bi bi-people"></i></div>
                                    <div>
                                        <h5>Total Users</h5>
                                        <h3>150</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                            <div class="card shadow p-3">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3" style="background: #28a745;"><i
                                            class="bi bi-file-earmark-text"></i></div>
                                    <div>
                                        <h5>Total Posts</h5>
                                        <h3>320</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                            <div class="card shadow p-3">
                                <div class="d-flex align-items-center">
                                    <div class="card-icon me-3" style="background: #ffc107;"><i
                                            class="bi bi-chat-left-text"></i></div>
                                    <div>
                                        <h5>Comments</h5>
                                        <h3>890</h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity Table -->
                    <div class="card shadow mt-5" data-aos="fade-up">
                        <div class="card-header bg-primary text-white">
                            Recent Activity
                        </div>
                        <div class="card-body">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>User</th>
                                        <th>Action</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>John Doe</td>
                                        <td>Created a new post</td>
                                        <td>2025-08-10</td>
                                    </tr>
                                    <tr>
                                        <td>Jane Smith</td>
                                        <td>Updated profile</td>
                                        <td>2025-08-09</td>
                                    </tr>
                                    <tr>
                                        <td>Mike Johnson</td>
                                        <td>Deleted a comment</td>
                                        <td>2025-08-08</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <?php

        admin_configs::footer();


    } else {
        header('location:../user/dashboard.php');
    }

} else {
    header('location: ../auth/login.php?msg=please login first');
}

?>