<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="./static/css/register.css">

</head>
<body>
    <div class="register-container">
        <h1>Регистрация</h1>

        <?php if (!empty($errors)): ?>
            <?php include ROOT_PATH . '/templates/errors.tpl'; ?>
        <?php endif; ?>

        <form method="post" action="/registration">
            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text"  name="name" value="<?= isset($data['name']) ? htmlspecialchars($data['name']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="tel"  name="phone" value="<?= isset($data['phone']) ? htmlspecialchars($data['phone']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email"  name="email" value="<?= isset($data['email']) ? htmlspecialchars($data['email']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Пароль</label>
                <input type="password"  name="password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Повторите пароль</label>
                <input type="password"  name="confirm_password" required>
            </div>
            <button name="submit" type="submit">Зарегистрироваться</button>
        </form>

        <div class="login-link">
            <a href="/login">Уже есть аккаунт? Войти</a>
        </div>
    </div>
</body>
</html>