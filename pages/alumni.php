<?php
/**
 * Alumni Management Page - CRUD Operations
 */

require_once 'classes/Alumni.php';
require_once 'classes/School.php';

$alumni = new Alumni();
$school = new School();
$action = $_GET['action'] ?? 'list';
$message = '';
$messageType = '';

// Handle POST requests (Create, Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        try {
            $data = [
                'school_id' => (int)$_POST['school_id'],
                'full_name' => sanitize($_POST['full_name']),
                'email' => sanitize($_POST['email']),
                'graduation_year' => (int)$_POST['graduation_year']
            ];

            if (!isValidEmail($data['email'])) {
                throw new Exception('Invalid email format.');
            }

            if (!isValidYear($data['graduation_year'])) {
                throw new Exception('Invalid graduation year.');
            }

            $alumni->create($data);
            $message = 'Alumni created successfully!';
            $messageType = 'success';
            $action = 'list';
        } catch (Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    } elseif ($action === 'update') {
        try {
            $alumniId = (int)$_POST['alumni_id'];
            $data = [
                'school_id' => (int)$_POST['school_id'],
                'full_name' => sanitize($_POST['full_name']),
                'email' => sanitize($_POST['email']),
                'graduation_year' => (int)$_POST['graduation_year']
            ];

            if (!isValidEmail($data['email'])) {
                throw new Exception('Invalid email format.');
            }

            if (!isValidYear($data['graduation_year'])) {
                throw new Exception('Invalid graduation year.');
            }

            $alumni->update($alumniId, $data);
            $message = 'Alumni updated successfully!';
            $messageType = 'success';
            $action = 'list';
        } catch (Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    }
}

// Handle DELETE requests
if (isset($_GET['delete'])) {
    try {
        $alumni->delete((int)$_GET['delete']);
        $message = 'Alumni deleted successfully!';
        $messageType = 'success';
        $action = 'list';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

// Get all schools for dropdown
$schools = $school->getAll(999);
?>

<h1 class="page-title"><i class="bi bi-people"></i> Alumni Management</h1>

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
            <h5 class="mb-0">Alumni List</h5>
            <a href="index.php?page=alumni&action=create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Add New Alumni
            </a>
        </div>
        <div class="card-body">
            <?php
                $page = $_GET['page_num'] ?? 1;
                $limit = 10;
                $total = $alumni->getCount();
                $pagination = getPagination($page, $limit, $total);
                $alumniList = $alumni->getAll($pagination['limit'], $pagination['offset']);
            ?>

            <?php if ($alumniList): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>School</th>
                                <th>Graduation Year</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alumniList as $alum): ?>
                                <tr>
                                    <td><?php echo $alum['alumni_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($alum['full_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($alum['email']); ?></td>
                                    <td><?php echo htmlspecialchars($alum['school_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo $alum['graduation_year']; ?></td>
                                    <td>
                                        <a href="index.php?page=alumni&action=edit&id=<?php echo $alum['alumni_id']; ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="index.php?page=alumni&delete=<?php echo $alum['alumni_id']; ?>" 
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
                                    <a class="page-link" href="index.php?page=alumni&page_num=<?php echo $i; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info">No alumni records found.</div>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create'): ?>
    <!-- Create Form -->
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h5 class="mb-0">Add New Alumni</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=alumni&action=create">
                <div class="mb-3">
                    <label for="school_id" class="form-label">School <span class="text-danger">*</span></label>
                    <select class="form-select" id="school_id" name="school_id" required>
                        <option value="">-- Select School --</option>
                        <?php foreach ($schools as $sch): ?>
                            <option value="<?php echo $sch['school_id']; ?>">
                                <?php echo htmlspecialchars($sch['school_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="full_name" name="full_name" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="graduation_year" class="form-label">Graduation Year <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="graduation_year" name="graduation_year" 
                           min="1900" max="<?php echo date('Y'); ?>" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Alumni
                    </button>
                    <a href="index.php?page=alumni" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

<?php elseif ($action === 'edit'): ?>
    <!-- Edit Form -->
    <?php
        $alumniId = (int)$_GET['id'];
        $alum = $alumni->getById($alumniId);

        if (!$alum) {
            echo '<div class="alert alert-danger">Alumni not found.</div>';
        } else {
    ?>
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h5 class="mb-0">Edit Alumni</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=alumni&action=update">
                <input type="hidden" name="alumni_id" value="<?php echo $alum['alumni_id']; ?>">

                <div class="mb-3">
                    <label for="school_id" class="form-label">School <span class="text-danger">*</span></label>
                    <select class="form-select" id="school_id" name="school_id" required>
                        <option value="">-- Select School --</option>
                        <?php foreach ($schools as $sch): ?>
                            <option value="<?php echo $sch['school_id']; ?>" 
                                    <?php echo ($sch['school_id'] == $alum['school_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sch['school_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="full_name" name="full_name" 
                           value="<?php echo htmlspecialchars($alum['full_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="email" name="email" 
                           value="<?php echo htmlspecialchars($alum['email']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="graduation_year" class="form-label">Graduation Year <span class="text-danger">*</span></label>
                    <input type="number" class="form-control" id="graduation_year" name="graduation_year" 
                           value="<?php echo $alum['graduation_year']; ?>" min="1900" max="<?php echo date('Y'); ?>" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Alumni
                    </button>
                    <a href="index.php?page=alumni" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>
<?php endif; ?>
