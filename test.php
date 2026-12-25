<?php

require_once 'db.php';
require_once 'storg.php';

$storage = new NewsStorage($pdo);

$news = $storage->byCategory('علمی');

echo '<div style="text-align: right; direction: rtl;">';

foreach ($news as $item) {
    echo htmlspecialchars($item['title']) . '<br>';
}

echo '</div>';

?>