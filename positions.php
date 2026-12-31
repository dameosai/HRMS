<?php
require_once __DIR__ . '/assets/helper/helper.php';
$current_user = hrms_require_access();
$db = hrms_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        hrms_flash('error', 'Security token check failed.');
        header('Location: positions', true, 303);
        exit;
    }
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'create') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $desc  = trim((string) ($_POST['description'] ?? ''));
        $dur   = trim((string) ($_POST['duration'] ?? ''));
        $comp  = in_array($_POST['compensation_type'] ?? '', ['paid', 'unpaid'], true) ? $_POST['compensation_type'] : 'unpaid';
        $last  = trim((string) ($_POST['last_date'] ?? '')) ?: null;
        if ($title === '' || $desc === '' || $dur === '') {
            hrms_flash('error', 'Title, description, and duration are required.');
        } else {
            try {
                $db->prepare('INSERT INTO internship_positions (title, description, duration, compensation_type, last_date) VALUES (?, ?, ?, ?, ?)')->execute([$title, $desc, $dur, $comp, $last]);
                hrms_flash('success', 'Internship position created.');
            } catch (Throwable $e) {
                hrms_flash('error', 'Failed to create position.');
            }
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            try {
                $db->prepare('DELETE FROM internship_positions WHERE id = ?')->execute([$id]);
                hrms_flash('success', 'Position deleted.');
            } catch (Throwable $e) {
                hrms_flash('error', 'Failed to delete position.');
            }
        }
    }
    header('Location: positions', true, 303);
    exit;
}

$page_title = 'Internship Positions';
require __DIR__ . '/assets/php/header.php';

$all = [];
try {
    $all = $db->query('SELECT * FROM internship_positions ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $all = [];
}
$pag  = dameos_paginate_items($all, 'page', 10);
$csrf = generate_csrf_token();
?>
<div class="portal-header">
    <div><span class="portal-eyebrow">HRMS</span><h1>Internship Positions</h1></div>
</div>

<div class="portal-card">
    <h2>Create Position</h2>
    <form method="post" class="portal-form-grid">
        <input type="hidden" name="csrf_token" value="<?php echo h($csrf); ?>">
        <input type="hidden" name="action" value="create">
        <div class="portal-field"><label>Title *</label><input type="text" name="title" required></div>
        <div class="portal-field"><label>Duration *</label><input type="text" name="duration" placeholder="e.g. 3 Months" required></div>
        <div class="portal-field"><label>Compensation</label><select name="compensation_type"><option value="unpaid">Unpaid</option><option value="paid">Paid</option></select></div>
        <div class="portal-field"><label>Last Date</label><input type="date" name="last_date"></div>
        <div class="portal-field" style="grid-column:1/-1;"><label>Description *</label><textarea name="description" rows="3" required></textarea></div>
        <div><button type="submit" class="portal-btn portal-btn-primary">Create Position</button></div>
    </form>
</div>

<div class="portal-card">
    <h2>All Positions</h2>
    <?php if (empty($pag['items'])): ?>
        <p class="portal-sub">No internship positions found.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>Title</th><th>Duration</th><th>Type</th><th>Last Date</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($pag['items'] as $p): ?>
                <tr>
                    <td><strong><?php echo h((string) $p['title']); ?></strong></td>
                    <td><?php echo h((string) $p['duration']); ?></td>
                    <td><span class="portal-badge"><?php echo h((string) $p['compensation_type']); ?></span></td>
                    <td><?php echo h((string) ($p['last_date'] ?? '—')); ?></td>
                    <td>
                        <form method="post" onsubmit="return confirm('Delete this position?');">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrf); ?>">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo (int) $p['id']; ?>">
                            <button type="submit" class="portal-btn portal-btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php dameos_render_pagination($pag); ?>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/assets/php/footer.php'; ?>
