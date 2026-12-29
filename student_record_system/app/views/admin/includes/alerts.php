<?php if (isset($_SESSION['flash_messages'])): ?>
    <?php foreach ($_SESSION['flash_messages'] as $type => $messages): ?>
        <?php if (is_array($messages)): ?>
            <?php foreach ($messages as $message): ?>
                <div class="alert alert-<?= $type ?> alert-dismissible fade show mt-3" role="alert">
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endforeach; ?>
    <?php unset($_SESSION['flash_messages']); ?>
<?php endif; ?>
