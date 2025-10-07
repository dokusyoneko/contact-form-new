<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Form</title>
    <link rel="stylesheet"  href="{{ asset('css/confirm.css')}}">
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
                <h2 class="main__title__text">お問い合わせ内容確認</h2>
            </div>
            <form action="/contacts/completion" method="post">
                @csrf
                <div class="main__content__table">
                    <table class="main__content__table__inner">
                        <tr class="main__content__table__row">
                            <th class="main__content__table__header">お名前</th>
                            <td class="main__content__table__data"><input type="text" name="name" value="{{ $contact['name']}}" readonly /></td>
                        </tr>
                        <tr class="main__content__table__row">
                            <th class="main__content__table__header">メールアドレス</th>
                            <td class="main__content__table__data"><input type="text" name="email" value="{{ $contact['email']}}" readonly></td>
                        </tr>
                        <tr class="main__content__table__row">
                            <th class="main__content__table__header">電話番号</th>
                            <td class="main__content__table__data"><input type="text" name="tel" value="{{ $contact['tel']}}" readonly></td>
                        </tr>
                        <tr class="main__content__table__row">
                            <th class="main__content__table__header">お問い合わせ内容</th>
                            <td class="main__content__table__data"><input type="text" name="contact" value="{{ $contact['contact']}}" readonly></td>
                        </tr>
                    </table>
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