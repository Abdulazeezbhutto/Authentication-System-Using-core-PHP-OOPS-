<?php
session_start();

// Check if user is logged in
if (isset($_SESSION['user'])) {
    // Check if role_type is 2 (normal user)
    if ($_SESSION['user']["role_type"] == 2) {
        include("includes/user_configs.php");

        User_configs::header();
        User_configs::side_bar();
        ?>
        
        <!-- Content -->
        <div class="content">
            <!-- Topbar -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded" data-aos="fade-down">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">Welcome, User</a>
                    <form class="d-flex">
                        <input class="form-control me-2" type="search" placeholder="Search..." aria-label="Search">
                        <button class="btn btn-outline-primary" type="submit">Search</button>
                    </form>
                </div>
            </nav>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-3" data-aos="fade-up">
                    <div class="card text-center shadow-sm card-hover">
                        <div class="card-body">
                            <i class="bi bi-file-earmark-text display-5 text-primary"></i>
                            <h5 class="mt-2">Posts</h5>
                            <p class="mb-0 fs-4">120</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="card text-center shadow-sm card-hover">
                        <div class="card-body">
                            <i class="bi bi-people display-5 text-success"></i>
                            <h5 class="mt-2">Users</h5>
                            <p class="mb-0 fs-4">80</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="card text-center shadow-sm card-hover">
                        <div class="card-body">
                            <i class="bi bi-chat-dots display-5 text-warning"></i>
                            <h5 class="mt-2">Comments</h5>
                            <p class="mb-0 fs-4">450</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="card text-center shadow-sm card-hover">
                        <div class="card-body">
                            <i class="bi bi-bar-chart display-5 text-danger"></i>
                            <h5 class="mt-2">Views</h5>
                            <p class="mb-0 fs-4">12k</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Posts Section -->
            <h4 class="mb-3" data-aos="fade-right">Latest Posts</h4>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up">
                    <div class="card shadow-sm h-100 card-hover">
                        <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Post Image">
                        <div class="card-body">
                            <h5 class="card-title">How to Learn PHP in 2025</h5>
                            <p class="text-muted small">By John Doe | Aug 10, 2025</p>
                            <p>Learn PHP with REST APIs, OOP, and secure coding practices...</p>
                            <a href="#" class="btn btn-primary btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card shadow-sm h-100 card-hover">
                        <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Post Image">
                        <div class="card-body">
                            <h5 class="card-title">Bootstrap UI/UX Best Practices</h5>
                            <p class="text-muted small">By Sarah Khan | Aug 5, 2025</p>
                            <p>Discover the secrets to building clean and responsive UI with Bootstrap 5...</p>
                            <a href="#" class="btn btn-primary btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card shadow-sm h-100 card-hover">
                        <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Post Image">
                        <div class="card-body">
                            <h5 class="card-title">Top 10 Security Tips</h5>
                            <p class="text-muted small">By Ali Raza | Aug 1, 2025</p>
                            <p>From SQL injection prevention to XSS filtering, here are the tips you need...</p>
                            <a href="#" class="btn btn-primary btn-sm">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php
        User_configs::footer();
    } else {
        header("Location: admin/dashboard.php");
        exit;
    }
} else {
    header("Location: auth/login.php?msg=login first");
    exit;
}
?>
