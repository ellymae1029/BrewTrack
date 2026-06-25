<?php
namespace App\Middleware;

use App\Helpers\Url;

class RoleMiddleware
{
    public static function handle(array $allowedRoles): void
    {
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . Url::to('login'));
            exit;
        }

        $role = $_SESSION['user_role'] ?? 'staff';

        if (!in_array($role, $allowedRoles, true)) {
            http_response_code(403);
            $_SESSION['flash'] = 'Access denied.';
            $_SESSION['flash_type'] = 'error';
            header('Location: ' . Url::to('dashboard'));
            exit;
        }
    }
}
