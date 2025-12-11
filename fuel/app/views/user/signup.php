<!DOCTYPE html>
<html lang="ja">
<head>
    <link rel="stylesheet" href="/assets/css/common.css">
    <link rel="stylesheet" href="/assets/css/signup.css">

    <meta charset="UTF-8">
    <title>会員登録</title>
</head>
<body>
    <h1 class="page-title">会員登録</h1>

    <?php if (isset($error)): ?>
        <p style="color:red;"><?= htmlspecialchars($error, ENT_QUOTES) ?></p>
    <?php endif; ?>

    <div class="form-wrapper">

        <form action="<?= Uri::create('user/signup') ?>" method="post">
            <input type="hidden" name="fuel_csrf_token" value="<?= Security::fetch_token(); ?>">

            <label>ユーザー名:
                <input type="text" name="username" value="<?= isset($username) ? htmlspecialchars($username, ENT_QUOTES) : '' ?>">
            </label><br>

            <label>パスワード:
                <input type="password" name="password">
            </label><br>

            <button class="signup-btn" type="submit">登録</button>
        </form>
    </div>

    <p class="login">
        すでにアカウントをお持ちですか？<a class="login-link" href="<?= Uri::create('user/login') ?>">ログインはこちら</a>
    </p>
</body>
</html>
