<?php

$errors = [];
$success = false;

$genders = [
    'male' => 'مرد',
    'female' => 'زن'
];

$interests = [
    'programming' => 'برنامه‌نویسی',
    'sports' => 'ورزش',
    'music' => 'موسیقی'
];

$name = '';
$email = '';
$password = '';
$confirm = '';
$gender = '';
$selected = [];
$agree = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $selected = $_POST['interests'] ?? [];
    $agree = $_POST['agree'] ?? '';

    // بررسی نام
    if (mb_strlen($name) < 3 || mb_strlen($name) > 50) {
        $errors['name'] = 'نام باید بین ۳ تا ۵۰ نویسه باشد.';
    }

    // بررسی ایمیل
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'ایمیل معتبر نیست.';
    }

    // بررسی رمز عبور
    if (strlen($password) < 8) {
        $errors['password'] = 'رمز باید حداقل ۸ نویسه باشد.';
    }

    if (!preg_match('/[A-Za-z]/', $password)) {
        $errors['password'] = 'رمز باید حداقل یک حرف انگلیسی داشته باشد.';
    }

    if (!preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'رمز باید حداقل یک عدد داشته باشد.';
    }

    // بررسی تکرار رمز
    if ($confirm !== $password) {
        $errors['confirm'] = 'تکرار رمز با رمز اصلی یکسان نیست.';
    }

    // بررسی جنسیت
    if (!array_key_exists($gender, $genders)) {
        $errors['gender'] = 'جنسیت انتخاب‌شده معتبر نیست.';
    }

    // بررسی علاقه‌مندی‌ها
    if (!is_array($selected)) {
        $selected = [];
        $errors['interests'] = 'اطلاعات علاقه‌مندی نامعتبر است.';
    } elseif (count($selected) === 0) {
        $errors['interests'] = 'حداقل یک علاقه‌مندی انتخاب کنید.';
    } elseif (count(array_diff($selected, array_keys($interests))) > 0) {
        $errors['interests'] = 'یکی از علاقه‌مندی‌ها نامعتبر است.';
    }

    // بررسی تأیید قوانین
    if ($agree !== '1') {
        $errors['agree'] = 'تأیید قوانین الزامی است.';
    }

    $success = count($errors) === 0;
}

?>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>فرم ثبت‌نام</title>
</head>
<body>

<h1>فرم ثبت‌نام</h1>

<form method="post" novalidate>

    <label>نام:</label>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($name); ?>">

    <?php if (isset($errors['name'])): ?>
        <p><?php echo $errors['name']; ?></p>
    <?php endif; ?>

    <br><br>

    <label>ایمیل:</label>
    <input type="email" name="email"
           value="<?php echo htmlspecialchars($email); ?>">

    <?php if (isset($errors['email'])): ?>
        <p><?php echo $errors['email']; ?></p>
    <?php endif; ?>

    <br><br>

    <label>رمز عبور:</label>
    <input type="password" name="password">

    <?php if (isset($errors['password'])): ?>
        <p><?php echo $errors['password']; ?></p>
    <?php endif; ?>

    <br><br>

    <label>تکرار رمز عبور:</label>
    <input type="password" name="confirm">

    <?php if (isset($errors['confirm'])): ?>
        <p><?php echo $errors['confirm']; ?></p>
    <?php endif; ?>

    <br><br>

    <label>جنسیت:</label>

    <?php foreach ($genders as $key => $value): ?>
        <label>
            <input type="radio" name="gender"
                   value="<?php echo $key; ?>"
                   <?php if ($gender === $key) echo 'checked'; ?>>
            <?php echo $value; ?>
        </label>
    <?php endforeach; ?>

    <?php if (isset($errors['gender'])): ?>
        <p><?php echo $errors['gender']; ?></p>
    <?php endif; ?>

    <br><br>

    <label>علاقه‌مندی‌ها:</label>

    <?php foreach ($interests as $key => $value): ?>
        <label>
            <input type="checkbox" name="interests[]"
                   value="<?php echo $key; ?>"
                   <?php if (in_array($key, $selected)) echo 'checked'; ?>>
            <?php echo $value; ?>
        </label>
    <?php endforeach; ?>
    <?php if (isset($errors['interests'])): ?>
        <p><?php echo $errors['interests']; ?></p>
    <?php endif; ?>

    <br><br>

    <label>
        <input type="checkbox" name="agree" value="1"
                <?php if ($agree === '1') echo 'checked'; ?>>
        قوانین را می‌پذیرم
    </label>

    <?php if (isset($errors['agree'])): ?>
        <p><?php echo $errors['agree']; ?></p>
    <?php endif; ?>

    <br><br>

    <button type="submit">ارسال فرم</button>

</form>

<?php if ($success): ?>

    <h2>اطلاعات با موفقیت اعتبارسنجی شدند.</h2>

    <p>نام: <?php echo htmlspecialchars($name); ?></p>
    <p>ایمیل: <?php echo htmlspecialchars($email); ?></p>
    <p>جنسیت: <?php echo htmlspecialchars($genders[$gender]); ?></p>

    <p>علاقه‌مندی‌ها:</p>

    <?php foreach ($selected as $item): ?>
        <p><?php echo htmlspecialchars($interests[$item]); ?></p>
    <?php endforeach; ?>

<?php endif; ?>

</body>
</html>
