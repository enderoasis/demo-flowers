@extends('tenant.admin.layout')

@section('content')
    <h3>Товары</h3>

    <form method="post" action="{{ route('tenant.admin.products.store') }}" enctype="multipart/form-data" style="margin-bottom:16px;">
        @csrf
        <div class="grid2">
            <div>
                <label>Название</label>
                <input name="name" required>
            </div>
            <div>
                <label>Цена (KZT)</label>
                <input name="price" type="number" step="0.01" min="0" required>
            </div>
            <div>
                <label>Остаток на складе</label>
                <input name="stock_qty" type="number" min="0" value="0" required>
            </div>
            <div>
                <label>Порог low-stock</label>
                <input name="low_stock_threshold" type="number" min="0" value="5" required>
            </div>
            <div>
                <label>Категория</label>
                <select name="category_id">
                    <option value="">Без категории</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label>URL изображения (опционально)</label>
                <input name="image_url" type="url">
            </div>
            <div>
                <label>Файл изображения (Cloudinary)</label>
                <input name="image_file" type="file" accept="image/*">
            </div>
            <div>
                <label>Описание</label>
                <textarea name="description"></textarea>
            </div>
        </div>
        <button type="submit" style="margin-top:10px;">Добавить товар</button>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Товар</th>
            <th>Категория</th>
            <th>Цена</th>
            <th>Склад</th>
            <th>Изображение</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category?->name ?: '-' }}</td>
                <td>{{ number_format((float) $product->price, 0, '.', ' ') }} KZT</td>
                <td>
                    @if($product->stock_qty <= $product->low_stock_threshold)
                        <span style="color:#c62828;font-weight:700;">{{ $product->stock_qty }} (low)</span>
                    @else
                        {{ $product->stock_qty }}
                    @endif
                    <div style="font-size:12px;color:#666;">threshold: {{ $product->low_stock_threshold }}</div>
                </td>
                <td>
                    @if($product->image_url)
                        <a href="{{ $product->image_url }}" target="_blank">Открыть</a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <form method="post" action="{{ route('tenant.admin.products.update', $product) }}" enctype="multipart/form-data" style="margin-bottom:6px;">
                        @csrf
                        @method('put')
                        <div class="grid2">
                            <input name="name" value="{{ $product->name }}" placeholder="Название">
                            <input name="price" type="number" step="0.01" min="0" value="{{ $product->price }}" placeholder="Цена">
                            <input name="stock_qty" type="number" min="0" value="{{ $product->stock_qty }}" placeholder="Остаток">
                            <input name="low_stock_threshold" type="number" min="0" value="{{ $product->low_stock_threshold }}" placeholder="Low-stock порог">
                            <select name="category_id">
                                <option value="">Без категории</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (int) $product->category_id === (int) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <select name="is_active">
                                <option value="1" {{ $product->is_active ? 'selected' : '' }}>Активен</option>
                                <option value="0" {{ ! $product->is_active ? 'selected' : '' }}>Выключен</option>
                            </select>
                            <input name="image_url" type="url" value="{{ $product->image_url }}" placeholder="URL изображения">
                            <input name="image_file" type="file" accept="image/*">
                            <textarea name="description" style="grid-column:1 / -1;">{{ $product->description }}</textarea>
                        </div>
                        <button type="submit" style="margin-top:6px;">Сохранить</button>
                    </form>
                    <form method="post" action="{{ route('tenant.admin.products.destroy', $product) }}">
                        @csrf
                        @method('delete')
                        <button class="btn-danger" type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Товары пока не добавлены.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
