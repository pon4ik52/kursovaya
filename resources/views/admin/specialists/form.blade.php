@extends('admin.layout')
@section('title', $specialist->exists ? 'Редактировать специалиста' : 'Добавить специалиста')
@section('heading', $specialist->exists ? 'Редактировать специалиста' : 'Новый специалист')
@section('content')
    <form class="admin-panel" method="POST" enctype="multipart/form-data" action="{{ $specialist->exists ? route('admin.specialists.update', $specialist) : route('admin.specialists.store') }}">
        @csrf @if ($specialist->exists) @method('PUT') @endif
        <div class="admin-form-grid">
            <label class="admin-field">Имя<input name="name" value="{{ old('name', $specialist->name) }}" maxlength="120" required></label>
            <label class="admin-field">Должность<input name="title" value="{{ old('title', $specialist->title) }}" maxlength="120" placeholder="Грумер" required></label>
            <label class="admin-field">Город<input name="city" value="{{ old('city', $specialist->city ?: 'г. Нижневартовск') }}" maxlength="80" required></label>
            <label class="admin-field">Ссылка на запись<input type="url" name="booking_url" value="{{ old('booking_url', $specialist->booking_url) }}" maxlength="500" placeholder="https://..."></label>
            <label class="admin-field">Порядок отображения<input type="number" name="sort_order" min="0" max="65535" value="{{ old('sort_order', $specialist->exists ? $specialist->sort_order : 0) }}"></label>
            <label class="admin-field">Фото {{ $specialist->exists ? '(если нужно заменить)' : '' }}<input type="file" name="photo" accept="image/*" @required(!$specialist->exists)></label>
            @if ($specialist->exists)
                <div><img class="admin-specialist-photo" style="width:160px;height:120px" src="{{ asset($specialist->photo_path) }}" alt="Текущее фото"></div>
            @endif
            <label class="admin-checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $specialist->exists ? $specialist->is_active : true))> Показывать на главной</label>
        </div>
        <p><small>Максимальный размер файла — 5 МБ. Фото появится в карточке специалиста на главной странице.</small></p>
        <div class="admin-form-actions"><button class="admin-btn" type="submit">Сохранить</button><a class="admin-btn secondary" href="{{ route('admin.specialists.index') }}">Отмена</a></div>
    </form>
@endsection
