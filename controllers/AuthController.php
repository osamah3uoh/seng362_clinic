<?php
class AuthController
{
    public static function showLogin()
    {
        $title = "Login";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/login.php';
        include __DIR__ . '/../views/footer.php';
    }

    public static function showRegister()
    {
        $title = "Register";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/register.php';
        include __DIR__ . '/../views/footer.php';
    }

    public static function login()
    {
        $errors = array();
        $email = isset($_POST['email']) ? trim($_POST['email']) : "";
        $password = isset($_POST['password']) ? $_POST['password'] : "";

        if ($email === "") {
            $errors[] = "Email is required.";
        } elseif (tooLong($email, 150)) {
            $errors[] = "Email is too long (max 150 characters).";
        } elseif (!validEmail($email)) {
            $errors[] = "Enter a valid email.";
        }
        if ($password === "") {
            $errors[] = "Password is required.";
        }

        if (empty($errors)) {
            $user = User::findByEmail($email);
            if ($user && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                setFlash("You are logged in.");
                redirect("index.php?page=dashboard");
            }
            $errors[] = "Invalid email or password.";
        }

        setErrors($errors);
        setOld(array("email" => $email));
        redirect("index.php?page=login");
    }

    public static function register()
    {
        $errors = array();
        $name = isset($_POST['name']) ? trim($_POST['name']) : "";
        $email = isset($_POST['email']) ? trim($_POST['email']) : "";
        $password = isset($_POST['password']) ? $_POST['password'] : "";
        $confirm = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : "";

        if ($name === "") {
            $errors[] = "Name is required.";
        } elseif (tooLong($name, 100)) {
            $errors[] = "Name is too long (max 100 characters).";
        }
        if ($email === "") {
            $errors[] = "Email is required.";
        } elseif (tooLong($email, 150)) {
            $errors[] = "Email is too long (max 150 characters).";
        } elseif (!validEmail($email)) {
            $errors[] = "Enter a valid email.";
        }
        if (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }
        if ($password !== $confirm) {
            $errors[] = "Passwords do not match.";
        }

        if (empty($errors) && User::findByEmail($email)) {
            $errors[] = "That email is already registered.";
        }

        if (empty($errors)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            if (User::create($name, $email, $hash)) {
                setFlash("Account created. Please log in.");
                redirect("index.php?page=login");
            }
            $errors[] = "Could not create account. Try again.";
        }

        setErrors($errors);
        setOld(array("name" => $name, "email" => $email));
        redirect("index.php?page=register");
    }

    public static function logout()
    {
        $_SESSION = array();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), "", time() - 42000, $params["path"], $params["domain"], $params["secure"], $params["httponly"]);
        }
        session_destroy();
        redirect("index.php?page=login");
    }
}
