<?php

class Auth_configs{

    // header
    public static function header(){
        ?>
            <!DOCTYPE html>
                    <html lang="en">
                    <head>
                    <meta charset="UTF-8" />
                    <meta name="viewport" content="width=device-width, initial-scale=1" />
                    <title>CRUD</title>
                    <!-- Bootstrap 5 CSS CDN -->
                    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
                    <style>
                        body {
                        min-height: 100vh;
                        display: flex;
                        flex-direction: column;
                        }
                        main {
                        flex: 1 0 auto;
                        }
                        header, footer {
                        background-color: #0d6efd;
                        color: white;
                        padding: 15px 0;
                        }
                        header a, footer a {
                        color: #ffc107;
                        text-decoration: none;
                        font-weight: 600;
                        }
                    </style>
                    </head>
                    <body>

                    <!-- Shared Header -->
                    <header class="text-center">
                        <div class="container">
                        <h1 class="mb-0">Simple CRUD</h1>
                        </div>
                    </header>

                    <main>

        
        <?php

    }

    //login Form
    public static function login_form(){
        ?>
            <div class="form-container bg-light" style="max-width: 400px; margin: 50px auto; padding: 30px; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 8px;">
                <h2 class="mb-4 text-center">Login to your account</h2>
                <h5 class="mb-4 text-center text-danger"><?php echo $_GET['msg'] ?? "" ?></h5>
                <form method="post" action="../process.php">
                    <div class="mb-3">
                    <label for="loginEmail" class="form-label">Email address</label>
                    <input type="email" class="form-control" id="loginEmail" name="email" placeholder="you@example.com" required />
                    </div>
                    <div class="mb-3">
                    <label for="loginPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="loginPassword" name="password" placeholder="Enter your password" required />
                    </div>
                    <button type="submit" class="btn btn-primary w-100" name = "submit" value = "login">Login</button>
                </form>
                <p class="text-center mt-3">
                    Don't have an account? <a href="register.php">Register here</a>
                </p>
            </div>
        <?php

    }

    // register Form
    public static function register_form(){

        ?>
                
            <div class="form-container bg-light" style="max-width: 500px; margin: 50px auto; padding: 30px; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 8px;">
            <h2 class="mb-4 text-center">Create a new account</h2>
            <h5 class="mb-4 text-center text-danger"><?php echo $_GET['msg'] ?? "" ?></h5>
            <form enctype="multipart/form-data" method="post" action="../process.php">
                <div class="row g-3">
                <div class="col-md-4">
                    <label for="firstName" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="first_name" placeholder="First Name" required />
                </div>
                <div class="col-md-4">
                    <label for="middleName" class="form-label">Middle Name</label>
                    <input type="text" class="form-control" id="middleName" name="middle_name" placeholder="Middle Name" />
                </div>
                <div class="col-md-4">
                    <label for="lastName" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="last_name" placeholder="Last Name" required />
                </div>
                </div>

                <div class="mb-3 mt-3">
                <label for="registerEmail" class="form-label">Email address</label>
                <input type="email" class="form-control" id="registerEmail" name="email" placeholder="you@example.com" required />
                </div>

                <div class="mb-3">
                <label for="registerPassword" class="form-label">Password</label>
                <input type="password" class="form-control" id="registerPassword" name="password" placeholder="Create a password" required />
                </div>

                <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea class="form-control" id="address" name="address" rows="3" placeholder="Your address"></textarea>
                </div>

                <div class="mb-4">
                <label for="profileImage" class="form-label">Profile Image</label>
                <input class="form-control" type="file" id="profileImage" name="profile_image" accept="image/*" />
                </div>

                <button type="submit" class="btn btn-success w-100" name = "submit" value = "register">Register</button>
            </form>
            <p class="text-center mt-3">
                Already have an account? <a href="login.php">Login here</a>
            </p>
            </div>
        
        
        <?php

        
    }

    // logout page 
    public static function logout_form(){

        session_start();
        if(isset($_SESSION['user'])){
            unset($_SESSION['user']);
            session_destroy();
            header("location:login.php?msg=logout Success");

        }

    }

    //footer
    public static function footer(){
        ?>
              </main>

                <!-- Shared Footer -->
                <footer class="text-center mt-auto">
                    <div class="container">
                    <small>&copy; 2025 Abdul. All rights reserved.</small>
                    </div>
                </footer>

                <!-- Bootstrap JS Bundle CDN -->
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
                </body>
                </html>

        <?php

    }
}

?>