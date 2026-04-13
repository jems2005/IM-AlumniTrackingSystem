<?php
/**
 * Dashboard Page
 */

require_once 'classes/Alumni.php';
require_once 'classes/Employment.php';
require_once 'classes/School.php';
require_once 'classes/Event.php';

$alumni = new Alumni();
$employment = new Employment();
$school = new School();
$event = new Event();

$alumniCount = $alumni->getCount();
$employmentCount = $employment->getCount();
$schoolCount = $school->getCount();
$eventCount = $event->getCount();

$upcomingEvents = $event->getUpcoming(5);
$recentAlumni = $alumni->getAll(5);
?>

<h1 class="page-title"><i class="bi bi-speedometer2"></i> Dashboard</h1>

<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card alumni">
            <h5 class="stat-label">Total Alumni</h5>
            <div class="stat-number"><?php echo $alumniCount; ?></div>
            <small><a href="index.php?page=alumni">View Details →</a></small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card employment">
            <h5 class="stat-label">Employment Records</h5>
            <div class="stat-number"><?php echo $employmentCount; ?></div>
            <small><a href="index.php?page=employment">View Details →</a></small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card schools">
            <h5 class="stat-label">Schools</h5>
            <div class="stat-number"><?php echo $schoolCount; ?></div>
            <small><a href="index.php?page=schools">View Details →</a></small>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card events">
            <h5 class="stat-label">Events</h5>
            <div class="stat-number"><?php echo $eventCount; ?></div>
            <small><a href="index.php?page=events">View Details →</a></small>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Recent Alumni -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-people"></i> Recent Alumni</h5>
            </div>
            <div class="card-body">
                <?php if ($recentAlumni): ?>
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>School</th>
                                <th>Year</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentAlumni as $alum): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($alum['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($alum['school_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo $alum['graduation_year']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted">No alumni records yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Upcoming Events -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Upcoming Events</h5>
            </div>
            <div class="card-body">
                <?php if ($upcomingEvents): ?>
                    <div class="list-group">
                        <?php foreach ($upcomingEvents as $evt): ?>
                            <div class="list-group-item border-0 pb-3">
                                <h6><?php echo htmlspecialchars($evt['event_name']); ?></h6>
                                <small class="text-muted">
                                    <i class="bi bi-calendar"></i> 
                                    <?php echo formatDateTime($evt['event_date']); ?>
                                </small>
                                <br>
                                <small class="text-muted">
                                    <i class="bi bi-building"></i> 
                                    <?php echo htmlspecialchars($evt['school_name'] ?? 'N/A'); ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No upcoming events.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Employment Statistics -->
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Employment Overview</h5>
            </div>
            <div class="card-body">
                <?php 
                    $stats = $employment->getStatistics();
                ?>
                <div class="row text-center">
                    <div class="col-md-4">
                        <h6>Total Employed Alumni</h6>
                        <p class="h4 text-primary"><?php echo $stats['total_employed']; ?></p>
                    </div>
                    <div class="col-md-4">
                        <h6>Unique Companies</h6>
                        <p class="h4 text-success"><?php echo $stats['total_companies']; ?></p>
                    </div>
                    <div class="col-md-4">
                        <h6>Total Records</h6>
                        <p class="h4 text-warning"><?php echo $stats['total_records']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
