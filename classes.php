<?php

class processes {
public static function register_process($first_name, $middle_name, $last_name, $email, $password, $address, $image_path, $connection) {

    // Check if email already exists (don't check password here)
    $query = "SELECT * FROM users WHERE email = '".$email."'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {
        header("Location: auth/register.php?msg=Account+Already+Exist");
        exit;
    } else {
        // Insert new user
        $query = "INSERT INTO users (first_name, middle_name, last_name, email, password, address, image_path) 
                  VALUES ('$first_name', '$middle_name', '$last_name', '$email', '$password', '$address', '$image_path')";

        $result = mysqli_query($connection, $query);

        if ($result) {
            return true;
        } else {
            return false;
        }
    }
}



   
}

class validation {

    public static function register_process($first_name, $middle_name, $last_name, $email, $password, $address, $image_path) {
        // Define regex patterns
        $name_pattern = "/^[a-zA-Z\s]+$/";  // letters and spaces only
        $allowed_image_extensions = ['jpg', 'jpeg', 'png', 'gif'];

        // Validate first name
        if (empty($first_name) || strlen($first_name) < 3 || !preg_match($name_pattern, $first_name)) {
            header("Location: auth/register.php?msg=First+name+must+be+at+least+3+letters+and+contain+only+letters+and+spaces");
            exit;
        }

        // Validate middle name (optional)
        if (!empty($middle_name) && !preg_match($name_pattern, $middle_name)) {
            header("Location: auth/register.php?msg=Middle+name+can+contain+only+letters+and+spaces");
            exit;
        }

        // Validate last name
        if (empty($last_name)) {
            header("Location: auth/register.php?msg=Last+name+is+required");
            exit;
        }
        if (!preg_match($name_pattern, $last_name)) {
            header("Location: auth/register.php?msg=Last+name+can+contain+only+letters+and+spaces");
            exit;
        }

        // Validate email
        if (empty($email)) {
            header("Location: auth/register.php?msg=Email+is+required");
            exit;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: auth/register.php?msg=Invalid+email+format");
            exit;
        }

        // Validate password
        if (empty($password)) {
            header("Location: auth/register.php?msg=Password+is+required");
            exit;
        }
        if (strlen($password) < 6) {
            header("Location: auth/register.php?msg=Password+must+be+at+least+6+characters");
            exit;
        }

        // Validate address (optional)
        if (!empty($address) && strlen($address) > 500) {
            header("Location: auth/register.php?msg=Address+must+be+less+than+500+characters");
            exit;
        }

        // Validate image path (optional)
        if (!empty($image_path)) {
            $ext = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed_image_extensions)) {
                header("Location: auth/register.php?msg=Profile+image+must+be+JPG,+JPEG,+PNG,+or+GIF");
                exit;
            }
        }

        // All validations passed
        return true;
    }

    public static function login_process($email, $password) {
        // Check if email is empty or invalid format
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header("Location: auth/login.php?msg=Invalid+or+empty+email");
            exit;
        }

        // Check if password is empty or too short (min 6 chars)
        if (empty($password) || strlen($password) < 6) {
            header("Location: auth/login.php?msg=Password+must+be+at+least+6+characters");
            exit;
        }

        return true; // or actual login success/fail logic
    }
}

?>
