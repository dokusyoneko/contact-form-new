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
            <form class="form" action="/contacts/confirm" method="post">
                @csrf
                <div class="main__content">
                    <div class="main__content__title">
                        <span class="main__content__name">
                            お名前
                        </span>
                        <span class="main__content__name__sub">
                            必須
                        </span>
                    </div>
                    <div class="main__content__input">
                        <input  type="text" name="name" placeholder="テスト太郎" value="{{ old('name') }}" />
                        <div class="form__error">
                            @error('name')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="main__content">
                    <div class="main__content__title">
                        <span class="main__content__name">
                            メールアドレス
                        </span>
                        <span class="main__content__name__sub">
                            必須
                        </span>
                    </div>
                    <div class="main__content__input">
                        <input type="email" name="email" placeholder="test@example.com" value="{{ old('email') }}" />
                        <div class="form__error">
                            @error('email')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>

                </div>
                <div class="main__content">
                    <div class="main__content__title">
                        <span class="main__content__name">
                            電話番号
                        </span>
                        <span class="main__content__name__sub">
                            必須
                        </span>
                    </div>
                    <div class="main__content__input">
                        <input type="tel" name="tel" placeholder="09011112222" value="{{ old('tel') }}" />
                        <div class="form__error">
                            @error('tel')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="main__content">
                    <div class="main__content__title">
                        <span class="main__content__name">
                            お問い合わせ内容
                        </span>
                    </div>
                    <div class="main__content__input">
                        <textarea name="contact" placeholder="資料をいただきたいです"></textarea>
                    </div>   
                </div>
                <div class="main__button">
                    <button class="main__content__button" type="sbumit">
                        送信
                    </button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>