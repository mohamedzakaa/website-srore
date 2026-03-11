<?php
declare(strict_types=1);
$flashes = pull_flashes();
if (!$flashes) {
    return;
}
?>
<div class="alerts container">
<?php foreach ($flashes as $flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endforeach; ?>
</div>

