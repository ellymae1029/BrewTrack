<?php

namespace App\Models;

class StockDeduction extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT sd.*, i.name AS item_name, i.unit, u.name AS deducted_by_name
             FROM stock_deductions sd
             JOIN inventory_items i ON i.id = sd.item_id
             LEFT JOIN users u ON u.id = sd.deducted_by
             ORDER BY sd.deducted_at DESC'
        );

        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO stock_deductions (item_id, quantity_deducted, reason, notes, deducted_by)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['item_id'],
            $data['quantity_deducted'],
            $data['reason'],
            $data['notes'] ?? null,
            $data['deducted_by'],
        ]);

        return (int) $this->db->lastInsertId();
    }
}
