<?php if (!empty($success_messages)): ?>
<div class="success-messages">
    <?php foreach ($success_messages as $msg): ?>
        <p class="success" style="color: #28a745; font-weight: bold; margin-bottom: 15px;">
            <?= htmlspecialchars($msg) ?>
        </p>
    <?php endforeach; ?>
</div>
<?php endif; ?>