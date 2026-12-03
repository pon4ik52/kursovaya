@extends('admin.layout')
@section('title', $breed->exists ? 'Редактировать породу' : 'Добавить породу')
@section('heading', $breed->exists ? 'Редактировать породу' : 'Новая порода')
@section('content')
    <form class="admin-panel" method="POST" action="{{ $breed->exists ? route('admin.breeds.update', $breed) : route('admin.breeds.store') }}">
        @csrf @if ($breed->exists) @method('PUT') @endif
        <div class="admin-form-grid">
            <label class="admin-field full">Название породы<input name="name" value="{{ old('name', $breed->name) }}" maxlength="120" required></label>
            <label class="admin-field">Тип питомца<select name="animal_type" required>
                @foreach (['dog' => 'Собака', 'cat' => 'Кошка', 'rabbit' => 'Кролик'] as $value => $label)
                    <option value="{{ $value }}" @selected(old('animal_type', $breed->animal_type ?: 'dog') === $value)>{{ $label }}</option>
                @endforeach
            </select></label>
            <label class="admin-checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $breed->exists ? $breed->is_active : true))> Показывать породу на сайте</label>
        </div>
        <div class="admin-form-actions"><button class="admin-btn" type="submit">Сохранить</button><a class="admin-btn secondary" href="{{ route('admin.breeds.index') }}">Отмена</a></div>
    </form>
@endsection
