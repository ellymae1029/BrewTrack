<?php

namespace App\Controllers;

use App\Models\User;
use App\Helpers\Validator;
use App\Services\AuditService;

class AuthController extends Controller
{
    protected User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function showLoginForm()
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('dashboard');
        }

        $this->render('login');
    }

    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        Validator::clearErrors();
        Validator::required($email, 'email');
        Validator::required($password, 'password');

        if (Validator::hasErrors()) {
            return $this->render('login', [
                'errors' => Validator::getErrors(),
                'old' => $_POST,
            ]);
        }

        $user = $this->userModel->findByEmail($email);

        if (!$user || !(int) $user['is_active'] || !password_verify($password, $user['password'])) {
            return $this->render('login', [
                'errors' => ['email' => 'Invalid email or password.'],
                'old' => $_POST,
            ]);
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role'] = $user['role'];

        $this->flash('Welcome back, ' . $user['name'] . '!');
        $this->redirect('dashboard');
    }

    public function register()
    {
        $this->requireRole(['admin']);

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'staff';

        Validator::clearErrors();
        Validator::required($name, 'name');
        Validator::required($email, 'email');
        Validator::required($password, 'password');
        Validator::min($password, 6, 'password');

        if (!in_array($role, ['admin', 'manager', 'staff'], true)) {
            $this->flash('Invalid role.', 'error');
            return $this->redirect('users');
        }

        if ($this->userModel->findByEmail($email)) {
            if ($this->isApiRequest()) {
                return $this->json(['errors' => ['email' => 'Email already in use.']], 422);
            }
            $this->flash('Email already in use.', 'error');
            return $this->redirect('users');
        }

        if (Validator::hasErrors()) {
            if ($this->isApiRequest()) {
                return $this->json(['errors' => Validator::getErrors()], 422);
            }
            $this->flash('Could not create account.', 'error');
            return $this->redirect('users');
        }

        $id = $this->userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);

        AuditService::log('created', 'users', $id, "Created user {$email} ({$role})");

        if ($this->isApiRequest()) {
            return $this->json(['message' => 'User created', 'id' => $id], 201);
        }

        $this->flash('User account created.');
        $this->redirect('users');
    }

    public function logout()
    {
        session_destroy();
        session_start();
        $this->redirect('login');
    }
}
