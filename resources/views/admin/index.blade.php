@extends('admin.layout')
@section('title', 'Обзор')
@section('heading', 'Админ-панель')
@section('content')
    <div class="admin-card-grid">
        <a class="admin-card" href="{{ route('admin.breeds.index') }}"><strong>{{ $breedCount }}</strong><span>Пород в каталоге</span></a>
        <a class="admin-card" href="{{ route('admin.prices.index') }}"><strong>₽</strong><span>Редактирование прайса</span></a>
        <a class="admin-card" href="{{ route('admin.specialists.index') }}"><strong>{{ $specialistCount }}</strong><span>Активных специалистов</span></a>
        <a class="admin-card" href="{{ route('admin.bookings.index') }}"><strong>{{ $newBookingCount }} / {{ $bookingCount }}</strong><span>Новые заявки / всего</span></a>
    </div>
    <section class="admin-panel" style="margin-top:20px">
        <h2>Управление сайтом</h2>
        <p>Добавляйте породы, обновляйте стоимость услуг, редактируйте карточки специалистов и обрабатывайте заявки посетителей.</p>
    </section>
@endsection
