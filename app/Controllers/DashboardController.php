<?php

namespace App\Controllers;

use App\Models\InventoryItem;
use App\Models\WasteRecord;

class DashboardController extends Controller
{
    public function index()
    {
        $user = $this->requireAuth();
        $inventoryModel = new InventoryItem();
        $items = $inventoryModel->all();
        $lowStock = $inventoryModel->getLowStock();

        $wasteAnalytics = null;
        if (in_array($user['role'], ['admin', 'manager'], true)) {
            $wasteModel = new WasteRecord();
            $wasteAnalytics = $wasteModel->getAnalytics('month');
        }

        $this->render('dashboard', [
            'user' => $user,
            'items' => $items,
            'lowStock' => $lowStock,
            'wasteAnalytics' => $wasteAnalytics,
        ]);
    }
}
