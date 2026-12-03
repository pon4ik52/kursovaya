<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#5b5b63">
    <title>Вход и регистрация — Стая</title>
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v=20261201-auth-page">
    <style>
        .auth-page{min-height:100vh;display:flex;flex-direction:column;background:#fff}
        .auth-brand{display:block;width:min(430px,72vw);margin:clamp(55px,12vh,185px) auto 0}
        .auth-brand img{width:100%;height:auto}
        .auth-main{flex:1;display:flex;justify-content:center;align-items:flex-start;padding:clamp(70px,12vh,175px) 20px 90px}
        .auth-box{width:min(100%,276px)}
        .auth-title{margin:0 0 70px;text-align:center;color:var(--graphite);font:54px/1.2 PacificoLocal,cursive}
        .auth-form{display:grid;gap:25px}
        .auth-form[hidden]{display:none}
        .auth-field{display:grid;gap:10px;color:var(--graphite);font:600 14px/1.2 MyriadLocal,CalibriLocal,sans-serif}
        .auth-field input{width:100%;height:52px;padding:0 18px;border:1px solid var(--graphite);border-radius:20px;background:#fff;color:#34343a;outline:none;font:15px CalibriLocal,Arial,sans-serif}
        .auth-field input:focus{border-color:#d6a800;box-shadow:0 0 0 3px rgba(243,195,59,.2)}
        .auth-submit{width:100%;min-height:52px;margin-top:3px;border:0;border-radius:20px;background:var(--graphite);color:#fff;font:700 15px MyriadLocal,CalibriLocal,sans-serif}
        .auth-submit:hover{background:#48484f}
        .auth-switch{display:block;margin:20px auto 0;padding:5px;border:0;background:transparent;color:var(--graphite);text-decoration:underline;text-underline-offset:3px;font:14px CalibriLocal,Arial,sans-serif}
        .auth-errors{margin:-35px 0 3px;color:#a33b37;font:14px/1.4 CalibriLocal,Arial,sans-serif}
        .auth-footer{margin-top:auto;min-height:150px;padding:30px max(6.5vw,25px);display:flex;justify-content:space-between;align-items:center;gap:25px;background:var(--graphite);color:#fff;font:16px CalibriLocal,Arial,sans-serif}
        .auth-footer-brand{display:grid;gap:15px}
        .auth-footer-brand strong{font:600 18px MyriadLocal,CalibriLocal,sans-serif}
        .auth-footer-right{display:grid;justify-items:end;gap:22px}
        .auth-social{display:flex;gap:14px}
        .auth-social a{display:grid;place-items:center;width:42px;height:42px;border-radius:12px;background:#fff;color:var(--graphite);font:700 13px MyriadLocal,CalibriLocal,sans-serif}
        .auth-back{position:absolute;top:24px;left:28px;color:var(--graphite);font:14px CalibriLocal,Arial,sans-serif}
        .auth-back:hover{text-decoration:underline}
        @media(max-width:640px){.auth-brand{margin-top:76px;width:min(310px,74vw)}.auth-main{padding:65px 20px 70px}.auth-title{font-size:44px;margin-bottom:48px}.auth-form{gap:20px}.auth-footer{min-height:120px;padding:22px 18px;font-size:12px}.auth-footer-brand strong{font-size:14px}.auth-footer-right{gap:14px}.auth-social a{width:34px;height:34px;border-radius:9px}.auth-back{top:14px;left:16px;font-size:12px}}
    </style>
</head>
<body class="auth-page">
    @php($authMode = old('auth_mode', request('mode') === 'register' ? 'register' : 'login'))
    <a class="auth-back" href="{{ route('home') }}">← На главную</a>
    <a class="auth-brand" href="{{ route('home') }}" aria-label="Стая — на главную">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Стая — груминг-центр">
    </a>

    <main class="auth-main">
        <div class="auth-box">
            <h1 class="auth-title" id="auth-title">{{ $authMode === 'register' ? 'Регистрация' : 'Вход' }}</h1>

            @if (session('status'))
                <div class="auth-errors" role="status" style="margin:-44px 0 24px;color:#367348;text-align:center">{{ session('status') }}</div>
            @endif

            <form class="auth-form" id="login-form" method="POST" action="{{ route('login.store') }}" @if ($authMode === 'register') hidden @endif>
                @csrf
                <input type="hidden" name="auth_mode" value="login">
                @if ($errors->any() && $authMode === 'login')
                    <div class="auth-errors" role="alert">{{ $errors->first() }}</div>
                @endif
                <label class="auth-field">E-mail<input type="email" name="email" value="{{ old('email') }}" placeholder="ivan@yandex.ru" autocomplete="email" required></label>
                <label class="auth-field">Пароль<input type="password" name="password" placeholder="Ваш пароль" autocomplete="current-password" required></label>
                <button class="auth-submit" type="submit">ВОЙТИ</button>
            </form>

            <form class="auth-form" id="register-form" method="POST" action="{{ route('register.store') }}" @if ($authMode !== 'register') hidden @endif>
                @csrf
                <input type="hidden" name="auth_mode" value="register">
                @if ($errors->any() && $authMode === 'register')
                    <div class="auth-errors" role="alert">{{ $errors->first() }}</div>
                @endif
                <label class="auth-field">ФИО<input type="text" name="name" value="{{ old('name') }}" placeholder="Иванов Иван Иванович" autocomplete="name" maxlength="255" required></label>
                <label class="auth-field">E-mail<input type="email" name="email" value="{{ old('email') }}" placeholder="ivan@yandex.ru" autocomplete="email" required></label>
                <label class="auth-field">Пароль<input type="password" name="password" placeholder="Не менее 8 символов" autocomplete="new-password" minlength="8" required></label>
                <label class="auth-field">Повторите пароль<input type="password" name="password_confirmation" placeholder="Повторите пароль" autocomplete="new-password" minlength="8" required></label>
                <button class="auth-submit" type="submit">ЗАРЕГИСТРИРОВАТЬСЯ</button>
            </form>

            <button class="auth-switch" id="auth-switch" type="button" aria-controls="login-form register-form">
                {{ $authMode === 'register' ? 'Уже есть аккаунт? Войти' : 'Зарегистрироваться' }}
            </button>
        </div>
    </main>

    <footer class="auth-footer">
        <div class="auth-footer-brand"><strong>Стая - Груминг центр</strong><span>◷ Ежедневно, 10:00–20:00</span></div>
        <div class="auth-footer-right">
            <div class="auth-social" aria-label="Социальные сети">
                <a href="https://vk.ru/stajanv" target="_blank" rel="noopener noreferrer" aria-label="ВКонтакте">VK</a>
                <a href="https://max.ru/id860319343940_biz" target="_blank" rel="noopener noreferrer" aria-label="MAX">MAX</a>
            </div>
            <span>© {{ date('Y') }} Стая. Все права защищены.</span>
        </div>
    </footer>

    <script>
        (() => {
            const title = document.querySelector('#auth-title');
            const loginForm = document.querySelector('#login-form');
            const registerForm = document.querySelector('#register-form');
            const switchButton = document.querySelector('#auth-switch');
            let mode = @json($authMode);
            switchButton.addEventListener('click', () => {
                mode = mode === 'login' ? 'register' : 'login';
                loginForm.hidden = mode !== 'login';
                registerForm.hidden = mode !== 'register';
                title.textContent = mode === 'login' ? 'Вход' : 'Регистрация';
                switchButton.textContent = mode === 'login' ? 'Зарегистрироваться' : 'Уже есть аккаунт? Войти';
            });
        })();
    </script>
</body>
</html>
