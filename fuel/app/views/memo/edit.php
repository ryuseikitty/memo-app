<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="/assets/css/common.css">
    <link rel="stylesheet" href="/assets/css/edit.css">

    <meta charset="UTF-8">
    <title><?php echo isset($memo) ? '編集' : '新規作成'; ?>メモ</title>
</head>
<body>
    <h1 class="page-title"><?php echo isset($memo) ? '編集' : '新規作成'; ?>メモ</h1>
    <form action="<?php echo isset($memo) ? '/memo/update/'.$memo['id'] : '/memo/create'; ?>" method="post">
        <input type="hidden" name="fuel_csrf_token" value="<?= Security::fetch_token(); ?>">

        <label>タイトル: <input type="text" name="title" value="<?php echo isset($memo) ? htmlspecialchars($memo['title'], ENT_QUOTES, 'UTF-8') : ''; ?>"></label><br>
        <label>内容: <textarea name="memo"><?php echo isset($memo) ? htmlspecialchars($memo['memo'], ENT_QUOTES, 'UTF-8') : ''; ?></textarea></label><br>
        <button class="keep-btn" type="submit">保存</button>
        <a class= "delete" href="/memo">破棄</a>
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
