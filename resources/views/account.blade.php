<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4c43d">
    <title>Личный кабинет — Стая</title>
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v=20261203-account">
    <link rel="stylesheet" href="{{ asset('assets/css/account.css') }}?v=20261203">
</head>
<body class="account-page">
    <header class="account-header">
        <a class="account-brand" href="{{ route('home') }}"><img src="{{ asset('assets/images/logo.png') }}" alt="Стая — на главную"></a>
        <nav aria-label="Навигация личного кабинета">
            <a href="{{ route('home') }}">На главную</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Выйти</button></form>
        </nav>
    </header>

    <main class="account-main">
        <div class="account-heading">
            <div><p class="account-eyebrow">Груминг-центр «Стая»</p><h1>Личный кабинет</h1><p>Здравствуйте, {{ auth()->user()->name }}. Здесь отображаются ваши заявки и их статусы.</p></div>
            <a class="account-new-booking" href="{{ route('home') }}#booking">Записать питомца</a>
        </div>

        @if (session('booking_success'))
            <div class="account-notice">{{ session('booking_success') }}</div>
        @endif

        @if ($bookings->isEmpty())
            <section class="account-empty">
                <h2>Заявок пока нет</h2>
                <p>Когда вы отправите заявку, здесь появятся данные о записи и её статус.</p>
                <a class="account-new-booking" href="{{ route('home') }}#booking">Оставить заявку</a>
            </section>
        @else
            <section class="account-bookings" aria-label="Мои заявки">
                @foreach ($bookings as $booking)
                    <article class="account-booking">
                        <div class="account-booking-top"><strong>Заявка №{{ $booking->id }}</strong><time datetime="{{ $booking->created_at?->toIso8601String() }}">{{ $booking->created_at?->format('d.m.Y, H:i') }}</time></div>
                        <dl>
                            <div><dt>Питомец</dt><dd>{{ $booking->breed?->name ?? 'Порода не указана' }}</dd></div>
                            <div><dt>Город</dt><dd>{{ $booking->city }}</dd></div>
                            <div><dt>Телефон</dt><dd>{{ $booking->phone }}</dd></div>
                            <div><dt>Статус</dt><dd><span class="account-status {{ \Illuminate\Support\Str::slug($booking->status) }}">{{ $booking->status }}</span></dd></div>
                        </dl>
                    </article>
                @endforeach
            </section>
            <div class="account-pagination">{{ $bookings->links() }}</div>
        @endif
    </main>

    <footer class="account-footer"><span>Стая — груминг-центр</span><a href="{{ route('home') }}#contacts">Контакты</a></footer>
</body>
</html>
