<?php

namespace App\Models;

class WasteRecord extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query(
            'SELECT w.*, i.name AS item_name, i.category, i.unit, u.name AS recorded_by_name
             FROM waste_records w
             JOIN inventory_items i ON i.id = w.item_id
             LEFT JOIN users u ON u.id = w.recorded_by
             ORDER BY w.recorded_at DESC'
        );

        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $totalCost = (float) $data['quantity_wasted'] * (float) $data['unit_cost'];

        $stmt = $this->db->prepare(
            'INSERT INTO waste_records
             (item_id, quantity_wasted, unit_cost, total_cost_lost, expiration_date, recorded_by)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['item_id'],
            $data['quantity_wasted'],
            $data['unit_cost'],
            $totalCost,
            $data['expiration_date'] ?? null,
            $data['recorded_by'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getAnalytics(string $period = 'month'): array
    {
        $groupFormat = $period === 'week' ? '%Y-%u' : '%Y-%m';
        $labelFormat = $period === 'week' ? 'Week %u, %Y' : '%M %Y';

        $stmt = $this->db->prepare(
            "SELECT DATE_FORMAT(recorded_at, ?) AS period_key,
                    SUM(total_cost_lost) AS total_cost
             FROM waste_records
             GROUP BY period_key
             ORDER BY period_key ASC
             LIMIT 12"
        );
        $stmt->execute([$groupFormat]);
        $overTime = $stmt->fetchAll();

        $stmt = $this->db->query(
            'SELECT i.category, SUM(w.total_cost_lost) AS total_cost
             FROM waste_records w
             JOIN inventory_items i ON i.id = w.item_id
             GROUP BY i.category
             ORDER BY total_cost DESC'
        );
        $byCategory = $stmt->fetchAll();

        $stmt = $this->db->query(
            'SELECT i.name AS item_name, SUM(w.total_cost_lost) AS total_cost, SUM(w.quantity_wasted) AS total_qty
             FROM waste_records w
             JOIN inventory_items i ON i.id = w.item_id
             GROUP BY w.item_id, i.name
             ORDER BY total_cost DESC
             LIMIT 5'
        );
        $topItems = $stmt->fetchAll();

        $stmt = $this->db->query(
            "SELECT COALESCE(SUM(total_cost_lost), 0) AS total
             FROM waste_records
             WHERE MONTH(recorded_at) = MONTH(CURDATE()) AND YEAR(recorded_at) = YEAR(CURDATE())"
        );
        $monthTotal = (float) $stmt->fetch()['total'];

        $mostWasted = $topItems[0] ?? null;

        return [
            'over_time' => $overTime,
            'by_category' => $byCategory,
            'top_items' => $topItems,
            'month_total' => $monthTotal,
            'most_wasted_item' => $mostWasted['item_name'] ?? 'N/A',
            'most_wasted_cost' => $mostWasted['total_cost'] ?? 0,
            'period' => $period,
        ];
    }
}
