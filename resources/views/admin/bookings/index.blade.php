@extends('admin.layout')
@section('title', 'Заявки')
@section('heading', 'Заявки на запись')
@section('content')
    <div class="admin-toolbar"><span>Всего заявок: {{ $bookings->total() }}</span></div>
    <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>№</th><th>Дата</th><th>Питомец</th><th>Город</th><th>Телефон</th><th>Статус</th></tr></thead>
        <tbody>
        @forelse ($bookings as $booking)
            <tr>
                <td>#{{ $booking->id }}</td>
                <td>{{ $booking->created_at?->format('d.m.Y H:i') }}</td>
                <td>{{ $booking->breed?->name ?? 'Порода удалена' }}</td>
                <td>{{ $booking->city }}</td>
                <td><a href="tel:{{ $booking->phone }}">{{ $booking->phone }}</a></td>
                <td><form class="admin-booking-status" method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                    @csrf @method('PUT')
                    <select name="status" aria-label="Статус заявки {{ $booking->id }}">
                        @foreach ($statuses as $status)<option value="{{ $status }}" @selected($booking->status === $status)>{{ $status }}</option>@endforeach
                    </select>
                    <button class="admin-btn secondary" type="submit">Сохранить</button>
                </form></td>
            </tr>
        @empty
            <tr><td colspan="6">Заявок пока нет.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="admin-pagination">{{ $bookings->links() }}</div>
@endsection
