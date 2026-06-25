<?php

namespace App\Models;

class InventoryItem extends Model
{
    public function all(bool $includeArchived = false): array
    {
        $sql = 'SELECT i.*, u.name AS creator_name
                FROM inventory_items i
                LEFT JOIN users u ON u.id = i.created_by';

        if (!$includeArchived) {
            $sql .= ' WHERE i.is_archived = 0';
        }

        $sql .= ' ORDER BY i.name ASC';

        $items = $this->db->query($sql)->fetchAll();

        foreach ($items as &$item) {
            $item = $this->enrichItem($item);
        }

        return $items;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT i.*, u.name AS creator_name
             FROM inventory_items i
             LEFT JOIN users u ON u.id = i.created_by
             WHERE i.id = ?'
        );
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        return $row ? $this->enrichItem($row) : null;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO inventory_items
             (name, category, unit, current_quantity, minimum_threshold, unit_cost, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['name'],
            $data['category'],
            $data['unit'],
            $data['current_quantity'] ?? 0,
            $data['minimum_threshold'],
            $data['unit_cost'] ?? 0,
            $data['created_by'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [];
        $values = [];

        foreach (['name', 'category', 'unit', 'current_quantity', 'minimum_threshold', 'unit_cost', 'is_archived'] as $field) {
            if (array_key_exists($field, $data)) {
                $fields[] = "{$field} = ?";
                $values[] = $data[$field];
            }
        }

        if ($fields === []) {
            return false;
        }

        $values[] = $id;
        $stmt = $this->db->prepare('UPDATE inventory_items SET ' . implode(', ', $fields) . ' WHERE id = ?');

        return $stmt->execute($values);
    }

    public function adjustQuantity(int $id, float $delta): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE inventory_items SET current_quantity = GREATEST(0, current_quantity + ?) WHERE id = ?'
        );

        return $stmt->execute([$delta, $id]);
    }

    public function setQuantity(int $id, float $quantity): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE inventory_items SET current_quantity = GREATEST(0, ?) WHERE id = ?'
        );

        return $stmt->execute([$quantity, $id]);
    }

    public function archive(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE inventory_items SET is_archived = 1 WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM inventory_items WHERE id = ?');
        return $stmt->execute([$id]);
    }

    public function getLowStock(): array
    {
        $stmt = $this->db->query(
            'SELECT *, (minimum_threshold - current_quantity) AS shortage
             FROM inventory_items
             WHERE is_archived = 0 AND current_quantity < minimum_threshold
             ORDER BY shortage DESC'
        );

        $items = $stmt->fetchAll();

        foreach ($items as &$item) {
            $item = $this->enrichItem($item);
        }

        return $items;
    }

    public function search(?string $query = null, ?string $category = null, ?string $status = null): array
    {
        $sql = 'SELECT i.*, u.name AS creator_name
                FROM inventory_items i
                LEFT JOIN users u ON u.id = i.created_by
                WHERE i.is_archived = 0';
        $params = [];

        if ($query) {
            $sql .= ' AND (i.name LIKE ? OR i.category LIKE ?)';
            $params[] = '%' . $query . '%';
            $params[] = '%' . $query . '%';
        }

        if ($category) {
            $sql .= ' AND i.category = ?';
            $params[] = $category;
        }

        $sql .= ' ORDER BY i.name ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $items = $stmt->fetchAll();

        foreach ($items as &$item) {
            $item = $this->enrichItem($item);
        }

        if ($status) {
            $items = array_values(array_filter($items, fn($item) => $item['status'] === $status));
        }

        return $items;
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query(
            'SELECT DISTINCT category FROM inventory_items WHERE is_archived = 0 ORDER BY category'
        );

        return array_column($stmt->fetchAll(), 'category');
    }

    protected function enrichItem(array $item): array
    {
        $item['days_until_expiry'] = $this->getDaysUntilExpiry((int) $item['id']);
        $item['is_low'] = (float) $item['current_quantity'] < (float) $item['minimum_threshold'];
        $item['status'] = $this->resolveStatus($item);

        return $item;
    }

    public function getDaysUntilExpiry(int $itemId): ?int
    {
        $stmt = $this->db->prepare(
            'SELECT MIN(DATEDIFF(expiration_date, CURDATE())) AS days
             FROM stock_logs
             WHERE item_id = ? AND expiration_date >= CURDATE()'
        );
        $stmt->execute([$itemId]);
        $row = $stmt->fetch();

        if ($row === false || $row['days'] === null) {
            $stmt = $this->db->prepare(
                'SELECT MIN(DATEDIFF(expiration_date, CURDATE())) AS days
                 FROM stock_logs WHERE item_id = ?'
            );
            $stmt->execute([$itemId]);
            $row = $stmt->fetch();
        }

        return $row && $row['days'] !== null ? (int) $row['days'] : null;
    }

    protected function resolveStatus(array $item): string
    {
        $days = $item['days_until_expiry'] ?? null;

        if ($days !== null && $days < 0) {
            return 'EXPIRED';
        }

        if ((float) $item['current_quantity'] < (float) $item['minimum_threshold']) {
            return 'LOW';
        }

        return 'OK';
    }
}
