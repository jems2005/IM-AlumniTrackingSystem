<?php
/**
 * Events Management Page - CRUD Operations
 */

require_once 'classes/Event.php';
require_once 'classes/School.php';

$event = new Event();
$school = new School();
$action = $_GET['action'] ?? 'list';
$message = '';
$messageType = '';

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        try {
            $data = [
                'school_id' => (int)$_POST['school_id'],
                'event_name' => sanitize($_POST['event_name']),
                'event_date' => $_POST['event_date'],
                'event_description' => sanitize($_POST['event_description'] ?? '')
            ];

            $event->create($data);
            $message = 'Event created successfully!';
            $messageType = 'success';
            $action = 'list';
        } catch (Exception $e) {
            $message = 'Error: ' . $e->getMessage();
            $messageType = 'danger';
        }
    } elseif ($action === 'update') {
        try {
            $eventId = (int)$_POST['event_id'];
            $data = [
                'school_id' => (int)$_POST['school_id'],
                'event_name' => sanitize($_POST['event_name']),
                'event_date' => $_POST['event_date'],
                'event_description' => sanitize($_POST['event_description'] ?? '')
            ];

            $event->update($eventId, $data);
            $message = 'Event updated successfully!';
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
        $event->delete((int)$_GET['delete']);
        $message = 'Event deleted successfully!';
        $messageType = 'success';
        $action = 'list';
    } catch (Exception $e) {
        $message = 'Error: ' . $e->getMessage();
        $messageType = 'danger';
    }
}

$schools = $school->getAll(999);
?>

<h1 class="page-title"><i class="bi bi-calendar-event"></i> Events Management</h1>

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
            <h5 class="mb-0">Events List</h5>
            <a href="index.php?page=events&action=create" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle"></i> Add Event
            </a>
        </div>
        <div class="card-body">
            <?php
                $page = $_GET['page_num'] ?? 1;
                $limit = 10;
                $total = $event->getCount();
                $pagination = getPagination($page, $limit, $total);
                $events = $event->getAll($pagination['limit'], $pagination['offset']);
            ?>

            <?php if ($events): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Event Name</th>
                                <th>School</th>
                                <th>Date & Time</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($events as $evt): ?>
                                <tr>
                                    <td><?php echo $evt['event_id']; ?></td>
                                    <td><strong><?php echo htmlspecialchars($evt['event_name']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($evt['school_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo formatDateTime($evt['event_date']); ?></td>
                                    <td><?php echo htmlspecialchars(substr($evt['event_description'] ?? 'N/A', 0, 50)); ?></td>
                                    <td>
                                        <a href="index.php?page=events&action=edit&id=<?php echo $evt['event_id']; ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <a href="index.php?page=events&delete=<?php echo $evt['event_id']; ?>" 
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
                                    <a class="page-link" href="index.php?page=events&page_num=<?php echo $i; ?>">
                                        <?php echo $i; ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info">No events found.</div>
            <?php endif; ?>
        </div>
    </div>

<?php elseif ($action === 'create'): ?>
    <!-- Create Form -->
    <div class="card" style="max-width: 700px;">
        <div class="card-header">
            <h5 class="mb-0">Add New Event</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=events&action=create">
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
                    <label for="event_name" class="form-label">Event Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="event_name" name="event_name" required>
                </div>

                <div class="mb-3">
                    <label for="event_date" class="form-label">Date & Time <span class="text-danger">*</span></label>
                    <input type="datetime-local" class="form-control" id="event_date" name="event_date" required>
                </div>

                <div class="mb-3">
                    <label for="event_description" class="form-label">Description</label>
                    <textarea class="form-control" id="event_description" name="event_description" rows="4"></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Create Event
                    </button>
                    <a href="index.php?page=events" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

<?php elseif ($action === 'edit'): ?>
    <!-- Edit Form -->
    <?php
        $eventId = (int)$_GET['id'];
        $evt = $event->getById($eventId);

        if (!$evt) {
            echo '<div class="alert alert-danger">Event not found.</div>';
        } else {
    ?>
    <div class="card" style="max-width: 700px;">
        <div class="card-header">
            <h5 class="mb-0">Edit Event</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?page=events&action=update">
                <input type="hidden" name="event_id" value="<?php echo $evt['event_id']; ?>">

                <div class="mb-3">
                    <label for="school_id" class="form-label">School <span class="text-danger">*</span></label>
                    <select class="form-select" id="school_id" name="school_id" required>
                        <option value="">-- Select School --</option>
                        <?php foreach ($schools as $sch): ?>
                            <option value="<?php echo $sch['school_id']; ?>" 
                                    <?php echo ($sch['school_id'] == $evt['school_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($sch['school_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="event_name" class="form-label">Event Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="event_name" name="event_name" 
                           value="<?php echo htmlspecialchars($evt['event_name']); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="event_date" class="form-label">Date & Time <span class="text-danger">*</span></label>
                    <input type="datetime-local" class="form-control" id="event_date" name="event_date" 
                           value="<?php echo date('Y-m-d\TH:i', strtotime($evt['event_date'])); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="event_description" class="form-label">Description</label>
                    <textarea class="form-control" id="event_description" name="event_description" rows="4"><?php echo htmlspecialchars($evt['event_description'] ?? ''); ?></textarea>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Event
                    </button>
                    <a href="index.php?page=events" class="btn btn-secondary">
                        <i class="bi bi-x-circle"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
    <?php } ?>

<?php endif; ?>
