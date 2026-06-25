<?php
namespace App\Controllers;

use App\Helpers\Url;

abstract class Controller
{
    protected function render(string $viewName, array $data = []): void
    {
        extract($data);

        ob_start();
        include __DIR__ . "/../Views/{$viewName}.php";
        $content = ob_get_clean();

        include __DIR__ . "/../Views/layouts/main.php";
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . Url::to($path));
        exit;
    }

    protected function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function flash(string $message, string $type = 'success'): void
    {
        $_SESSION['flash'] = $message;
        $_SESSION['flash_type'] = $type;
    }

    protected function requireAuth(): array
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('login');
        }

        return [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'] ?? '',
            'email' => $_SESSION['user_email'] ?? '',
            'role' => $_SESSION['user_role'] ?? 'staff',
        ];
    }

    protected function requireRole(array $roles): array
    {
        $user = $this->requireAuth();

        if (!in_array($user['role'], $roles, true)) {
            http_response_code(403);
            $this->flash('You do not have permission to access this page.', 'error');
            $this->redirect('dashboard');
        }

        return $user;
    }

    protected function isApiRequest(): bool
    {
        $accept = $_SERVER['HTTP_ACCEPT'] ?? '';
        return str_contains($accept, 'application/json')
            || str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'application/json');
    }
}
