<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4c43d">
    <meta name="description" content="Груминг-центр «Стая»: бережный уход, стрижки и процедуры для собак, кошек и кроликов.">
    <title>Стая — груминг-центр</title>
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v=20261201-auth-text-link">
    <script src="{{ asset('assets/js/site.js') }}?v=20261201-auth-text-link" defer></script>
</head>
<body>
<header class="header">
    <a class="brand" href="#top" aria-label="Стая — главная">
        <img src="{{ asset('assets/images/logo.png') }}" alt="Стая — груминг-центр">
    </a>
    <button class="menu-button" type="button" aria-label="Открыть меню" aria-expanded="false" aria-controls="main-nav">
        <span></span><span></span><span></span>
    </button>
    <nav class="navigation" id="main-nav" aria-label="Основная навигация">
        <a href="#services">Услуги</a>
        <a href="#about">О нас</a>
        <a href="#discounts">Скидки</a>
        <a href="#specialists">Специалисты</a>
        <a href="#contacts">Контакты</a>
        @auth
            <form method="POST" action="{{ route('logout') }}" class="header-auth-form">
                @csrf
                <button class="header-auth" type="submit">Выйти</button>
            </form>
        @else
            <a class="header-auth" href="{{ route('login') }}">Вход / регистрация</a>
        @endauth
    </nav>
</header>

