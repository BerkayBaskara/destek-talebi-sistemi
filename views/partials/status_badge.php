<?php
/** @var \App\Model\Enum\TicketStatus $status */
$icons = require __DIR__ . '/icons.php';
?>
<<<<<<< HEAD
<span class="badge status-<?= e($status->value) ?>" title="<?= e($status->shortLabel()) ?>"><?= $icons[$status->value] ?><?= e($status->label()) ?></span>
=======
<span class="badge status-<?= e($status->value) ?>" title="<?= e($status->hocaLabel()) ?>"><?= $icons[$status->value] ?><?= e($status->label()) ?></span>
>>>>>>> origin/main
