<?php 
$video_url = !empty(settings()->quick_start_video_url) ? settings()->quick_start_video_url : 'https://www.youtube.com/embed/defaultID';
$help_links = explode(',', settings()->quick_start_help_links);
?>

<div class="container py-5">
    <h2 class="mb-3">Quick Start Hub</h2>
    <p>Watch our Quick-start guide to learn how to set up your account, explore key features, and get the most out of InvoQuick.</p>

    <div class="embed-responsive embed-responsive-16by9 mb-4">
        <iframe class="embed-responsive-item" src="<?= $video_url ?>" allowfullscreen></iframe>
    </div>

    <h4>Helpful Resources</h4>
    <ul>
        <?php foreach($help_links as $link): ?>
            <li><a href="<?= trim($link) ?>" target="_blank"><?= trim($link) ?></a></li>
        <?php endforeach; ?>
    </ul>
</div>
