<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="/assets/css/common.css">
    <link rel="stylesheet" href="/assets/css/view.css">

    <meta charset="UTF-8">
    <title>メモ閲覧</title>
</head>
<body>
    <p>
        <a class="back" href="/memo">←戻る</a>
        <a class="edit" href="/memo/edit/<?php echo $memo['id']; ?>">✏️ 編集</a>
    </p>

    <form action="/memo/delete/<?= $memo['id'] ?>" method="post" style="display:inline;">
        <input type="hidden"
            name="<?= Config::get('security.csrf_token_key', 'fuel_csrf_token'); ?>"
            value="<?= Security::fetch_token(); ?>">

        <button  class = "delete" type="submit" onclick="return confirm('削除しますか？')">
            🗑️ 削除
        </button>
    </form>




    <h1><?php echo htmlspecialchars($memo['title'], ENT_QUOTES, 'UTF-8'); ?></h1>
    <p><?php echo nl2br(htmlspecialchars($memo['memo'], ENT_QUOTES, 'UTF-8')); ?></p>

</body>
</html>
