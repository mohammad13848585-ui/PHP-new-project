<?php

$file = __DIR__ . '/data/news.json';

$message = '';

$categories = [
        'علمی',
        'ورزشی',
        'فناوری',
        'دانشگاهی'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = $_POST['category'] ?? '';
    $source = trim($_POST['source'] ?? '');

    if ($title === '' || $content === '') {
        $message = 'لطفاً عنوان و متن خبر را وارد کنید.';
    } elseif (!in_array($category, $categories, true)) {
        $message = 'دسته‌بندی انتخاب‌شده معتبر نیست.';
    } elseif ($source !== '' && !filter_var($source, FILTER_VALIDATE_URL)) {
        $message = 'آدرس منبع خبر معتبر نیست.';
    } else {

        if (!file_exists($file)) {
            file_put_contents($file, '[]');
        }

        $news = json_decode(file_get_contents($file), true);

        if (!is_array($news)) {
            $news = [];
        }

        $duplicate = false;

        foreach ($news as $item) {
            if (mb_strtolower(trim($item['title'] ?? '')) === mb_strtolower($title)) {
                $duplicate = true;
                break;
            }
        }

        if ($duplicate) {
            $message = 'این عنوان قبلاً ثبت شده است.';
        } else {

            $newNews = [
                    'title' => $title,
                    'content' => $content,
                    'category' => $category,
                    'source' => $source
            ];

            $news[] = $newNews;

            file_put_contents(
                    $file,
                    json_encode($news, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT),
                    LOCK_EX
            );

            $message = 'خبر با موفقیت ثبت شد.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <title>ثبت خبر جدید</title>
</head>

<body>

<h1>ثبت خبر جدید</h1>

<?php if ($message !== ''): ?>
    <p><?php echo htmlspecialchars($message); ?></p>
<?php endif; ?>

<form method="POST">

    <label>عنوان خبر:</label>
    <br>
    <input type="text" name="title" required>
    <br><br>

    <label>متن خبر:</label>
    <br>
    <textarea name="content" required></textarea>
    <br><br>

    <label>دسته‌بندی:</label>
    <br>

    <select name="category" required>
        <option value="">انتخاب کنید</option>
        <option value="علمی">علمی</option>
        <option value="ورزشی">ورزشی</option>
        <option value="فناوری">فناوری</option>
        <option value="دانشگاهی">دانشگاهی</option>
    </select>

    <br><br>

    <label>منبع خبر (اختیاری):</label>
    <br>
    <input type="url" name="source">
    <br><br>

    <button type="submit">ثبت خبر</button>

</form>

<br>

<a href="index.php">بازگشت به صفحه اصلی</a>

</body>
</html>