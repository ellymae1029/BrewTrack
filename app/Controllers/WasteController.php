<?php

namespace App\Controllers;

use App\Models\InventoryItem;
use App\Models\StockLog;
use App\Models\WasteRecord;
use App\Helpers\Validator;
use App\Services\AuditService;

class WasteController extends Controller
{
    protected WasteRecord $wasteModel;
    protected InventoryItem $inventoryModel;

    public function __construct()
    {
        $this->wasteModel = new WasteRecord();
        $this->inventoryModel = new InventoryItem();
    }

    public function index()
    {
        $user = $this->requireRole(['admin', 'manager']);

        if ($this->isApiRequest()) {
            return $this->json(['waste' => $this->wasteModel->all()]);
        }

        $period = $_GET['period'] ?? 'month';
        $analytics = $this->wasteModel->getAnalytics($period);

        $this->render('reports/waste-analytics', [
            'user' => $user,
            'records' => $this->wasteModel->all(),
            'analytics' => $analytics,
            'period' => $period,
        ]);
    }

    public function store()
    {
        $user = $this->requireAuth();

        $itemId = (int) ($_POST['item_id'] ?? 0);
        $quantity = (float) ($_POST['quantity'] ?? 0);
        $expiration = $_POST['expiration_date'] ?? null;
        $notes = trim($_POST['notes'] ?? '');

        $item = $this->inventoryModel->find($itemId);
        if (!$item) {
            $this->flash('Item not found.', 'error');
            return $this->redirect('inventory');
        }

        if ($quantity <= 0 || $quantity > (float) $item['current_quantity']) {
            $this->flash('Invalid waste quantity.', 'error');
            return $this->redirect('inventory');
        }

        if (!$expiration) {
            $expiration = (new StockLog())->nearestExpiry($itemId);
        }

        $wasteId = $this->wasteModel->create([
            'item_id' => $itemId,
            'quantity_wasted' => $quantity,
            'unit_cost' => (float) $item['unit_cost'],
            'expiration_date' => $expiration,
            'recorded_by' => $user['id'],
        ]);

        $this->inventoryModel->adjustQuantity($itemId, -$quantity);

        AuditService::log(
            'created',
            'waste_records',
            $wasteId,
            "Logged waste: {$quantity} {$item['unit']} of {$item['name']}"
        );

        $this->flash('Waste record saved.');
        $this->redirect('inventory');
    }
}
