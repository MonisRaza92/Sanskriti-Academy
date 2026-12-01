<?php
/**
 * Role-Based Access Control Middleware
 */
class Middleware
{
    public static function requireAuth(): void
    {
        if (empty($_SESSION['user_id'])) {
            Security::setFlash('warning', 'Please login to continue.');
            header('Location: ?url=login');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        if (empty($_SESSION['user_id']) || empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            Security::setFlash('danger', 'Unauthorized access. Admin privileges required.');
            header('Location: ?url=');
            exit;
        }
    }
}
