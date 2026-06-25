<?php

namespace App\Models;

class StockLog extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT sl.*, i.name AS item_name, i.unit, u.name AS logged_by_name
             FROM stock_logs sl
             JOIN inventory_items i ON i.id = sl.item_id
             LEFT JOIN users u ON u.id = sl.logged_by
             ORDER BY sl.logged_at DESC'
        );

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM stock_logs WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO stock_logs (item_id, quantity_added, expiration_date, notes, logged_by)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['item_id'],
            $data['quantity_added'],
            $data['expiration_date'],
            $data['notes'] ?? null,
            $data['logged_by'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function nearestExpiry(int $itemId): ?string
    {
        $stmt = $this->db->prepare(
            'SELECT expiration_date FROM stock_logs
             WHERE item_id = ? AND expiration_date >= CURDATE()
             ORDER BY expiration_date ASC LIMIT 1'
        );
        $stmt->execute([$itemId]);
        $row = $stmt->fetch();

        return $row['expiration_date'] ?? null;
    }
}
