<?php
$page_title = 'Education & Experience';
require __DIR__ . '/assets/php/header.php';

$db  = hrms_db();
$exp = [];
$edu = [];
try {
    $exp = $db->query('SELECT * FROM user_experience ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
    $edu = $db->query('SELECT * FROM user_education ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $exp = $edu = [];
}
$expPag = dameos_paginate_items($exp, 'exp_page', 10);
$eduPag = dameos_paginate_items($edu, 'edu_page', 10);
?>
<div class="portal-header">
    <div><span class="portal-eyebrow">HRMS</span><h1>Talent Education & Experience</h1></div>
</div>

<div class="portal-card">
    <h2>Work Experience Records</h2>
    <?php if (empty($expPag['items'])): ?>
        <p class="portal-sub">No experience records found.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>User ID</th><th>Job Title</th><th>Company</th><th>Type</th><th>Dates</th></tr></thead>
            <tbody>
                <?php foreach ($expPag['items'] as $e): ?>
                <tr>
                    <td><?php echo h((string) $e['user_id']); ?></td>
                    <td><strong><?php echo h((string) $e['job_title']); ?></strong></td>
                    <td><?php echo h((string) $e['company_name']); ?></td>
                    <td><?php echo h((string) ($e['employment_type'] ?? '—')); ?></td>
                    <td><?php echo h((string) ($e['start_date'] ?? '—')); ?> → <?php echo !empty($e['is_current']) ? 'Present' : h((string) ($e['end_date'] ?? '—')); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php dameos_render_pagination($expPag); ?>
    <?php endif; ?>
</div>

<div class="portal-card">
    <h2>Education Records</h2>
    <?php if (empty($eduPag['items'])): ?>
        <p class="portal-sub">No education records found.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>User ID</th><th>Institution</th><th>Degree</th><th>Field</th><th>Grade</th></tr></thead>
            <tbody>
                <?php foreach ($eduPag['items'] as $ed): ?>
                <tr>
                    <td><?php echo h((string) $ed['user_id']); ?></td>
                    <td><strong><?php echo h((string) $ed['institution']); ?></strong></td>
                    <td><?php echo h((string) ($ed['degree'] ?? '—')); ?></td>
                    <td><?php echo h((string) ($ed['field_of_study'] ?? '—')); ?></td>
                    <td><?php echo h((string) ($ed['grade'] ?? '—')); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php dameos_render_pagination($eduPag); ?>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
