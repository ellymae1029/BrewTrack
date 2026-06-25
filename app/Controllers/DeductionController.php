<?php

namespace App\Controllers;

use App\Models\InventoryItem;
use App\Models\StockDeduction;
use App\Models\WasteRecord;
use App\Helpers\Validator;
use App\Services\AuditService;

class DeductionController extends Controller
{
    protected StockDeduction $deductionModel;
    protected InventoryItem $inventoryModel;
    protected WasteRecord $wasteModel;

    public function __construct()
    {
        $this->deductionModel = new StockDeduction();
        $this->inventoryModel = new InventoryItem();
        $this->wasteModel = new WasteRecord();
    }

    public function index()
    {
        $user = $this->requireAuth();

        if ($this->isApiRequest()) {
            return $this->json(['deductions' => $this->deductionModel->all()]);
        }

        $this->render('deductions/index', [
            'user' => $user,
            'deductions' => $this->deductionModel->all(),
        ]);
    }

    public function store()
    {
        $user = $this->requireAuth();

        $itemId = (int) ($_POST['item_id'] ?? 0);
        $quantity = (float) ($_POST['quantity'] ?? 0);
        $reason = $_POST['reason'] ?? 'consumed';
        $notes = trim($_POST['notes'] ?? '');

        Validator::clearErrors();
        Validator::required($itemId, 'item');
        Validator::required($quantity, 'quantity');

        $validReasons = ['consumed', 'manual_count', 'waste', 'damaged'];
        if (!in_array($reason, $validReasons, true)) {
            $reason = 'consumed';
        }

        $item = $this->inventoryModel->find($itemId);
        if (!$item) {
            $this->flash('Item not found.', 'error');
            return $this->redirect('inventory');
        }

        if ($quantity <= 0) {
            $this->flash('Quantity must be greater than zero.', 'error');
            return $this->redirect('inventory');
        }

        if ($reason === 'manual_count') {
            $newCount = $quantity;
            $oldCount = (float) $item['current_quantity'];
            $this->inventoryModel->setQuantity($itemId, $newCount);
            $quantity = abs($oldCount - $newCount);

            if ($quantity == 0) {
                $this->flash('Physical count matches system quantity — no adjustment needed.');
                return $this->redirect('inventory');
            }
        } else {
            if ($quantity > (float) $item['current_quantity']) {
                $this->flash('Cannot deduct more than current stock.', 'error');
                return $this->redirect('inventory');
            }
            $this->inventoryModel->adjustQuantity($itemId, -$quantity);
        }

        $deductionId = $this->deductionModel->create([
            'item_id' => $itemId,
            'quantity_deducted' => $quantity,
            'reason' => $reason,
            'notes' => $notes ?: null,
            'deducted_by' => $user['id'],
        ]);

        AuditService::log(
            'deducted',
            'stock_deductions',
            $deductionId,
            "Deducted {$quantity} {$item['unit']} of {$item['name']} ({$reason})"
        );

        if (in_array($reason, ['waste', 'damaged'], true)) {
            $expiry = (new \App\Models\StockLog())->nearestExpiry($itemId);
            $this->wasteModel->create([
                'item_id' => $itemId,
                'quantity_wasted' => $quantity,
                'unit_cost' => (float) $item['unit_cost'],
                'expiration_date' => $expiry,
                'recorded_by' => $user['id'],
            ]);
        }

        $updated = $this->inventoryModel->find($itemId);
        if ($updated && $updated['is_low']) {
            $this->flash("Stock updated. {$item['name']} is now LOW — below minimum threshold.", 'error');
        } else {
            $this->flash('Stock deduction recorded.');
        }

        $this->redirect('inventory');
    }
}
