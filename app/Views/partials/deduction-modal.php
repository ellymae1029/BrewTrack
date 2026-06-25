<?php use App\Helpers\Url; ?>
<div id="deductionModal" class="modal-overlay" hidden>
    <div class="modal-content modal-wide">
        <h3>Deduct Stock</h3>
        <form method="POST" action="<?= Url::to('deductions') ?>" id="deductionForm">
            <input type="hidden" name="item_id" id="deductItemId">
            <div class="form-group">
                <label>Item</label>
                <input type="text" id="deductItemName" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label for="deductQuantity">Quantity <span id="deductQtyHint"></span></label>
                <input type="number" step="0.01" min="0" name="quantity" id="deductQuantity" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="deductReason">Reason</label>
                <select name="reason" id="deductReason" class="form-control">
                    <option value="consumed">Consumed during shift</option>
                    <option value="manual_count">Manual physical count (enter new total)</option>
                    <option value="waste">Waste / expired</option>
                    <option value="damaged">Damaged</option>
                </select>
            </div>
            <div class="form-group">
                <label for="deductNotes">Notes (optional)</label>
                <textarea name="notes" id="deductNotes" class="form-control" rows="2"></textarea>
            </div>
            <div class="modal-btns">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn btn-danger">Record Deduction</button>
            </div>
        </form>
    </div>
</div>
