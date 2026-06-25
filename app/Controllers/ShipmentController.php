<?php

namespace App\Controllers;

use App\Models\InventoryItem;
use App\Models\StockLog;
use App\Helpers\Validator;
use App\Services\AuditService;

class ShipmentController extends Controller
{
    protected StockLog $stockLogModel;
    protected InventoryItem $inventoryModel;

    public function __construct()
    {
        $this->stockLogModel = new StockLog();
        $this->inventoryModel = new InventoryItem();
    }

    public function index()
    {
        $user = $this->requireAuth();

        if ($this->isApiRequest()) {
            return $this->json(['shipments' => $this->stockLogModel->all()]);
        }

        $this->render('shipments/index', [
            'user' => $user,
            'shipments' => $this->stockLogModel->all(),
        ]);
    }

    public function store()
    {
        $user = $this->requireAuth();

        $itemId = (int) ($_POST['item_id'] ?? 0);
        $quantity = (float) ($_POST['quantity'] ?? 0);
        $expiration = $_POST['expiration_date'] ?? '';
        $notes = trim($_POST['notes'] ?? '');

        Validator::clearErrors();
        Validator::required($itemId, 'item');
        Validator::required($quantity, 'quantity');
        Validator::required($expiration, 'expiration_date');

        $item = $this->inventoryModel->find($itemId);
        if (!$item) {
            $this->flash('Item not found.', 'error');
            return $this->redirect('inventory');
        }

        if (Validator::hasErrors() || $quantity <= 0) {
            $this->flash('Invalid shipment data.', 'error');
            return $this->redirect('inventory');
        }

        $logId = $this->stockLogModel->create([
            'item_id' => $itemId,
            'quantity_added' => $quantity,
            'expiration_date' => $expiration,
            'notes' => $notes ?: null,
            'logged_by' => $user['id'],
        ]);

        $this->inventoryModel->adjustQuantity($itemId, $quantity);

        AuditService::log(
            'logged_shipment',
            'stock_logs',
            $logId,
            "Added {$quantity} {$item['unit']} of {$item['name']}, expires {$expiration}"
        );

        $updated = $this->inventoryModel->find($itemId);
        if ($updated && $updated['is_low']) {
            $this->flash("Shipment logged. Note: {$item['name']} is still below minimum threshold.");
        } else {
            $this->flash('Shipment logged successfully.');
        }

        $this->redirect('inventory');
    }
}
