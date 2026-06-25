document.documentElement.classList.add('js');

function showToast(message, type = 'success') {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.textContent = message;
    container.appendChild(toast);

    setTimeout(() => toast.remove(), 4000);
}

function openModal(modal) {
    if (!modal) return;
    modal.removeAttribute('hidden');
    modal.classList.add('active');
}

function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('active');
    modal.setAttribute('hidden', '');
}

function closeAllModals() {
    document.querySelectorAll('.modal-overlay.active').forEach(closeModal);
}

function initRevealAnimations() {
    const items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    if (!('IntersectionObserver' in window)) {
        items.forEach(el => el.classList.add('show'));
        return;
    }

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('show');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.08 });

    items.forEach(el => observer.observe(el));
}

initRevealAnimations();

document.addEventListener('DOMContentLoaded', () => {
    // Generic modal close
    document.querySelectorAll('.modal-close').forEach(btn => {
        btn.addEventListener('click', () => closeModal(btn.closest('.modal-overlay')));
    });

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) closeModal(overlay);
        });
    });

    // Delete confirmation
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const deleteModalText = document.getElementById('deleteModalText');

    document.querySelectorAll('.btn-delete-item').forEach(btn => {
        btn.addEventListener('click', () => {
            if (deleteForm) deleteForm.action = btn.dataset.url;
            if (deleteModalText) {
                deleteModalText.textContent = `Are you sure you want to remove "${btn.dataset.name}"?`;
            }
            openModal(deleteModal);
        });
    });

    document.getElementById('cancelDelete')?.addEventListener('click', () => closeModal(deleteModal));

    // Shipment modal
    document.querySelectorAll('.btn-shipment').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('shipmentModal');
            document.getElementById('shipItemId').value = btn.dataset.id;
            document.getElementById('shipItemName').value = btn.dataset.name;
            document.getElementById('shipQuantity').value = '';
            document.getElementById('shipExpiration').value = '';
            document.getElementById('shipNotes').value = '';
            openModal(modal);
        });
    });

    // Deduction modal
    const deductReason = document.getElementById('deductReason');
    const deductQtyHint = document.getElementById('deductQtyHint');

    function updateDeductHint() {
        if (!deductReason || !deductQtyHint) return;
        deductQtyHint.textContent = deductReason.value === 'manual_count'
            ? '(enter new physical count)'
            : '(amount to deduct)';
    }

    deductReason?.addEventListener('change', updateDeductHint);

    document.querySelectorAll('.btn-deduct').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('deductionModal');
            document.getElementById('deductItemId').value = btn.dataset.id;
            document.getElementById('deductItemName').value = btn.dataset.name;
            document.getElementById('deductQuantity').value = '';
            document.getElementById('deductNotes').value = '';
            if (deductReason) deductReason.value = 'consumed';
            updateDeductHint();
            openModal(modal);
        });
    });

    // Edit item modal
    document.querySelectorAll('.btn-edit').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('editItemModal');
            const form = document.getElementById('editItemForm');
            form.action = btn.dataset.updateUrl;
            document.getElementById('editName').value = btn.dataset.name;
            document.getElementById('editCategory').value = btn.dataset.category;
            document.getElementById('editUnit').value = btn.dataset.unit;
            document.getElementById('editMin').value = btn.dataset.min;
            document.getElementById('editCost').value = btn.dataset.cost;
            openModal(modal);
        });
    });

    document.getElementById('openAddItem')?.addEventListener('click', () => {
        openModal(document.getElementById('addItemModal'));
    });

    // User modals
    document.getElementById('openAddUser')?.addEventListener('click', () => {
        openModal(document.getElementById('addUserModal'));
    });

    document.querySelectorAll('.btn-edit-user').forEach(btn => {
        btn.addEventListener('click', () => {
            const modal = document.getElementById('editUserModal');
            const form = document.getElementById('editUserForm');
            form.action = btn.dataset.updateUrl;
            document.getElementById('editUserName').value = btn.dataset.name;
            document.getElementById('editUserEmail').value = btn.dataset.email;
            document.getElementById('editUserRole').value = btn.dataset.role;
            document.getElementById('editUserPassword').value = '';
            openModal(modal);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllModals();
    });
});