<main id="top">
    <section class="hero page-width">
        <div class="hero-top">
            <p class="slogan">Любовь — это<br>ответственность</p>
            <a class="button button-yellow" href="#booking">Записаться</a>
        </div>
        <img class="hero-image" src="{{ asset('assets/images/hero-grooming.png') }}" alt="Грумер и ухоженный йоркширский терьер в салоне">
    </section>

    <section class="section services page-width" id="services">
        <h1 class="script-title">Наши услуги</h1>
        <div class="service-tools">
            <div class="pet-tabs" role="tablist" aria-label="Выберите питомца">
                <button class="pet-tab is-active" type="button" role="tab" aria-selected="true" data-pet="dogs">Собаки <span class="paw" aria-hidden="true"></span></button>
                <button class="pet-tab" type="button" role="tab" aria-selected="false" data-pet="small">Кошки и кролики</button>
            </div>
            <label class="service-search">
                <span class="visually-hidden">Найти услугу или породу</span>
                <input type="search" id="service-search" list="dog-breed-suggestions" autocomplete="off" placeholder="Найди своего питомца ...">
                <span class="search-icon" aria-hidden="true"></span>
            </label>
            @php
                $breedImages = [
                    'Алабай' => 'assets/images/breeds/alabai.png',
                    'Амстафф' => 'assets/images/breeds/amstaff.png',
                    'Аусси' => 'assets/images/breeds/aussi.png',
                    'Бассет-хаунд' => 'assets/images/breeds/basset-hound.png',
                    'Бигль' => 'assets/images/breeds/beagle.png',
                    'Бишон-фризе' => 'assets/images/breeds/bichon-frise.png',
                    'Бульдог' => 'assets/images/breeds/bulldog.png',
                    'Бультерьер' => 'assets/images/breeds/bullterrier.png',
                    'Венгерская выжла' => 'assets/images/breeds/hungarian-vizsla.png',
                    'Вест-хайленд-уайт-терьер' => 'assets/images/breeds/westie.png',
                    'Вольфшпиц' => 'assets/images/breeds/wolfspitz.png',
                    'Гриффон' => 'assets/images/breeds/griffon.png',
                    'Джек-рассел-терьер' => 'assets/images/breeds/jack-russell.png',
                    'Доберман' => 'assets/images/breeds/doberman.png',
                    'Дратхаар' => 'assets/images/breeds/drathaar.png',
                    'Золотистый ретривер' => 'assets/images/breeds/golden-retriever.png',
                    'Йорк' => 'assets/images/breeds/york.png',
                    'Кане-корсо' => 'assets/images/breeds/cane-corso.png',
                    'Карело-финская лайка' => 'assets/images/breeds/laika.png',
                    'Китайская хохлатая голая' => 'assets/images/breeds/chinese-crested-hairless.png',
                    'Китайская хохлатая пуховая' => 'assets/images/breeds/chinese-crested-powderpuff.png',
                    'Колли' => 'assets/images/breeds/collie.png',
                    'Корги' => 'assets/images/breeds/corgi.png',
                    'Лабрадор' => 'assets/images/breeds/labrador.png',
                    'Лайка' => 'assets/images/breeds/laika.png',
                    'Мальтийская болонка' => 'assets/images/breeds/maltese.png',
                    'Мальтипу' => 'assets/images/breeds/maltipoo.png',
                    'Мастиф' => 'assets/images/breeds/mastiff.png',
                    'Тибетский мастиф' => 'assets/images/breeds/tibetan-mastiff.png',
                    'Миттельшнауцер' => 'assets/images/breeds/mittel-schnauzer.png',
                    'Цвергшнауцер' => 'assets/images/breeds/mittel-schnauzer.png',
                    'Мопс' => 'assets/images/breeds/pug.png',
                    'Ньюфаундленд' => 'assets/images/breeds/newfoundland.png',
                    'Овчарка длинношерстная' => 'assets/images/breeds/german-shepherd-long.png',
                    'Овчарка короткошерстная' => 'assets/images/breeds/german-shepherd-short.png',
                    'Папийон' => 'assets/images/breeds/papillon.png',
                    'Пекинес' => 'assets/images/breeds/pekingese.png',
                    'Пинчер' => 'assets/images/breeds/pinscher.png',
                    'Питбуль' => 'assets/images/breeds/pitbull.png',
                    'Пудель той' => 'assets/images/breeds/poodle-toy.png',
                    'Пудель карликовый' => 'assets/images/breeds/poodle-dwarf.png',
                    'Пудель малый' => 'assets/images/breeds/poodle-small.png',
                    'Пудель королевский' => 'assets/images/breeds/poodle-royal.png',
                    'Ризеншнауцер' => 'assets/images/breeds/giant-schnauzer.png',
                    'Ротвейлер' => 'assets/images/breeds/rottweiler.png',
                    'Самоед' => 'assets/images/breeds/samoyed.png',
                    'Сенбернар' => 'assets/images/breeds/saint-bernard.png',
                    'Сиба-ину' => 'assets/images/breeds/shiba-inu.png',
                    'Спаниель' => 'assets/images/breeds/spaniel.png',
                    'Стаффбуль' => 'assets/images/breeds/staffbull.png',
                    'Такса' => 'assets/images/breeds/dachshund.png',
                    'Той-терьер' => 'assets/images/breeds/toy-terrier.png',
                    'Французский бульдог' => 'assets/images/breeds/french-bulldog.png',
                    'Хаски' => 'assets/images/breeds/husky.png',
                    'Чау-чау' => 'assets/images/breeds/chow-chow.png',
                    'Черный русский терьер' => 'assets/images/breeds/black-russian-terrier.png',
                    'Чихуахуа' => 'assets/images/breeds/chihuahua.png',
                    'Ши-тцу' => 'assets/images/breeds/shih-tzu.png',
                    'Шпиц малого типа' => 'assets/images/breeds/spitz-types.png',
                    'Шпиц померанского типа' => 'assets/images/breeds/spitz-types.png',
                    'Шпиц японский' => 'assets/images/breeds/japanese-spitz.png',
                    'Ягдтерьер' => 'assets/images/breeds/jagdterrier.png',
                    'Японский хин' => 'assets/images/breeds/japanese-chin.png',
                    'Акита-ину' => 'assets/images/akita-inu.png',
                ];
            @endphp
            <datalist id="dog-breed-suggestions">
                @foreach ($breeds as $breed)
                    @php
                        $breedImageUrl = $breedImages[$breed->name] ?? match ($breed->animal_type) {
                            'cat' => 'assets/images/about-1.png',
                            'rabbit' => 'assets/images/about-4.png',
                            default => '',
                        };
                    @endphp
                    <option value="{{ $breed->name }}" data-pet="{{ $breed->animal_type }}" data-image-url="{{ $breedImageUrl ? asset($breedImageUrl) : '' }}"></option>
                @endforeach
            </datalist>
        </div>
        <div class="breed-feature" id="breed-feature">
            <img class="breed-image" id="breed-image" src="{{ asset('assets/images/akita-inu.png') }}" alt="Акита-ину">
            <div class="breed-image-placeholder" id="breed-image-placeholder" hidden>Фото этой породы пока нет</div>
            <div class="breed-heading"><strong id="breed-title">АКИТА-ИНУ</strong><span id="breed-subtitle">экспресс-линька</span></div>
            <div class="price-table-wrap" id="price-table-wrap">
                <table class="breed-price-table" id="breed-price-table">
                    <thead>
                        <tr><th>Услуга</th><th>Младший<br>грумер</th><th>Грумер</th><th>Старший<br>грумер</th><th>Топ-грумер</th></tr>
                    </thead>
                    <tbody></tbody>
                </table>
                <p class="price-empty" id="price-empty" hidden>Цены для этой породы пока не добавлены.</p>
            </div>
            <div class="small-pets-prices" id="small-pets-prices" hidden>
                <section class="small-pet-price">
                    <img class="small-pet-photo" src="{{ asset('assets/images/cats.png') }}" alt="Кошки разных пород">
                    <h3>Кошки</h3>
                    <div class="price-table-wrap">
                        <table class="breed-price-table">
                            <thead><tr><th>Услуга</th><th>Младший<br>грумер</th><th>Грумер</th><th>Старший<br>грумер</th><th>Топ-грумер</th></tr></thead>
                            <tbody id="cat-price-table"></tbody>
                        </table>
                        <p class="price-empty" id="cat-price-empty" hidden>Цены для кошек пока не добавлены.</p>
                    </div>
                </section>
                <section class="small-pet-price">
                    <img class="small-pet-photo" src="{{ asset('assets/images/rabbits.png') }}" alt="Кролики разных пород">
                    <h3>Кролики</h3>
                    <div class="price-table-wrap">
                        <table class="breed-price-table">
                            <thead><tr><th>Услуга</th><th>Младший<br>грумер</th><th>Грумер</th><th>Старший<br>грумер</th><th>Топ-грумер</th></tr></thead>
                            <tbody id="rabbit-price-table"></tbody>
                        </table>
                        <p class="price-empty" id="rabbit-price-empty" hidden>Цены для кроликов пока не добавлены.</p>
                    </div>
                </section>
            </div>
        </div>
        <script type="application/json" id="breed-price-data">{!! $breedPriceData->toJson(JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

        <h2 class="script-title additional-title">Дополнительно</h2>
        <div class="service-grid" id="service-grid">
            <article class="service-card" data-search="агрессивный питомец поведение персонал">
                <img src="{{ asset('assets/images/service-16.png') }}" alt="" loading="lazy">
                <div class="service-copy"><h3>Агрессивный питомец</h3><p>Требует больше усилий персонала, помощь других сотрудников, риск травмирования и повреждения оборудования</p></div><strong class="service-price">1 000</strong>
            </article>
            <article class="service-card" data-search="передержка после окончания смены">
                <img src="{{ asset('assets/images/service-17.png') }}" alt="" loading="lazy">
                <div class="service-copy"><h3>Передержка 30 минут</h3><p>Позволяет обеспечить комфортное пребывание животного после процедуры и избежать перегрузки салона</p></div><strong class="service-price">500<br><i>1 000 после окончания смены</i></strong>
            </article>
            <article class="service-card" data-search="креатив блеск тату выбривание узоров окрашивание шерсти">
                <img src="{{ asset('assets/images/service-21.png') }}" alt="" loading="lazy">
                <div class="service-copy"><h3>Креатив</h3><p>Блеск-тату<br>Выбривание узоров<br>Окрашивание шерсти (1 участок)</p></div><strong class="service-price">от 300<br>от 500<br>от 450–850</strong>
            </article>
            <article class="service-card" data-search="стрижка когтей кошкам собакам">
                <img src="{{ asset('assets/images/service-23.png') }}" alt="" loading="lazy">
                <div class="service-copy"><h3>Стрижка когтей</h3><p>Кошкам<br>Собакам</p></div><strong class="service-price">300<br>400</strong>
            </article>
            <article class="service-card" data-search="дополнительные процедуры комплекс железы лапы колтуны морда блохи маска">
                <img src="{{ asset('assets/images/service-20.png') }}" alt="" loading="lazy">
                <div class="service-copy"><h3>Дополнительные процедуры в комплексе</h3><p>Чистка параанальных желёз · Оформление попы / штанишек · Вычёсывание колтунов · Стрижка морды · Обработка от блох · Выбривание «пуделиных» лап · Маска для шерсти</p></div><strong class="service-price">400<br>450<br>500<br>500<br>500<br>600<br>500 / 700 / 900</strong>
            </article>
            <article class="service-card" data-search="услуги для красоты бритье интимной зоны ушей чистка ушей подушечки лап">
                <img src="{{ asset('assets/images/service-19.png') }}" alt="" loading="lazy">
                <div class="service-copy"><h3>Услуги для красоты</h3><p>Бритьё интимной зоны · Бритьё кончиков ушей · Чистка ушей · Выщипывание и чистка ушей · Выбривание шерсти подушечек лап</p></div><strong class="service-price">400<br>300<br>350<br>500<br>400</strong>
            </article>
            <article class="service-card" data-search="спа маска шерсть кошка">
                <img src="{{ asset('assets/images/service-22.png') }}" alt="" loading="lazy">
                <div class="service-copy"><h3>Спа-процедуры</h3><p>Бережный уход за шерстью и кожей, расслабляющие процедуры для кошек.</p></div><strong class="service-price">от 500</strong>
            </article>
            <article class="service-card" data-search="ультразвуковая чистка зубов">
                <img src="{{ asset('assets/images/service-18.png') }}" alt="" loading="lazy">
                <div class="service-copy"><h3>Ультразвуковая чистка зубов</h3><p>Стоимость зависит от состояния зубов и длительности процедуры.</p></div><strong class="service-price">от 2 000<br>до 3 500</strong>
            </article>
            <p class="no-results" id="no-results" hidden>По этому запросу услуг не найдено.</p>
        </div>
    </section>

    <section class="section about-section" id="about">
        <div class="page-width">
            <h2 class="script-title">О нас</h2>
            <div class="about-layout">
                <div class="about-gallery">
                    <img src="{{ asset('assets/images/about-1.png') }}" alt="Кошка после ухода в салоне" loading="lazy">
                    <img src="{{ asset('assets/images/about-2.png') }}" alt="Пушистая кошка на процедуре" loading="lazy">
                    <img src="{{ asset('assets/images/about-3.png') }}" alt="Собака в груминг-центре" loading="lazy">
                    <img src="{{ asset('assets/images/about-4.png') }}" alt="Маленькая собака во время купания" loading="lazy">
                </div>
                <div class="about-text">
                    <p>Мы — грумерский салон, где забота о питомце начинается с бережного отношения. Помогаем вашему питомцу выглядеть ухоженно и чувствовать себя комфортно: подбираем уход под тип шерсти, особенности породы и характер каждого гостя.</p>
                    <p>Для нас важны не только красивые стрижки, но и спокойствие малыша на каждом этапе. Мы работаем внимательно, без спешки и всегда учитываем пожелания хозяев.</p>
                    <p>Будем рады познакомиться с вами и вашим любимцем!</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section page-width discounts-section" id="discounts">
        <h2 class="script-title">Скидки</h2>
        <div class="discount-grid">
            <article class="discount-card"><img src="{{ asset('assets/images/discount-puppy.png') }}" alt="" loading="lazy"><div><strong>-10%</strong><p>Малышам в возрасте до<br>5 месяцев включительно</p></div></article>
            <article class="discount-card"><img src="{{ asset('assets/images/discount-family.png') }}" alt="" loading="lazy"><div><strong>-10%</strong><p>Запись двух и более питомцев<br>из одной семьи</p></div></article>
            <article class="discount-card"><img src="{{ asset('assets/images/discount-senior.png') }}" alt="" loading="lazy"><div><strong>-10%</strong><p>Лица достигшие пенсионного<br>возраста с инвалидностью<br>участники СВО</p></div></article>
            <article class="discount-card"><img src="{{ asset('assets/images/discount-return.png') }}" alt="" loading="lazy"><div><strong>-15%</strong><p>Повторный визит в течение<br>месяца на основные процедуры</p></div></article>
        </div>
    </section>

    <section class="section page-width specialists-section" id="specialists">
        <h2 class="script-title">Специалисты</h2>
        <div class="specialist-slider" data-specialist-slider>
            <div class="specialist-viewport" data-specialist-viewport tabindex="0" aria-label="Слайдер специалистов">
                <div class="specialist-grid" data-specialist-track>
                    @php
                        $specialists = [
                            ['name' => 'Кристина', 'title' => 'грумер эксперт', 'image' => 'specialist-kristina.png', 'photo_class' => 'kristina-photo', 'booking_url' => 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=864267'],
                            ['name' => 'Максим', 'title' => 'топ грумер', 'image' => 'specialist-maksim.png', 'photo_class' => 'maksim-photo', 'booking_url' => 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=1037529'],
                            ['name' => 'Катя', 'title' => 'старший грумер', 'image' => 'specialist-katya.png', 'photo_class' => 'katya-photo', 'booking_url' => 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=2833980'],
                            ['name' => 'Елена', 'title' => 'старший грумер', 'image' => 'specialist-elena.png', 'photo_class' => 'elena-photo', 'booking_url' => 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=3697642'],
                            ['name' => 'Мария', 'title' => 'младший грумер', 'image' => 'specialist-maria.png', 'photo_class' => 'maria-photo', 'booking_url' => 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=4455698'],
                            ['name' => 'Лиана', 'title' => 'младший грумер', 'image' => 'specialist-liana.png', 'photo_class' => 'liana-photo', 'booking_url' => 'https://dikidi.ru/371691?p=1.pi-mi&o=11&m=4507587'],
                            ['name' => 'Дина', 'title' => 'грумер', 'city' => 'г. Тюмень', 'image' => 'specialist-dina.png', 'photo_class' => 'dina-photo', 'booking_url' => 'https://dikidi.net/ru/profile/1699980/master/4007005'],
                            ['name' => 'Екатерина', 'title' => 'младший грумер', 'city' => 'г. Тюмень', 'image' => 'specialist-ekaterina.png', 'photo_class' => 'ekaterina-photo', 'booking_url' => 'https://dikidi.net/profile/staya_1699980/'],
                        ];
                    @endphp
                    @for ($i = 0; $i < 8; $i++)
                        @php($specialist = $specialists[$i % count($specialists)])
                        <article class="specialist-card">
                            <div class="specialist-photo {{ $specialist['photo_class'] }}"><img src="{{ asset('assets/images/' . $specialist['image']) }}" alt="{{ $specialist['name'] }} — {{ $specialist['title'] }}" loading="lazy"></div>
                            <h3>{{ $specialist['name'] }}</h3><p>{{ $specialist['title'] }}</p><span>{{ $specialist['city'] ?? 'г. Нижневартовск' }}</span><a class="button button-yellow" href="{{ $specialist['booking_url'] }}" target="_blank" rel="noopener noreferrer">Записаться</a>
                        </article>
                    @endfor
                </div>
            </div>
            <div class="specialist-controls">
                <button class="specialist-arrow" type="button" data-specialist-prev aria-label="Предыдущие специалисты" disabled>‹</button>
                <span class="specialist-counter" data-specialist-counter aria-live="polite">1 / 4</span>
                <button class="specialist-arrow" type="button" data-specialist-next aria-label="Следующие специалисты">›</button>
            </div>
        </div>
    </section>

    <section class="booking page-width" id="booking">
        <h2>Запишите на стрижку вашего питомца</h2>
        @if (session('booking_success'))
            <div class="form-message success" role="status">{{ session('booking_success') }}</div>
        @endif
        @if ($errors->any())
            <div class="form-message error" role="alert">Проверьте поля формы и попробуйте ещё раз.</div>
        @endif
        <form class="booking-form" method="POST" action="{{ route('booking.store') }}">
            @csrf
            <label>
                <span class="visually-hidden">Порода животного</span>
                <select name="breed_id" id="booking-breed" required>
                    <option value="">Порода животного</option>
                    @foreach ($breeds->groupBy('animal_type') as $animalType => $animalBreeds)
                        <optgroup label="{{ ['dog' => 'Собаки', 'cat' => 'Кошки', 'rabbit' => 'Кролики'][$animalType] ?? $animalType }}">
                            @foreach ($animalBreeds as $breed)
                                <option value="{{ $breed->id }}" @selected((string) old('breed_id') === (string) $breed->id)>{{ $breed->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </label>
            <label>
                <span class="visually-hidden">Город</span>
                <select name="city" required>
                    <option value="">Город</option>
                    <option value="Нижневартовск" @selected(old('city') === 'Нижневартовск')>Нижневартовск</option>
                    <option value="Тюмень" @selected(old('city') === 'Тюмень')>Тюмень</option>
                </select>
            </label>
            <label>
                <span class="visually-hidden">Номер телефона</span>
                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="Номер телефона" maxlength="30" required>
            </label>
            <button type="submit" class="button button-charcoal">Записаться</button>
            <a class="booking-link" href="https://dikidi.ru/371691?p=0.pi" target="_blank" rel="noopener noreferrer" aria-label="Записаться через Dikidi">
                <img class="booking-icon" src="{{ asset('assets/images/booking-dikidi.png') }}" alt="Dikidi">
            </a>
        </form>
    </section>

    <section class="section page-width contacts-section" id="contacts">
        <h2 class="script-title">Контакты</h2>
        <div class="contact-grid">
            <article class="contact-card">
                <div class="map">
                    <iframe class="map-iframe" src="https://yandex.ru/map-widget/v1/?ll=76.605489%2C60.946082&amp;z=16&amp;mode=search&amp;text=СТАЯ%2C%20ул.%20Чапаева%2C%2077%2C%20Нижневартовск&amp;lang=ru_RU" title="Груминг-центр «Стая» на улице Чапаева, 77 в Нижневартовске" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div class="contact-details">
                    <div><span class="contact-icon">☎</span><b>Телефон</b><a href="tel:+73466251253">+7 (3466) 25-12-53</a></div>
                    <div><span class="contact-icon">✉</span><b>E-mail</b><a href="mailto:staja_kris@mail.ru">staja_kris@mail.ru</a></div>
                    <div><span class="contact-icon">⌖</span><b>Адрес</b><a href="https://yandex.ru/maps/?ll=76.605489%2C60.946082&amp;z=16&amp;mode=search&amp;text=СТАЯ%2C%20ул.%20Чапаева%2C%2077%2C%20Нижневартовск" target="_blank" rel="noopener noreferrer">г. Нижневартовск,<br>ул. Чапаева, 77</a></div>
                </div>
            </article>
            <article class="contact-card">
                <div class="map">
                    <iframe class="map-iframe" src="https://yandex.ru/map-widget/v1/?ll=65.524200%2C57.132291&amp;z=16&amp;mode=search&amp;text=СТАЯ%2C%20Червишевский%20тракт%2C%2058%2C%20Тюмень&amp;lang=ru_RU" title="Груминг-центр «Стая» на Червишевском тракте, 58 в Тюмени" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
                <div class="contact-details">
                    <div><span class="contact-icon">☎</span><b>Телефон</b><a href="tel:+73452564686">+7 (3452) 56-46-86</a></div>
                    <div><span class="contact-icon">✉</span><b>E-mail</b><a href="mailto:staja_kris@mail.ru">staja_kris@mail.ru</a></div>
                    <div><span class="contact-icon">⌖</span><b>Адрес</b><a href="https://yandex.ru/maps/?ll=65.524200%2C57.132291&amp;z=16&amp;mode=search&amp;text=СТАЯ%2C%20Червишевский%20тракт%2C%2058%2C%20Тюмень" target="_blank" rel="noopener noreferrer">г. Тюмень,<br>Червишевский тракт, 58</a></div>
                </div>
            </article>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="footer-inner page-width">
        <div class="footer-left"><b>Стая - Груминг центр</b><span>◷ Ежедневно, 10:00–20:00</span></div>
        <div class="footer-right">
            <div class="social-icons" aria-label="Социальные сети">
                
                <a href="https://max.ru/id860319343940_biz" target="_blank" rel="noopener noreferrer" aria-label="Открыть MAX салона «Стая»"><img src="{{ asset('assets/images/footer-social.png') }}" alt="MAX"></a>
                <a href="https://vk.ru/stajanv" target="_blank" rel="noopener noreferrer" aria-label="Открыть сообщество «Стая» ВКонтакте"><img src="{{ asset('assets/images/footer-map.png') }}" alt="Карты"></a>
            </div>
            <div class="footer-phones"><a href="tel:+73466251253">+7 (3466) 25-12-53</a><a href="tel:+73452564686">+7 (3452) 56-46-86</a></div>
            <small>© {{ date('Y') }} Стая. Все права защищены.</small>
        </div>
    </div>
</footer>
</body>
</html>
