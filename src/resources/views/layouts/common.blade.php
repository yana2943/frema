<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coachtech Free Market</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    @yield('css')
</head>

<body>
    <header class="header">
        <div class="header__inner">
            <div class="header__logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('images/logo.svg') }}" alt="ロゴ">
                </a>
            </div>
            <div class="header__search">
                <div class="header__search-form">
                    <form class="search-form__inner" action="{{ route('home') }}" method="get">
                        @csrf
                        <input type="text" name="name" placeholder="　なにをお探しですか？" value="{{ request('name') }}">
                    </form>
                </div>
            </div>
            <nav>
                <ul class="header-nav">
                    @auth
                    <li>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <button type="submit" class="logout-link">ログアウト</button>
                        </form>
                    </li>
                    @else
                    <li><a href="/login" class="login-link">ログイン</a></li>
                    @endauth
                    <li><a href="/mypage" class="mypage-link">マイページ</a></li>
                </ul>
            </nav>
            <form class="form" action="/sell" method="get">
                @csrf
                <button type="submit" class="header-nav__button" >出品</button>
            </form>
        </div>
    </header>

    <main>
        @yield('content')
        @yield('scripts')
    </main>
</body>
</html>