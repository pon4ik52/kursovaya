@extends('admin.layout')
@section('title', 'Породы')
@section('heading', 'Породы животных')
@section('content')
    <div class="admin-toolbar"><span>Породы, доступные в поиске и форме записи</span><a class="admin-btn" href="{{ route('admin.breeds.create') }}">Добавить породу</a></div>
    <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>Название</th><th>Тип</th><th>Статус</th><th>Заявки</th><th>Действия</th></tr></thead>
        <tbody>
        @foreach ($breeds as $breed)
            <tr>
                <td>{{ $breed->name }}</td>
                <td>{{ ['dog' => 'Собака', 'cat' => 'Кошка', 'rabbit' => 'Кролик'][$breed->animal_type] ?? $breed->animal_type }}</td>
                <td>{{ $breed->is_active ? 'Активна' : 'Скрыта' }}</td>
                <td>{{ $breed->bookings_count }}</td>
                <td><div class="admin-actions">
                    <a class="admin-btn secondary" href="{{ route('admin.breeds.edit', $breed) }}">Изменить</a>
                    <form method="POST" action="{{ route('admin.breeds.destroy', $breed) }}" onsubmit="return confirm('Удалить породу {{ $breed->name }}?')">@csrf @method('DELETE')<button class="admin-btn danger" type="submit">Удалить</button></form>
                </div></td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="admin-pagination">{{ $breeds->links() }}</div>
@endsection
