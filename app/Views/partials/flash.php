<?php

$success = flash('success');
$error = flash('error');
$errors = flash('errors', []);
?>

<?php if ($success): ?>
    <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
        <?= e((string) $success) ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <?= e((string) $error) ?>
    </div>
<?php endif; ?>

<?php if (is_array($errors) && $errors !== []): ?>
    <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
        <ul class="space-y-1">
            <?php foreach ($errors as $fieldErrors): ?>
                <?php foreach ((array) $fieldErrors as $fieldError): ?>
                    <li><?= e((string) $fieldError) ?></li>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
