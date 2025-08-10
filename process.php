<?php
// require("require/database_connection.php");
session_start();
require("require/database_connection.php");
include_once("classes.php");
$connection = $database->connect();


if (isset($_POST['submit']) && $_POST['submit'] === "register") {
    // Extract POST variables safely
    $first_name = $_POST['first_name'] ?? '';
    $middle_name = $_POST['middle_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $address = $_POST['address'] ?? '';

    $uploadFolder = 'uploads/profile_images/';

    // Create folder if not exists
    if (!is_dir($uploadFolder)) {
        mkdir($uploadFolder, 0755, true);
    }

    $image_flag = false;
    $image_path = '';

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {
        $fileTmp = $_FILES['profile_image']['tmp_name'];
        $fileName = $_FILES['profile_image']['name'];

        // Prepend time to filename to reduce conflicts
        $newFileName = time() . '_' . $fileName;
        $destination = $uploadFolder . $newFileName;

        if (move_uploaded_file($fileTmp, $destination)) {
            $image_path = $uploadFolder . $newFileName;
            $image_flag = true;
        }
    }

    // If image upload succeeded or image is optional, proceed with validation
    if ($image_flag || empty($_FILES['profile_image']['name'])) {
        $flag = validation::register_process($first_name, $middle_name, $last_name, $email, $password, $address, $image_path);

        if ($flag) {
           
            $register_flag = processes::register_process($first_name, $middle_name, $last_name, $email, $password, $address, $image_path, $connection);
           if($register_flag){
            header("location: auth/login.php?msg=Account Created");
           }
            
        } else {
            header("location: auth/register.php?msg=can not register try again");
        }
    } else {
            header("location: auth/register.php?msg=can not register try again");
        
    }
}

// Login process

if (isset($_POST['submit']) && $_POST['submit'] === "login") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Validate inputs
    $flag = validation::login_process($email, $password);

    if ($flag) {
        $query = "SELECT * FROM users WHERE email = '".$email."' AND password = '".$password."'";
        $result = mysqli_query($connection, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);

            if ($row['role_type'] == 1 && $row['status'] === "active") {
                $_SESSION['user'] = $row;
                header("Location: admin/dashboard.php");
                exit;
            } elseif ($row['role_type'] == 2&& $row['status'] === "active") {
                $_SESSION['user'] = $row;
                header("Location: user/dashboard.php");
                exit;
            } else {
                header("Location: auth/login.php?msg=Inactive Account, please contact the admin");
                exit;
            }
        } else {
            header("Location: auth/login.php?msg=Incorrect Email/Password");
            exit;
        }
    } else {
        header("Location: auth/login.php?msg=Validation Failed");
        exit;
    }
}

