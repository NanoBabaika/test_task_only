<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход</title>
    <link rel="stylesheet" href="./static/css/login.css">
    <script src="https://smartcaptcha.yandexcloud.net/captcha.js" defer></script>
</head>
<body>
    <div class="login-container">
        <h1>Вход</h1>

        <?php if (!empty($errors)): ?>
            <?php include 'errors.tpl'; ?>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="login">Телефон или Email</label>
                <input type="text" name="login" value="<?= isset($data['login']) ? htmlspecialchars($data['login']) : '' ?>" required placeholder="+7 (999) 123-45-67 или example@mail.ru">
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password" name="password" required>
            </div>

            <!-- Контейнер для капчи Yandex SmartCaptcha-->
            <div id="captcha-container" 
                style="height: 100px"
                class="smart-captcha" 
                data-sitekey="вставьте_значение_ключа">
                <input type="hidden" name="smart-token" value="">
            </div>

            <button name="submit" type="submit">Войти</button>
        </form>

        <div class="register-link">
            <a href="/registration">Нет аккаунта? Зарегистрироваться</a>
        </div>
    </div>
</body>
</html>