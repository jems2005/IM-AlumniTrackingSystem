<?php
/**
 * Users Management Page
 */

require_once 'classes/User.php';
require_once 'classes/School.php';

$user_class = new User();
$school = new School();
$action = $_GET['action'] ?? 'list';
$message = '';
$messageType = '';

requireAdmin();

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'update') {
        try {
            $userId = (int)$_POST['user_id'];
            $data = [
                'username' => sanitize($_POST['username']),
                'email' => sanitize($_POST['email']),
                'role' => sanitize($_POST['role'])
            ];

            if (!isValidEmail($data['email'])) {
                throw new Exception('Invalid email format.');
            }

            $user_class->update($userId, $data);
            $message = 'User updated successfully!';
            $messageType = 'success';
            $action = 'list';
        } catch (Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

// Handle DELETE
if (isset($_GET['delete'])) {
    try {
        $user_class->delete((int)$_GET['delete']);
        $message = 'User deleted successfully!';
        $messageType = 'success';
        $action = 'list';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

$schools = $school->getAll(999);
?>

<h1 class="page-title"><i class="bi bi-shield-lock"></i> Users Management</h1>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
    <!-- List View -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">System Users</h5>
        </div>
        <div class="card-body">
            <?php
                $users = $user_class->getAll();
            ?>

            <?php if ($users): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>School</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $usr): ?>
                                <tr>
                                    <td><?php echo $usr['user_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($usr['username']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($usr['email']); ?></td>
                                    <td>
                                        <span class="badge <?php echo ($usr['role'] === 'admin') ? 'badge-admin' : 'badge-school-admin'; ?>">
                                            <?php echo ucfirst(str_replace('_', ' ', $usr['role'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo htmlspecialchars($usr['school_name'] ?? 'N/A'); ?></td>
                                    <td>
                                        <a href="index.php?page=users&action=edit&id=<?php echo $usr['user_id']; ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <?php if ($usr['user_id'] !== $_SESSION['user_id']): ?>
                                            <a href="index.php?page=users&delete=<?php echo $usr['user_id']; ?>" 
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure?');">
                                                <i class="bi bi-trash"></i> Delete
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">No users found.</div>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'edit'): ?>
    <!-- Edit Form -->
    <?php
        $userId = (int)$_GET['id'];
        $usr = $user_class->getById($userId);

        if (!$usr) {
            echo '<div class="alert alert-danger">User not found.</div>';
        } else {
    ?>
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h5 class="mb-0">Edit User</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=users&action=update">
                <input type="hidden" name="user_id" value="<?php echo $usr['user_id']; ?>">

                <div class="mb-3">
                    <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="username" name="username" 
                           value="<?php echo htmlspecialchars($usr['username']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?php echo htmlspecialchars($usr['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">Role <span class="text-danger">*</span></label>
                    <select class="form-select" id="role" name="role" required>
                        <option value="admin" <?php echo ($usr['role'] === 'admin') ? 'selected' : ''; ?>>Admin</option>
                        <option value="school_admin" <?php echo ($usr['role'] === 'school_admin') ? 'selected' : ''; ?>>School Admin</option>
                    </select>
                </div>

                <div class="alert alert-info">
                    <small>User ID: <?php echo $usr['user_id']; ?> | Created At: <?php echo formatDateTime($usr['created_at']); ?></small>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update User
                    </button>
                    <a href="index.php?page=users" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>

<?php endif; ?>
