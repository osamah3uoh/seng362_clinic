<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect($path)
{
    header("Location: " . $path);
    exit;
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        redirect("index.php?page=login");
    }
}

function currentUser()
{
    return isLoggedIn() ? $_SESSION['user_name'] : "";
}

function setFlash($message, $type = "success")
{
    $_SESSION['flash'] = array("message" => $message, "type" => $type);
}

function getFlash()
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function setErrors($errors)
{
    $_SESSION['errors'] = $errors;
}

function getErrors()
{
    $errors = array();
    if (isset($_SESSION['errors'])) {
        $errors = $_SESSION['errors'];
        unset($_SESSION['errors']);
    }
    return $errors;
}

function setOld($data)
{
    $_SESSION['old'] = $data;
}

function getOld($key)
{
    if (isset($_SESSION['old'][$key])) {
        return $_SESSION['old'][$key];
    }
    return "";
}

function oldOr($key, $default)
{
    $value = getOld($key);
    return $value === "" ? $default : $value;
}

function clearOld()
{
    unset($_SESSION['old']);
}

function validEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function tooLong($value, $max)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($value, 'UTF-8') > $max;
    }
    return strlen($value) > $max;
}

function validDate($value)
{
    $date = DateTime::createFromFormat('Y-m-d', $value);
    return $date && $date->format('Y-m-d') === $value;
}

function validTime($value)
{
    foreach (array('H:i', 'H:i:s') as $format) {
        $time = DateTime::createFromFormat($format, $value);
        if ($time && $time->format($format) === $value) {
            return true;
        }
    }
    return false;
}
