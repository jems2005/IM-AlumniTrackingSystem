<?php
/**
 * Schools Management Page - CRUD Operations
 */

require_once 'classes/School.php';

$school = new School();
$action = $_GET['action'] ?? 'list';
$message = '';
$messageType = '';

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        try {
            $data = [
                'school_name' => sanitize($_POST['school_name']),
                'school_email' => sanitize($_POST['school_email']),
                'school_phone' => sanitize($_POST['school_phone'])
            ];

            if (!isValidEmail($data['school_email'])) {
                throw new Exception('Invalid email format.');
            }

            $school->create($data);
            $message = 'School created successfully!';
            $messageType = 'success';
            $action = 'list';
        } catch (Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    } elseif ($action === 'update') {
        try {
            $schoolId = (int)$_POST['school_id'];
            $data = [
                'school_name' => sanitize($_POST['school_name']),
                'school_email' => sanitize($_POST['school_email']),
                'school_phone' => sanitize($_POST['school_phone'])
            ];

            if (!isValidEmail($data['school_email'])) {
                throw new Exception('Invalid email format.');
            }

            $school->update($schoolId, $data);
            $message = 'School updated successfully!';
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
        $school->delete((int)$_GET['delete']);
        $message = 'School deleted successfully!';
        $messageType = 'success';
        $action = 'list';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

requireAdmin();
?>

<h1 class="page-title"><i class="bi bi-building"></i> Schools Management</h1>

<?php if ($message): ?>
    <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
        <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
    <!-- List View -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Schools List</h5>
            <a href="index.php?page=schools&action=create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Add School
            </a>
        </div>
        <div class="card-body">
            <?php
                $page = $_GET['page_num'] ?? 1;
                $limit = 10;
                $total = $school->getCount();
                $pagination = getPagination($page, $limit, $total);
                $schools = $school->getAll($pagination['limit'], $pagination['offset']);
            ?>

            <?php if ($schools): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>School Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($schools as $sch): ?>
                                <tr>
                                    <td><?php echo $sch['school_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($sch['school_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($sch['school_email']); ?></td>
                                    <td><?php echo htmlspecialchars($sch['school_phone']); ?></td>
                                    <td>
                                        <a href="index.php?page=schools&action=edit&id=<?php echo $sch['school_id']; ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="index.php?page=schools&delete=<?php echo $sch['school_id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure?');">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($pagination['totalPages'] > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $pagination['totalPages']; $i++): ?>
                                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                    <a class="page-link" href="index.php?page=schools&page_num=<?php echo $i; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info">No schools found.</div>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create'): ?>
    <!-- Create Form -->
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h5 class="mb-0">Add New School</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=schools&action=create">
                <div class="mb-3">
                    <label for="school_name" class="form-label">School Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="school_name" name="school_name" required>
                </div>

                <div class="mb-3">
                    <label for="school_email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="school_email" name="school_email" required>
                </div>

                <div class="mb-3">
                    <label for="school_phone" class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="school_phone" name="school_phone" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create School
                    </button>
                    <a href="index.php?page=schools" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

<?php elseif ($action === 'edit'): ?>
    <!-- Edit Form -->
    <?php
        $schoolId = (int)$_GET['id'];
        $sch = $school->getById($schoolId);

        if (!$sch) {
            echo '<div class="alert alert-danger">School not found.</div>';
        } else {
    ?>
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h5 class="mb-0">Edit School</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=schools&action=update">
                <input type="hidden" name="school_id" value="<?php echo $sch['school_id']; ?>">

                <div class="mb-3">
                    <label for="school_name" class="form-label">School Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="school_name" name="school_name" 
                           value="<?php echo htmlspecialchars($sch['school_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="school_email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="school_email" name="school_email" 
                           value="<?php echo htmlspecialchars($sch['school_email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="school_phone" class="form-label">Phone <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="school_phone" name="school_phone" 
                           value="<?php echo htmlspecialchars($sch['school_phone']); ?>" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update School
                    </button>
                    <a href="index.php?page=schools" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>
<?php endif; ?>
