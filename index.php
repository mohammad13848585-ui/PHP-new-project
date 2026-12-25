<?php

$file = __DIR__ . '/data/news.json';

$news = [];

if (file_exists($file)) {
    $content = file_get_contents($file);
    $news = json_decode($content, true) ?? [];
}

// دریافت دسته‌بندی انتخاب‌شده
$category = $_GET['cat'] ?? '';

// فیلتر دسته‌بندی
if ($category !== '') {
    $news = array_filter($news, function ($item) use ($category) {

        $categories = [
                'science' => 'علمی',
                'sport' => 'ورزشی',
                'technology' => 'فناوری',
                'campus' => 'دانشگاهی',
                'علمی' => 'علمی',
                'ورزشی' => 'ورزشی',
                'فناوری' => 'فناوری',
                'دانشگاهی' => 'دانشگاهی'
        ];

        $oldCategory = $item['category'] ?? '';

        return ($categories[$oldCategory] ?? $oldCategory) === $category;
    });
}

// تعداد خبرها
$count = count($news);

// تبدیل نام دسته‌بندی به فارسی
$categories = [
        'science' => 'علمی',
        'sport' => 'ورزشی',
        'technology' => 'فناوری',
        'campus' => 'دانشگاهی',
        'علمی' => 'علمی',
        'ورزشی' => 'ورزشی',
        'فناوری' => 'فناوری',
        'دانشگاهی' => 'دانشگاهی'
];

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>صفحه اصلی اخبار</title>
</head>

<body>

<h1>آخرین اخبار</h1>

<h3>دسته‌بندی خبرها</h3>

<a href="index.php">همه خبرها</a> |
<a href="index.php?cat=علمی">علمی</a> |
<a href="index.php?cat=ورزشی">ورزشی</a> |
<a href="index.php?cat=فناوری">فناوری</a> |
<a href="index.php?cat=دانشگاهی">دانشگاهی</a>

<hr>

<h3><?php echo $count; ?> خبر پیدا شد.</h3>

<?php if ($count > 0): ?>

    <?php foreach ($news as $item): ?>

        <div>
            <h2>
                <a href="news.php?id=<?php echo (int)$item['id']; ?>">
                    <?php echo htmlspecialchars($item['title'] ?? ''); ?>
                </a>
            </h2>

            <p>
                <?php echo nl2br(htmlspecialchars($item['content'] ?? '')); ?>
            </p>

            <p>
                دسته‌بندی:
                <?php
                $oldCategory = $item['category'] ?? '';
                echo htmlspecialchars($categories[$oldCategory] ?? 'سایر');
                ?>
            </p>

            <?php if (!empty($item['source'])): ?>

                <p>
                    منبع خبر:
                    <a href="<?php echo htmlspecialchars($item['source']); ?>"
                       target="_blank">
                        مشاهده منبع
                    </a>
                </p>

            <?php endif; ?>

        </div>

        <hr>

    <?php endforeach; ?>

<?php else: ?>

    <p>خبری برای نمایش وجود ندارد.</p>

<?php endif; ?>

<br>

<a href="add.php">ثبت خبر جدید</a>

</body>
</html>
