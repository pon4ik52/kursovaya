@extends('admin.layout')
@section('title', 'Специалисты')
@section('heading', 'Специалисты')
@section('content')
    <div class="admin-toolbar"><span>Карточки из этого списка показываются на главной странице</span><a class="admin-btn" href="{{ route('admin.specialists.create') }}">Добавить специалиста</a></div>
    <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>Фото</th><th>Имя и должность</th><th>Город</th><th>Порядок</th><th>Статус</th><th>Действия</th></tr></thead>
        <tbody>
        @foreach ($specialists as $specialist)
            <tr>
                <td><img class="admin-specialist-photo" src="{{ asset($specialist->photo_path) }}" alt=""></td>
                <td><strong>{{ $specialist->name }}</strong><small>{{ $specialist->title }}</small></td>
                <td>{{ $specialist->city }}</td><td>{{ $specialist->sort_order }}</td><td>{{ $specialist->is_active ? 'Показывается' : 'Скрыт' }}</td>
                <td><div class="admin-actions">
                    <a class="admin-btn secondary" href="{{ route('admin.specialists.edit', $specialist) }}">Изменить</a>
                    <form method="POST" action="{{ route('admin.specialists.destroy', $specialist) }}" onsubmit="return confirm('Удалить специалиста {{ $specialist->name }}?')">@csrf @method('DELETE')<button class="admin-btn danger" type="submit">Удалить</button></form>
                </div></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="admin-pagination">{{ $specialists->links() }}</div>
@endsection
