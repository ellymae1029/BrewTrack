<?php

namespace App\Models;

class AuditLog extends Model
{
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO audit_logs (user_id, action, target_table, target_id, details)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['user_id'],
            $data['action'],
            $data['target_table'],
            $data['target_id'] ?? null,
            $data['details'] ?? null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function search(?int $userId = null, ?string $action = null, ?string $dateFrom = null, ?string $dateTo = null): array
    {
        $sql = 'SELECT a.*, u.name AS user_name, u.email AS user_email
                FROM audit_logs a
                LEFT JOIN users u ON u.id = a.user_id
                WHERE 1=1';
        $params = [];

        if ($userId) {
            $sql .= ' AND a.user_id = ?';
            $params[] = $userId;
        }

        if ($action) {
            $sql .= ' AND a.action = ?';
            $params[] = $action;
        }

        if ($dateFrom) {
            $sql .= ' AND DATE(a.timestamp) >= ?';
            $params[] = $dateFrom;
        }

        if ($dateTo) {
            $sql .= ' AND DATE(a.timestamp) <= ?';
            $params[] = $dateTo;
        }

        $sql .= ' ORDER BY a.timestamp DESC LIMIT 500';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
