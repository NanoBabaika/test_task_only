<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мой профиль</title>
    <link rel="stylesheet" href="./static/css/profile.css">
</head>
<body>
    <div class="profile-container">
        <h1>Мой профиль</h1>

        <?php if (!empty($errors)): ?>
            <?php include 'errors.tpl'; ?>
        <?php endif; ?>

        <?php if (!empty($success_messages)): ?>
            <?php include 'success.tpl'; ?>
        <?php endif; ?>
 
        <form method="post" action="">
            <div class="form-group">
                <label for="name">Имя</label>
                <input type="text"  name="name" value="<?= isset($user['username']) ? htmlspecialchars($user['username']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Телефон</label>
                <input type="tel"  name="phone" value="<?= isset($user['phone']) ? htmlspecialchars($user['phone']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email"  name="email" value="<?= isset($user['email']) ? htmlspecialchars($user['email']) : '' ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Новый пароль</label>
                <input type="password"  name="password">
                <div class="password-note">Оставьте пустым, если не хотите менять пароль</div>
            </div>
            <div class="form-group">
                <label for="confirm_password">Подтверждение нового пароля</label>
                <input type="password" name="confirm_password">
            </div>
            <button name="save_changes" type="submit">Сохранить изменения</button>
        </form>

        <div class="info-message">
             <a href="/logout">Выйти из системы</a>
        </div>
    </div>
</body>
</html>
