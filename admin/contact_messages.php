<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$pageTitle = admin_t('contact_messages');

$messages = Database::query(
    'SELECT * FROM contact_messages ORDER BY id DESC'
)->fetchAll();

$viewId = (int)($_GET['view'] ?? 0);
$viewMessage = null;
if ($viewId > 0) {
    $viewMessage = Database::query(
        'SELECT * FROM contact_messages WHERE id = :id LIMIT 1',
        ['id' => $viewId]
    )->fetch();
}

require __DIR__ . '/includes/header.php';
?>
<div class="stack">
    <div class="admin-panel">
        <h3><?= e(admin_t('messages_list')) ?></h3>
        <?php if (!$messages): ?>
            <p><?= e(admin_t('no_messages')) ?></p>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                <tr>
                    <th><?= e(admin_t('id')) ?></th>
                    <th><?= e(admin_t('sender_name')) ?></th>
                    <th><?= e(admin_t('contact_email')) ?></th>
                    <th><?= e(admin_t('contact_phone')) ?></th>
                    <th><?= e(admin_t('subject')) ?></th>
                    <th><?= e(admin_t('message')) ?></th>
                    <th><?= e(admin_t('date')) ?></th>
                    <th><?= e(admin_t('actions')) ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($messages as $msg): ?>
                    <tr>
                        <td><?= (int)$msg['id'] ?></td>
                        <td><?= e($msg['name']) ?></td>
                        <td><?= e($msg['email']) ?></td>
                        <td><?= e($msg['phone'] ?: '-') ?></td>
                        <td><?= e($msg['subject']) ?></td>
                        <td><?= e(mb_strimwidth((string)$msg['message'], 0, 90, '...')) ?></td>
                        <td><?= e((string)$msg['created_at']) ?></td>
                        <td>
                            <a class="btn btn-outline" href="<?= e(url('admin/contact_messages.php?view=' . (int)$msg['id'])) ?>">
                                <?= e(admin_t('view')) ?>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <?php if ($viewMessage): ?>
        <div class="admin-panel">
            <h3><?= e(admin_t('message_details')) ?></h3>
            <p><strong><?= e(admin_t('sender_name')) ?>:</strong> <?= e($viewMessage['name']) ?></p>
            <p><strong><?= e(admin_t('contact_email')) ?>:</strong> <?= e($viewMessage['email']) ?></p>
            <p><strong><?= e(admin_t('contact_phone')) ?>:</strong> <?= e($viewMessage['phone'] ?: '-') ?></p>
            <p><strong><?= e(admin_t('subject')) ?>:</strong> <?= e($viewMessage['subject']) ?></p>
            <p><strong><?= e(admin_t('date')) ?>:</strong> <?= e((string)$viewMessage['created_at']) ?></p>
            <hr>
            <p><strong><?= e(admin_t('message')) ?>:</strong></p>
            <div style="white-space:pre-wrap;line-height:1.7;"><?= e((string)$viewMessage['message']) ?></div>
        </div>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
