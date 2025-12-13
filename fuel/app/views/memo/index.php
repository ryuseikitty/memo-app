<!DOCTYPE html>
<html lang="ja">
<head>
    <link rel="stylesheet" href="/assets/css/common.css">
    <link rel="stylesheet" href="/assets/css/index.css">
    <meta charset="UTF-8">
    <title>ホーム - メモ一覧</title>
    <script src="https://cdn.jsdelivr.net/npm/knockout@3.5.1/build/output/knockout-latest.js"></script>
    </head>
<body>
    <h1 class="page-title">メモ一覧</h1>
    <div class="btns">
        <p class="create">
            <a class="create-btn" href="<?= Uri::create('memo/new') ?>">＋ 新規作成</a>
        </p>
        <p class="logout">
            <a class="logout-btn" href="<?= Uri::create('user/logout') ?>">ログアウト</a>
        </p>
    </div>

    <table class="memo-table">
        <tr>
            <th>タイトル</th>
            <th>内容</th>
            <th>最終更新</th>
            <th>削除</th>
        </tr>
        <tbody data-bind="foreach: memos">
            <tr class="click-row"
                data-bind="click: function(){ window.location = '/memo/view/' + id }">

                <td data-bind="text: title"></td>
                <td data-bind="text: memo"></td>
                <td data-bind="text: updated_at"></td>

                <td>
                    <button
                        data-bind="click: function(data, event) {
                            event.stopPropagation();
                            $parent.deleteMemo(data);
                        }">
                        削除
                    </button>
                </td>

            </tr>
        </tbody>

    </table>

    <script>
    function Memo(data) {
        this.id = data.id;
        this.title = data.title;
        this.memo = (data.memo || '').substring(0, 30) + '...';
        this.updated_at = data.updated_at;
    }

    function ViewModel() {
        var self = this;
        self.memos = ko.observableArray([]);

        var initialMemos = <?= json_encode($memos) ?>;
        initialMemos.forEach(function(m) {
            self.memos.push(new Memo(m));
        });

        self.deleteMemo = function(memo) {
            if (!confirm('削除しますか？')) return;

            fetch('/memo/delete/' + memo.id, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'fuel_csrf_token=<?= Security::fetch_token() ?>'
            })
            .then(function(res) {
                if (res.ok) {
                    self.memos.remove(memo);
                } else {
                    alert('削除に失敗しました');
                }
            });
        };
    }

    ko.applyBindings(new ViewModel());
    </script>


</body>
</html>
<script>
    console.log("KO loaded?", typeof ko !== 'undefined');
</script>
