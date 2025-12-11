<!DOCTYPE html>
<html lang="ja">
<head>
    <link rel="stylesheet" href="/assets/css/common.css">
    <link rel="stylesheet" href="/assets/css/new.css">

    <meta charset="UTF-8">
    <title>メモ新規作成</title>
</head>
<body>
    <h1 class="page-title">メモ新規作成</h1>
    <p><a class="back" href="<?= Uri::create('memo') ?>">←戻る</a></p>


    <form action="<?= Uri::create('memo/create') ?>" method="post">
        <input type="hidden" name="fuel_csrf_token" value="<?= Security::fetch_token(); ?>">

        <p>
            <label>タイトル：</label><br>
            <input type="text" name="title">
        </p>

        <p>
            <label>内容：</label><br>
            <textarea name="memo" rows="10" cols="50"></textarea>
        </p>

        <p>
            <button class="keep-btn" type="submit">保存</button>
        </p>
    </form>
    <?php if (!empty($errors)): ?>
        <ul class="error-list">
            <?php foreach ($errors as $e): ?>
                <li style="color:red;"><?php echo $e; ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>


</body>
</html>
