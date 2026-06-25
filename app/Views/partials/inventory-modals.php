<?php use App\Helpers\Url; ?>
<div id="editItemModal" class="modal-overlay" hidden>
    <div class="modal-content modal-wide">
        <h3>Edit Item</h3>
        <form method="POST" action="" id="editItemForm">
            <div class="form-group">
                <label for="editName">Item Name</label>
                <input type="text" name="name" id="editName" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="editCategory">Category</label>
                    <input type="text" name="category" id="editCategory" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editUnit">Unit</label>
                    <input type="text" name="unit" id="editUnit" class="form-control" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="editMin">Min Threshold</label>
                    <input type="number" step="0.01" min="0" name="minimum_threshold" id="editMin" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="editCost">Unit Cost (₱)</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" id="editCost" class="form-control">
                </div>
            </div>
            <div class="modal-btns">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<div id="addItemModal" class="modal-overlay" hidden>
    <div class="modal-content modal-wide">
        <h3>Add Inventory Item</h3>
        <form method="POST" action="<?= Url::to('inventory') ?>">
            <div class="form-group">
                <label for="addName">Item Name</label>
                <input type="text" name="name" id="addName" class="form-control" required>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="addCategory">Category</label>
                    <input type="text" name="category" id="addCategory" class="form-control" value="General" required>
                </div>
                <div class="form-group">
                    <label for="addUnit">Unit</label>
                    <select name="unit" id="addUnit" class="form-control">
                        <option value="kg">kg</option>
                        <option value="L">L</option>
                        <option value="pcs" selected>pcs</option>
                        <option value="g">g</option>
                        <option value="ml">ml</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="addQty">Starting Quantity</label>
                    <input type="number" step="0.01" min="0" name="current_quantity" id="addQty" class="form-control" value="0">
                </div>
                <div class="form-group">
                    <label for="addMin">Min Threshold</label>
                    <input type="number" step="0.01" min="0" name="minimum_threshold" id="addMin" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="addCost">Unit Cost (₱)</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" id="addCost" class="form-control" value="0">
                </div>
            </div>
            <div class="modal-btns">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn">Add Item</button>
            </div>
        </form>
    </div>
</div>
