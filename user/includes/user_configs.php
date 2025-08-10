<?php 
class User_configs
{
    public static function header()
    {
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Bootstrap AOS Dashboard</title>

            <!-- Bootstrap CSS -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

            <!-- Bootstrap Icons -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

            <!-- AOS Animation CSS -->
            <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

            <style>
                body {
                    background-color: #f8f9fa;
                }

                .sidebar {
                    height: 100vh;
                    background: #198754; /* Bootstrap success green */
                    color: white;
                    padding-top: 20px;
                    position: fixed;
                    width: 250px;
                }

                .sidebar a {
                    color: white;
                    display: block;
                    padding: 10px 20px;
                    text-decoration: none;
                }

                .sidebar a:hover {
                    background: #157347; /* Darker green on hover */
                }

                .content {
                    margin-left: 250px;
                    padding: 20px;
                }

                .card-hover:hover {
                    transform: translateY(-5px);
                    transition: 0.3s;
                }
            </style>
        </head>
        <body>
        <?php
    }

    public static function footer()
    {
        ?>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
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

    public static function side_bar()
    {
        ?>
        <div class="sidebar">
            <h4 class="text-center mb-4">My Dashboard</h4>
            <a href="#"><i class="bi bi-house-door"></i> Home</a>
            <a href="#"><i class="bi bi-person"></i> Profile</a>
            <a href="#"><i class="bi bi-file-post"></i> Posts</a>
            <a href="#"><i class="bi bi-gear"></i> Settings</a>
            <a href="#"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
        <?php
    }
}
?>
