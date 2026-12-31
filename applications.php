<?php
require_once __DIR__ . '/assets/helper/helper.php';
$current_user = hrms_require_access();
$db = hrms_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token((string) ($_POST['csrf_token'] ?? ''))) {
        hrms_flash('error', 'Security token check failed.');
        header('Location: applications', true, 303);
        exit;
    }
    $id     = (int) ($_POST['id'] ?? 0);
    $status = (string) ($_POST['status'] ?? '');
    if ($id > 0 && in_array($status, ['pending', 'reviewed', 'accepted', 'rejected'], true)) {
        try {
            $db->prepare('UPDATE internships SET status = ? WHERE id = ?')->execute([$status, $id]);
            hrms_flash('success', 'Application status updated.');
        } catch (Throwable $e) {
            hrms_flash('error', 'Failed to update status.');
        }
    }
    header('Location: applications', true, 303);
    exit;
}

$page_title = 'Internship Applications';
require __DIR__ . '/assets/php/header.php';

$all = [];
try {
    $all = $db->query('SELECT * FROM internships ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC) ?: [];
} catch (Throwable $e) {
    $all = [];
}
$pag  = dameos_paginate_items($all, 'page', 10);
$csrf = generate_csrf_token();
?>
<div class="portal-header">
    <div><span class="portal-eyebrow">HRMS</span><h1>Internship Applications</h1></div>
</div>

<div class="portal-card">
    <?php if (empty($pag['items'])): ?>
        <p class="portal-sub">No applications submitted yet.</p>
    <?php else: ?>
        <table class="portal-table">
            <thead><tr><th>Applicant</th><th>Contact</th><th>Position</th><th>Status</th><th>Update</th></tr></thead>
            <tbody>
                <?php foreach ($pag['items'] as $a): ?>
                <tr>
                    <td><strong><?php echo h((string) $a['name']); ?></strong></td>
                    <td><?php echo h((string) $a['email']); ?><br><small><?php echo h((string) $a['phone']); ?></small></td>
                    <td><?php echo h((string) $a['position']); ?></td>
                    <td><span class="portal-badge"><?php echo h((string) $a['status']); ?></span></td>
                    <td>
                        <form method="post" style="display:flex;gap:6px;align-items:center;">
                            <input type="hidden" name="csrf_token" value="<?php echo h($csrf); ?>">
                            <input type="hidden" name="id" value="<?php echo (int) $a['id']; ?>">
                            <select name="status" style="padding:6px 10px;border-radius:8px;border:1px solid #e2e8f0;">
                                <?php foreach (['pending', 'reviewed', 'accepted', 'rejected'] as $st): ?>
                                    <option value="<?php echo h($st); ?>" <?php echo $a['status'] === $st ? 'selected' : ''; ?>><?php echo h(ucfirst($st)); ?></option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="portal-btn portal-btn-primary">Save</button>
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
