<?php

require_once 'db.php';

// تعداد خبرها در هر صفحه
$limit = 2;

// شماره صفحه
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);

if (!$page || $page < 1) {
    $page = 1;
}

// محاسبه OFFSET
$offset = ($page - 1) * $limit;

// تعداد کل خبرها
$stmt = $pdo->query("SELECT COUNT(*) FROM news");
$totalNews = (int) $stmt->fetchColumn();

// تعداد کل صفحات
$totalPages = (int) ceil($totalNews / $limit);

// دریافت خبرهای صفحه فعلی
$stmt = $pdo->prepare(
    "SELECT * FROM news
     ORDER BY created_at DESC, id DESC
     LIMIT :limit OFFSET :offset"
);

$stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$news = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>صفحه‌بندی اخبار</title>
</head>

<body>

<div style="direction:rtl; text-align:right;">

    <h1>لیست اخبار</h1>

    <?php if (empty($news)): ?>

        <p>خبری در این صفحه وجود ندارد.</p>

    <?php else: ?>

        <?php foreach ($news as $item): ?>

            <div style="border:1px solid #ccc; padding:10px; margin:10px 0;">

                <h2>
                    <?php echo htmlspecialchars($item['title']); ?>
                </h2>

                <p>
                    <?php echo htmlspecialchars($item['category']); ?>
                </p>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

    <p>
        صفحه <?php echo $page; ?>
        از <?php echo $totalPages; ?>
    </p>

    <?php if ($page > 1): ?>

        <a href="?page=<?php echo $page - 1; ?>">
            صفحه قبلی
        </a>

    <?php endif; ?>

    <?php if ($page < $totalPages): ?>

        <a href="?page=<?php echo $page + 1; ?>">
            صفحه بعد
        </a>

    <?php endif; ?>

</div>

</body>
</html>
