<?php
/**
 * Employment Management Page - CRUD Operations
 */

require_once 'classes/Employment.php';
require_once 'classes/Alumni.php';

$employment = new Employment();
$alumni_class = new Alumni();
$action = $_GET['action'] ?? 'list';
$message = '';
$messageType = '';

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        try {
            $data = [
                'alumni_id' => (int)$_POST['alumni_id'],
                'company_name' => sanitize($_POST['company_name']),
                'job_title' => sanitize($_POST['job_title']),
                'employment_date' => $_POST['employment_date']
            ];

            $employment->create($data);
            $message = 'Employment record created successfully!';
            $messageType = 'success';
            $action = 'list';
        } catch (Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    } elseif ($action === 'update') {
        try {
            $empId = (int)$_POST['employment_id'];
            $data = [
                'alumni_id' => (int)$_POST['alumni_id'],
                'company_name' => sanitize($_POST['company_name']),
                'job_title' => sanitize($_POST['job_title']),
                'employment_date' => $_POST['employment_date']
            ];

            $employment->update($empId, $data);
            $message = 'Employment record updated successfully!';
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
        $employment->delete((int)$_GET['delete']);
        $message = 'Employment record deleted successfully!';
        $messageType = 'success';
        $action = 'list';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

$alumni_list = $alumni_class->getAll(999);
?>

<h1 class="page-title"><i class="bi bi-briefcase"></i> Employment Management</h1>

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
            <h5 class="mb-0">Employment Records</h5>
            <a href="index.php?page=employment&action=create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Add Employment Record
            </a>
        </div>
        <div class="card-body">
            <?php
                $page = $_GET['page_num'] ?? 1;
                $limit = 10;
                $total = $employment->getCount();
                $pagination = getPagination($page, $limit, $total);
                $employmentList = $employment->getAll($pagination['limit'], $pagination['offset']);
            ?>

            <?php if ($employmentList): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Alumni Name</th>
                                <th>Company</th>
                                <th>Job Title</th>
                                <th>Employment Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employmentList as $emp): ?>
                                <tr>
                                    <td><?php echo $emp['employment_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($emp['full_name'] ?? 'N/A'); ?></strong></td>
                                    <td><?php echo htmlspecialchars($emp['company_name']); ?></td>
                                    <td><?php echo htmlspecialchars($emp['job_title']); ?></td>
                                    <td><?php echo formatDate($emp['employment_date']); ?></td>
                                    <td>
                                        <a href="index.php?page=employment&action=edit&id=<?php echo $emp['employment_id']; ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="index.php?page=employment&delete=<?php echo $emp['employment_id']; ?>" 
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
                                    <a class="page-link" href="index.php?page=employment&page_num=<?php echo $i; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info">No employment records found.</div>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create'): ?>
    <!-- Create Form -->
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h5 class="mb-0">Add Employment Record</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=employment&action=create">
                <div class="mb-3">
                    <label for="alumni_id" class="form-label">Alumni <span class="text-danger">*</span></label>
                    <select class="form-select" id="alumni_id" name="alumni_id" required>
                        <option value="">-- Select Alumni --</option>
                        <?php foreach ($alumni_list as $alum): ?>
                            <option value="<?php echo $alum['alumni_id']; ?>">
                                <?php echo htmlspecialchars($alum['full_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="company_name" name="company_name" required>
                </div>

                <div class="mb-3">
                    <label for="job_title" class="form-label">Job Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="job_title" name="job_title" required>
                </div>

                <div class="mb-3">
                    <label for="employment_date" class="form-label">Employment Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="employment_date" name="employment_date" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Record
                    </button>
                    <a href="index.php?page=employment" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

<?php elseif ($action === 'edit'): ?>
    <!-- Edit Form -->
    <?php
        $empId = (int)$_GET['id'];
        $emp = $employment->getById($empId);

        if (!$emp) {
            echo '<div class="alert alert-danger">Employment record not found.</div>';
        } else {
    ?>
    <div class="card" style="max-width: 600px;">
        <div class="card-header">
            <h5 class="mb-0">Edit Employment Record</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=employment&action=update">
                <input type="hidden" name="employment_id" value="<?php echo $emp['employment_id']; ?>">

                <div class="mb-3">
                    <label for="alumni_id" class="form-label">Alumni <span class="text-danger">*</span></label>
                    <select class="form-select" id="alumni_id" name="alumni_id" required>
                        <option value="">-- Select Alumni --</option>
                        <?php foreach ($alumni_list as $alum): ?>
                            <option value="<?php echo $alum['alumni_id']; ?>" 
                                    <?php echo ($alum['alumni_id'] == $emp['alumni_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($alum['full_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="company_name" class="form-label">Company Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="company_name" name="company_name" 
                           value="<?php echo htmlspecialchars($emp['company_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="job_title" class="form-label">Job Title <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="job_title" name="job_title" 
                           value="<?php echo htmlspecialchars($emp['job_title']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="employment_date" class="form-label">Employment Date <span class="text-danger">*</span></label>
                    <input type="date" class="form-control" id="employment_date" name="employment_date" 
                           value="<?php echo $emp['employment_date']; ?>" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Record
                    </button>
                    <a href="index.php?page=employment" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>
<?php endif; ?>
