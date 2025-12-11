<!DOCTYPE html>
<html lang="ja">
<head>
    <link rel="stylesheet" href="/assets/css/common.css">
    <link rel="stylesheet" href="/assets/css/login.css">

    <meta charset="UTF-8">
    <title>ログイン</title>
</head>
<body>
    <h1 class="page-title">ログイン</h1>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error, ENT_QUOTES) ?></p>
    <?php endif; ?>
    <div class="form-wrapper">

        <form action="<?= Uri::create('user/login') ?>" method="post">
            <input type="hidden" name="fuel_csrf_token" value="<?= Security::fetch_token(); ?>">

            <label>ユーザー名:
                <input type="text" name="username" value="<?= isset($username) ? htmlspecialchars($username, ENT_QUOTES) : '' ?>">
            </label><br>

            <label>パスワード:
                <input type="password" name="password">
            </label><br>

            <button class="login-btn" type="submit">ログイン</button>
        </form>
    </div>
    <p class="signup">
        登録がまだの方は<a class="signup-link" href="<?= Uri::create('user/signup') ?>">こちら</a>
    </p>
</body>
</html>
