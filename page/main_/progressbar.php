<link rel="stylesheet" href="../../assets/css/progressbar.css?v=<?php echo filemtime('../../assets/css/progressbar.css'); ?>">
<center>
    <div class="progress-container">
        <div class="progress" role="progressbar" aria-valuenow="<?= $progressPercent ?>" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar" style="width: <?= $progressPercent ?>%; <?= $barColor ?>">
                <?= $progressPercent ?>%
            </div>
        </div>
        <div class="completion">
            <p>Completion Status&nbsp;|&nbsp;<?= $renderedHours ?>/<?= $requiredHours ?> hrs</p>
        </div>
    </div>
</center>