<?php

namespace App\Controllers;

use App\Models\User;
use App\Helpers\Validator;
use App\Services\AuditService;

class UserController extends Controller
{
    protected User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        $user = $this->requireRole(['admin']);

        $this->render('users/index', [
            'user' => $user,
            'users' => $this->userModel->all(),
        ]);
    }

    public function store()
    {
        $currentUser = $this->requireRole(['admin']);

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'staff';

        Validator::clearErrors();
        Validator::required($name, 'name');
        Validator::required($email, 'email');
        Validator::required($password, 'password');
        Validator::min($password, 6, 'password');

        if ($this->userModel->findByEmail($email)) {
            $this->flash('Email already in use.', 'error');
            return $this->redirect('users');
        }

        if (Validator::hasErrors()) {
            $this->flash('Please fix form errors.', 'error');
            return $this->redirect('users');
        }

        $id = $this->userModel->create([
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $role,
        ]);

        AuditService::log('created', 'users', $id, "Admin {$currentUser['email']} created user {$email}");

        $this->flash('User created successfully.');
        $this->redirect('users');
    }

    public function update($id)
    {
        $currentUser = $this->requireRole(['admin']);
        $id = (int) $id;

        $existing = $this->userModel->find($id);
        if (!$existing) {
            $this->flash('User not found.', 'error');
            return $this->redirect('users');
        }

        $data = [
            'name' => trim($_POST['name'] ?? $existing['name']),
            'email' => trim($_POST['email'] ?? $existing['email']),
            'role' => $_POST['role'] ?? $existing['role'],
        ];

        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);
        AuditService::log('updated', 'users', $id, "Updated user {$data['email']}");

        $this->flash('User updated.');
        $this->redirect('users');
    }

    public function destroy($id)
    {
        $currentUser = $this->requireRole(['admin']);
        $id = (int) $id;

        if ($id === (int) $currentUser['id']) {
            $this->flash('You cannot deactivate your own account.', 'error');
            return $this->redirect('users');
        }

        $existing = $this->userModel->find($id);
        if (!$existing) {
            $this->flash('User not found.', 'error');
            return $this->redirect('users');
        }

        $this->userModel->deactivate($id);
        AuditService::log('deleted', 'users', $id, "Deactivated user {$existing['email']}");

        $this->flash('User deactivated.');
        $this->redirect('users');
    }
}
