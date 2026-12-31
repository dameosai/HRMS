<?php
$page_title = 'Dashboard';
require __DIR__ . '/assets/php/header.php';

$recent = [];
try {
    $recent = hrms_db()->query('SELECT id, name, email, position, status, created_at FROM internships ORDER BY id DESC LIMIT 10')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $recent = [];
}
?>
<div class="portal-header">
    <div>
        <span class="portal-eyebrow">Human Resource Management</span>
        <h1>HRMS Dashboard</h1>
        <p class="portal-sub">Live metrics from the HRMS database.</p>
    </div>
    <a href="positions" class="portal-btn portal-btn-primary">Manage Positions</a>
</div>

<div class="portal-stats">
    <div class="portal-stat-card"><div class="portal-stat-label">Open Positions</div><div class="portal-stat-value"><?php echo number_format(hrms_count('internship_positions')); ?></div></div>
    <div class="portal-stat-card"><div class="portal-stat-label">Total Applications</div><div class="portal-stat-value"><?php echo number_format(hrms_count('internships')); ?></div></div>
    <div class="portal-stat-card"><div class="portal-stat-label">Pending Review</div><div class="portal-stat-value"><?php echo number_format(hrms_count('internships', "status = 'pending'")); ?></div></div>
    <div class="portal-stat-card"><div class="portal-stat-label">Education & Exp Rows</div><div class="portal-stat-value"><?php echo number_format(hrms_count('user_education') + hrms_count('user_experience')); ?></div></div>
</div>

<div class="portal-card">
    <h2>Recent Internship Applications</h2>
    <?php if (empty($recent)): ?>
        <p class="portal-sub">No internship applications found.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>Applicant</th><th>Email</th><th>Position</th><th>Status</th><th>Submitted</th></tr></thead>
            <tbody>
                <?php foreach ($recent as $r): ?>
                <tr>
                    <td><strong><?php echo h((string) $r['name']); ?></strong></td>
                    <td><?php echo h((string) $r['email']); ?></td>
                    <td><?php echo h((string) $r['position']); ?></td>
                    <td><span class="portal-badge"><?php echo h((string) $r['status']); ?></span></td>
                    <td><?php echo h((string) $r['created_at']); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
