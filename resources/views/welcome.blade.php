<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f4c43d">
    <meta name="description" content="Груминг-центр «Стая»: бережный уход, стрижки и процедуры для собак, кошек и кроликов.">
    <title>Стая — груминг-центр</title>
    <link rel="icon" href="{{ asset('assets/images/logo.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/site.css') }}?v=20261130-booking-icon-large">
    <script src="{{ asset('assets/js/site.js') }}" defer></script>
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
                <button class="pet-tab is-active" type="button" role="tab" aria-selected="true" data-pet="dogs">Собаки <span class="paw">●</span></button>
                <button class="pet-tab" type="button" role="tab" aria-selected="false" data-pet="small">Кошки и кролики</button>
            </div>
            <label class="service-search">
                <span class="visually-hidden">Найти услугу или породу</span>
                <input type="search" id="service-search" placeholder="Найди своего питомца ...">
                <span class="search-icon" aria-hidden="true"></span>
            </label>
        </div>
        <div class="breed-feature" id="breed-feature">
            <img class="breed-image" id="breed-image" src="{{ asset('assets/images/akita-inu.png') }}" alt="Акита-ину">
            <div class="breed-heading"><strong id="breed-title">АКИТА-ИНУ</strong><span id="breed-subtitle">экспресс-линька</span></div>
            <div class="price-levels" id="price-levels">
                <div><span>Младший<br>грумер</span><b>4 400</b></div>
                <div><span>Грумер</span><b>5 200</b></div>
                <div><span>Старший<br>грумер</span><b>5 800</b></div>
                <div><span>Топ-грумер</span><b>6 450</b></div>
            </div>
            <p class="small-pet-note" id="small-pet-note" hidden>Подберём комфортный уход и стоимость после консультации с мастером.</p>
        </div>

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
        <div class="specialist-grid">
            <article class="specialist-card">
                <div class="specialist-photo kristina-photo"><img src="{{ asset('assets/images/hero-grooming.png') }}" alt="Кристина — грумер-эксперт" loading="lazy"></div>
                <h3>Кристина</h3><p>грумер эксперт</p><span>г. Нижневартовск</span><a class="button button-yellow" href="#booking">Записаться</a>
            </article>
            <article class="specialist-card">
                <div class="specialist-photo maksim-photo"><img src="{{ asset('assets/images/staff-maksim.png') }}" alt="Максим — топ-грумер" loading="lazy"></div>
                <h3>Максим</h3><p>топ грумер</p><span>г. Нижневартовск</span><a class="button button-yellow" href="#booking">Записаться</a>
            </article>
        </div>
        <div class="specialist-underline"></div>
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
