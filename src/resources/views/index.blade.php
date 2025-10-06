<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Form</title>
    <link rel="stylesheet"  href="{{ asset('css/index.css')}}">
</head>


<body>
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/">
            New Contact Form
            </a>
        </div>
    </header>
    
    <main>
        <div class="main__content__all">
            <div class=main__title>
                <h2 class="main__title__text">お問い合わせ</h2>
            </div>
            <form>
                <div class="main__content">
                    <div class="main__content__name">
                        お名前
                    <div>
                    <div class="main__content__name__sub">
                        必須
                    </div>
                    <input class="main__content__input" type="text" name="text" placeholder="テスト太郎">
                </div>
                <div class="main__content">
                    <div class="main__content__name">
                        メールアドレス
                    <div>
                    <div class="main__content__name__sub">
                        必須
                    </div>
                    <input class="main__content__input" type="email" name="email" placeholder="test@example.com">
                </div>
                <div class="main__content">
                    <div class="main__content__name">
                        電話番号
                    <div>
                    <div class="main__content__name__sub">
                        必須
                    </div>
                    <input class="main__content__input" type="tel" name="tel" placeholder="09011112222">
                </div>
                <div class="main__content">
                    <div class="main__content__name">
                        お問い合わせ内容
                    </div>
                    <textarea class="main__content__input" name="contact" placeholder="資料をいただきたいです"></textarea>
                </div>
                <div class="main__content">
                <button class="main__content__button" type="sbumit">
                    送信
                </button>
            </form>
        </div>
    </main>

</body>
</html>