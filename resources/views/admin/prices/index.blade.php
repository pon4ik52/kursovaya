@extends('admin.layout')
@section('title', 'Прайс')
@section('heading', 'Прайс по породам')
@section('content')
    @if (!$breed)
        <div class="admin-panel">Сначала добавьте породу.</div>
    @else
        <form class="admin-toolbar" method="GET" action="{{ route('admin.prices.index') }}">
            <label class="admin-field" style="min-width:min(100%,340px)">Выберите породу
                <select name="breed_id" onchange="this.form.submit()">
                    @foreach ($breeds as $option)
                        <option value="{{ $option->id }}" @selected($breed->id === $option->id)>{{ $option->name }}</option>
                    @endforeach
                </select>
            </label>
            <a class="admin-btn secondary" href="{{ route('admin.breeds.create') }}">Добавить породу</a>
        </form>

        <section class="admin-panel">
            <h2>{{ $breed->name }} — услуги и цены</h2>
            @if ($breed->prices->isEmpty())
                <p>Для этой породы пока нет цен.</p>
            @else
                <div class="admin-table-wrap" style="padding:12px 16px">
                    <div class="admin-price-head"><strong>Услуга</strong><strong>Младший</strong><strong>Грумер</strong><strong>Старший</strong><strong>Топ-грумер</strong><span></span></div>
                    @foreach ($breed->prices->groupBy('service_id') as $serviceId => $priceGroup)
                        @php($service = $priceGroup->first()->service)
                        <form class="admin-price-form" method="POST" action="{{ route('admin.prices.update', [$breed, $service]) }}">
                            @csrf @method('PUT')
                            <strong class="admin-price-label">{{ $service->name }}</strong>
                            @foreach (['junior' => 'Младший грумер', 'groomer' => 'Грумер', 'senior' => 'Старший грумер', 'top' => 'Топ-грумер'] as $level => $label)
                                <label><span class="visually-hidden">{{ $label }}</span><input type="number" min="0" max="999999" step="1" name="prices[{{ $level }}]" value="{{ $priceGroup->firstWhere('groomer_level', $level)?->price }}" required></label>
                            @endforeach
                            <button class="admin-btn secondary" type="submit">Сохранить</button>
                        </form>
                        <form method="POST" action="{{ route('admin.prices.detach', [$breed, $service]) }}" onsubmit="return confirm('Удалить услугу из прайса этой породы?')">
                            @csrf @method('DELETE')<button class="admin-btn danger" type="submit">Убрать {{ $service->name }}</button>
                        </form>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="admin-panel" style="margin-top:22px">
            <h2>Добавить услугу к породе</h2>
            <p>Выберите готовую услугу или введите название новой. Укажите цену на каждом уровне.</p>
            <form method="POST" action="{{ route('admin.prices.attach', $breed) }}">
                @csrf
                <div class="admin-price-form">
                    <div>
                        <label class="admin-field">Готовая услуга
                            <select name="service_id">
                                <option value="">Не выбрана</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="admin-field" style="margin-top:8px">Или новая услуга<input name="service_name" maxlength="150" placeholder="Например, экспресс-линька"></label>
                    </div>
                    @foreach (['junior' => 'Младший грумер', 'groomer' => 'Грумер', 'senior' => 'Старший грумер', 'top' => 'Топ-грумер'] as $level => $label)
                        <label class="admin-field">{{ $label }}<input type="number" min="0" max="999999" step="1" name="prices[{{ $level }}]" required></label>
                    @endforeach
                    <button class="admin-btn" type="submit">Добавить</button>
                </div>
            </form>
        </section>
    @endif
@endsection
