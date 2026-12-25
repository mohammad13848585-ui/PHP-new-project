<?php

require_once 'db.php';

// دریافت شناسه خبر
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$news = false;

// بررسی شناسه
if ($id !== false && $id !== null && $id > 0) {

    // آماده‌سازی دستور SQL
    $sql = "SELECT * FROM news WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    // اجرای دستور
    $stmt->execute([
        'id' => $id
    ]);

    // دریافت اطلاعات خبر
    $news = $stmt->fetch();

}

// اگر خبر وجود نداشت
if (!$news) {
    http_response_code(404);
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>جزئیات خبر</title>
</head>

<body>

<h1>جزئیات خبر</h1>

<?php if ($news): ?>

    <h2>
        <?php echo htmlspecialchars($news['title']); ?>
    </h2>

    <p>
        <strong>متن خبر:</strong>
    </p>

    <p>
        <?php
        echo nl2br(
            htmlspecialchars($news['content'])
        );
        ?>
    </p>

    <p>
        <strong>دسته‌بندی:</strong>

        <?php
        echo htmlspecialchars($news['category']);
        ?>
    </p>

    <?php if (!empty($news['source'])): ?>

        <p>
            <strong>منبع خبر:</strong>

            <a href="<?php echo htmlspecialchars($news['source']); ?>"
               target="_blank"
               rel="noopener noreferrer">
                مشاهده منبع
            </a>
        </p>

    <?php endif; ?>

    <p>
        <strong>تاریخ ثبت:</strong>

        <?php
        echo htmlspecialchars($news['created_at']);
        ?>
    </p>

<?php else: ?>

    <h2>خبر موردنظر پیدا نشد!</h2>

    <p>شناسه خبر معتبر نیست یا چنین خبری وجود ندارد.</p>

<?php endif; ?>

<br>

<a href="index.php">بازگشت به صفحه اصلی</a>

</body>
</html>