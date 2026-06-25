<?php use App\Helpers\Url; ?>
<div id="shipmentModal" class="modal-overlay" hidden>
    <div class="modal-content modal-wide">
        <h3>Log Shipment</h3>
        <form method="POST" action="<?= Url::to('shipments') ?>" id="shipmentForm">
            <input type="hidden" name="item_id" id="shipItemId">
            <div class="form-group">
                <label>Item</label>
                <input type="text" id="shipItemName" class="form-control" readonly>
            </div>
            <div class="form-group">
                <label for="shipQuantity">Quantity Added</label>
                <input type="number" step="0.01" min="0.01" name="quantity" id="shipQuantity" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="shipExpiration">Expiration Date</label>
                <input type="date" name="expiration_date" id="shipExpiration" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="shipNotes">Notes (optional)</label>
                <textarea name="notes" id="shipNotes" class="form-control" rows="2"></textarea>
            </div>
            <div class="modal-btns">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn">Log Shipment</button>
            </div>
        </form>
    </div>
</div>
