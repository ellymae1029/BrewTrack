<?php

namespace App\Controllers;

use App\Models\AuditLog;
use App\Models\User;

class AuditController extends Controller
{
    protected AuditLog $auditModel;

    public function __construct()
    {
        $this->auditModel = new AuditLog();
    }

    public function index()
    {
        $user = $this->requireRole(['admin']);

        $userId = !empty($_GET['user_id']) ? (int) $_GET['user_id'] : null;
        $action = trim($_GET['action'] ?? '') ?: null;
        $dateFrom = trim($_GET['date_from'] ?? '') ?: null;
        $dateTo = trim($_GET['date_to'] ?? '') ?: null;

        $logs = $this->auditModel->search($userId, $action, $dateFrom, $dateTo);

        if ($this->isApiRequest()) {
            return $this->json(['logs' => $logs]);
        }

        $userModel = new User();

        $this->render('audit/index', [
            'user' => $user,
            'logs' => $logs,
            'users' => $userModel->all(),
            'filters' => [
                'user_id' => $userId,
                'action' => $action,
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ],
        ]);
    }
}
