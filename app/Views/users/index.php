<?php
$pageTitle = 'User Management';
use App\Helpers\Url;
?>
<div class="page-header reveal">
    <div>
        <h1>User Management</h1>
        <p class="page-subtitle">Create and manage staff accounts</p>
    </div>
    <button type="button" class="btn" id="openAddUser">+ Add User</button>
</div>

<div class="card reveal">
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="badge badge-role"><?= htmlspecialchars($u['role']) ?></span></td>
                    <td>
                        <?php if ($u['is_active']): ?>
                            <span class="badge badge-ok">Active</span>
                        <?php else: ?>
                            <span class="badge badge-expired">Inactive</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions-cell">
                        <button type="button" class="btn btn-sm btn-secondary btn-edit-user"
                                data-id="<?= $u['id'] ?>"
                                data-name="<?= htmlspecialchars($u['name']) ?>"
                                data-email="<?= htmlspecialchars($u['email']) ?>"
                                data-role="<?= htmlspecialchars($u['role']) ?>"
                                data-update-url="<?= Url::to('users/' . $u['id'] . '/update') ?>">Edit</button>
                        <?php if ($u['is_active'] && $u['id'] != $user['id']): ?>
                        <button type="button" class="btn btn-sm btn-danger btn-delete-item"
                                data-url="<?= Url::to('users/' . $u['id'] . '/delete') ?>"
                                data-name="<?= htmlspecialchars($u['name']) ?>">Deactivate</button>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="addUserModal" class="modal-overlay" hidden>
    <div class="modal-content modal-wide">
        <h3>Add User</h3>
        <form method="POST" action="<?= Url::to('users') ?>">
            <div class="form-group">
                <label for="userName">Name</label>
                <input type="text" name="name" id="userName" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="userEmail">Email</label>
                <input type="email" name="email" id="userEmail" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="userPassword">Password</label>
                <input type="password" name="password" id="userPassword" class="form-control" minlength="6" required>
            </div>
            <div class="form-group">
                <label for="userRole">Role</label>
                <select name="role" id="userRole" class="form-control">
                    <option value="staff">Staff</option>
                    <option value="manager">Manager</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <div class="modal-btns">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn">Create User</button>
            </div>
        </form>
    </div>
</div>

<div id="editUserModal" class="modal-overlay" hidden>
    <div class="modal-content modal-wide">
        <h3>Edit User</h3>
        <form method="POST" action="" id="editUserForm">
            <div class="form-group">
                <label for="editUserName">Name</label>
                <input type="text" name="name" id="editUserName" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="editUserEmail">Email</label>
                <input type="email" name="email" id="editUserEmail" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="editUserPassword">New Password (leave blank to keep)</label>
                <input type="password" name="password" id="editUserPassword" class="form-control" minlength="6">
            </div>
            <div class="form-group">
                <label for="editUserRole">Role</label>
                <select name="role" id="editUserRole" class="form-control">
                    <option value="staff">Staff</option>
                    <option value="manager">Manager</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <div class="modal-btns">
                <button type="button" class="btn btn-secondary modal-close">Cancel</button>
                <button type="submit" class="btn">Save Changes</button>
            </div>
        </form>
    </div>
</div>
