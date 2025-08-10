<?php


class admin_configs
{

    public static function header()
    {
        ?>

        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Admin Dashboard</title>

            <!-- Bootstrap CSS -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

            <!-- Bootstrap Icons -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

            <!-- Animate On Scroll -->
            <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

            <style>
                body {
                    background-color: #f8f9fa;
                }

                .sidebar {
                    min-height: 100vh;
                    background: linear-gradient(180deg, #0d6efd, #003e9f);
                    padding-top: 1rem;
                }

                .sidebar a {
                    color: white;
                    display: block;
                    padding: 0.75rem 1rem;
                    text-decoration: none;
                    transition: background 0.3s;
                }

                .sidebar a:hover {
                    background: rgba(255, 255, 255, 0.1);
                    border-radius: 8px;
                }

                .card {
                    border: none;
                    border-radius: 15px;
                }

                .card-icon {
                    font-size: 2rem;
                    color: white;
                    background: #0d6efd;
                    padding: 15px;
                    border-radius: 10px;
                }

                .navbar {
                    background-color: white;
                    border-bottom: 1px solid #ddd;
                }

                .dropdown-menu a {
                    cursor: pointer;
                }
            </style>
        </head>

        <body>


            <?php
    }

    public static function footer()
    {

        ?>
            <!-- Bootstrap JS -->
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

            <!-- AOS Animation JS -->
            <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
            <script>
                AOS.init({
                    duration: 800,
                    once: true
                });
            </script>
        </body>

        </html>

        <?php

    }

    public static function nav_bar()
    {
        ?>
        <nav class="navbar navbar-expand-lg shadow-sm px-4">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="#">Admin Dashboard</a>

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="../<?php echo $_SESSION['user']['image_path']??""?>" alt="Profile" class="rounded-circle me-2" width="40"
                            height="40">
                        <span> </span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
                        <li><a class="dropdown-item" href="#">View Profile</a></li>
                        <li><a class="dropdown-item" href="#">Settings</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="../auth/logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>


        <?php
    }

    public static function side_bar()
    {
        ?>
        <div class="col-md-2 sidebar">
            <h4 class="text-white text-center mb-4">Admin Panel</h4>
            <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="manage_users.php"><i class="bi bi-people"></i> Manage Users</a>
            <a href="manage_posts.php"><i class="bi bi-file-earmark-text"></i> Manage Posts</a>
            <a href="settings.php"><i class="bi bi-gear"></i> Settings</a>
            <a href="../auth/logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
        <?php
    }


}











?>