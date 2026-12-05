<?php
class PageController
{
    public static function home()
    {
        $title = "Clinic Appointment Booking";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/home.php';
        include __DIR__ . '/../views/footer.php';
    }

    public static function dashboard()
    {
        requireLogin();
        $count = Appointment::countForUser($_SESSION['user_id']);
        $title = "Dashboard";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/dashboard.php';
        include __DIR__ . '/../views/footer.php';
    }

    public static function notFound()
    {
        http_response_code(404);
        $title = "Page Not Found";
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/404.php';
        include __DIR__ . '/../views/footer.php';
    }
}
