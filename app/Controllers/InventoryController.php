<?php

namespace App\Controllers;

use App\Models\InventoryItem;
use App\Helpers\Validator;
use App\Services\AuditService;

class InventoryController extends Controller
{
    protected InventoryItem $inventoryModel;

    public function __construct()
    {
        $this->inventoryModel = new InventoryItem();
    }

    public function index()
    {
        $user = $this->requireAuth();
        $query = trim($_GET['q'] ?? '');
        $category = trim($_GET['category'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $items = $this->inventoryModel->search(
            $query ?: null,
            $category ?: null,
            $status ?: null
        );

        if ($this->isApiRequest()) {
            return $this->json(['items' => $items]);
        }

        $this->render('inventory/index', [
            'user' => $user,
            'items' => $items,
            'categories' => $this->inventoryModel->getCategories(),
            'filters' => compact('query', 'category', 'status'),
        ]);
    }

    public function store()
    {
        $user = $this->requireAuth();

        $name = trim($_POST['name'] ?? '');
        $category = trim($_POST['category'] ?? 'General');
        $unit = trim($_POST['unit'] ?? 'pcs');
        $minimum = (float) ($_POST['minimum_threshold'] ?? 0);
        $unitCost = (float) ($_POST['unit_cost'] ?? 0);
        $quantity = (float) ($_POST['current_quantity'] ?? 0);

        Validator::clearErrors();
        Validator::required($name, 'name');
        Validator::required($unit, 'unit');

        if (Validator::hasErrors()) {
            $this->flash('Please fill in required fields.', 'error');
            return $this->redirect('inventory');
        }

        $id = $this->inventoryModel->create([
            'name' => $name,
            'category' => $category,
            'unit' => $unit,
            'current_quantity' => $quantity,
            'minimum_threshold' => $minimum,
            'unit_cost' => $unitCost,
            'created_by' => $user['id'],
        ]);

        AuditService::log('created', 'inventory_items', $id, "Created item {$name}");

        $this->flash('Inventory item added.');
        $this->redirect('inventory');
    }

    public function update($id)
    {
        $user = $this->requireAuth();
        $id = (int) $id;

        $existing = $this->inventoryModel->find($id);
        if (!$existing) {
            $this->flash('Item not found.', 'error');
            return $this->redirect('inventory');
        }

        $data = [
            'name' => trim($_POST['name'] ?? $existing['name']),
            'category' => trim($_POST['category'] ?? $existing['category']),
            'unit' => trim($_POST['unit'] ?? $existing['unit']),
            'minimum_threshold' => (float) ($_POST['minimum_threshold'] ?? $existing['minimum_threshold']),
            'unit_cost' => (float) ($_POST['unit_cost'] ?? $existing['unit_cost']),
        ];

        if (isset($_POST['current_quantity']) && in_array($user['role'], ['admin', 'staff'], true)) {
            $data['current_quantity'] = (float) $_POST['current_quantity'];
        }

        $this->inventoryModel->update($id, $data);
        AuditService::log('updated', 'inventory_items', $id, "Updated item {$data['name']}");

        $this->flash('Item updated.');
        $this->redirect('inventory');
    }

    public function destroy($id)
    {
        $user = $this->requireRole(['admin', 'staff']);
        $id = (int) $id;

        $existing = $this->inventoryModel->find($id);
        if (!$existing) {
            $this->flash('Item not found.', 'error');
            return $this->redirect('inventory');
        }

        if ($user['role'] === 'admin' && !empty($_POST['permanent'])) {
            $this->inventoryModel->delete($id);
            AuditService::log('deleted', 'inventory_items', $id, "Permanently deleted {$existing['name']}");
            $this->flash('Item permanently deleted.');
        } else {
            $this->inventoryModel->archive($id);
            AuditService::log('deleted', 'inventory_items', $id, "Archived item {$existing['name']}");
            $this->flash('Item archived.');
        }

        $this->redirect('inventory');
    }
}
