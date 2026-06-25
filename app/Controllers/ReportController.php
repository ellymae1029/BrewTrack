<?php

namespace App\Controllers;

use App\Models\InventoryItem;
use App\Models\WasteRecord;
use Dompdf\Dompdf;
use Dompdf\Options;

class ReportController extends Controller
{
    protected InventoryItem $inventoryModel;

    public function __construct()
    {
        $this->inventoryModel = new InventoryItem();
    }

    public function restock()
    {
        $user = $this->requireRole(['admin', 'manager']);
        $items = $this->inventoryModel->getLowStock();

        if ($this->isApiRequest()) {
            return $this->json(['items' => $items]);
        }

        $this->render('reports/restock', [
            'user' => $user,
            'items' => $items,
        ]);
    }

    public function restockPdf()
    {
        $this->requireRole(['admin', 'manager']);
        $items = $this->inventoryModel->getLowStock();

        $rows = '';
        foreach ($items as $item) {
            $shortage = max(0, (float) $item['minimum_threshold'] - (float) $item['current_quantity']);
            $rows .= '<tr>
                <td>' . htmlspecialchars($item['name']) . '</td>
                <td>' . htmlspecialchars($item['category']) . '</td>
                <td>' . number_format((float) $item['current_quantity'], 2) . ' ' . htmlspecialchars($item['unit']) . '</td>
                <td>' . number_format((float) $item['minimum_threshold'], 2) . '</td>
                <td>' . number_format($shortage, 2) . '</td>
            </tr>';
        }

        if ($rows === '') {
            $rows = '<tr><td colspan="5" style="text-align:center;">All items are above minimum threshold.</td></tr>';
        }

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8">
            <style>
                body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
                h1 { color: #6366f1; font-size: 20px; margin-bottom: 4px; }
                .meta { color: #64748b; margin-bottom: 20px; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
                th { background: #f1f5f9; }
            </style></head><body>
            <h1>BrewTrack Restock Shopping List</h1>
            <p class="meta">Generated ' . date('F j, Y g:i A') . '</p>
            <table>
                <thead>
                    <tr>
                        <th>Item</th>
                        <th>Category</th>
                        <th>Current Qty</th>
                        <th>Min Threshold</th>
                        <th>Shortage</th>
                    </tr>
                </thead>
                <tbody>' . $rows . '</tbody>
            </table>
            </body></html>';

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="brewtrack-restock-' . date('Y-m-d') . '.pdf"');
        echo $dompdf->output();
        exit;
    }

    public function wasteAnalytics()
    {
        $this->requireRole(['admin', 'manager']);
        $period = $_GET['period'] ?? 'month';
        $wasteModel = new WasteRecord();
        $analytics = $wasteModel->getAnalytics($period);

        return $this->json($analytics);
    }
}
