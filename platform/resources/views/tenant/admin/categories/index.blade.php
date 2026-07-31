@extends('tenant.admin.layout')

@section('content')
    <h3>Категории</h3>

    <form method="post" action="{{ route('tenant.admin.categories.store') }}" style="margin-bottom:16px;">
        @csrf
        <div class="grid2">
            <div>
                <label>Название категории</label>
                <input name="name" placeholder="Например: Букеты" required>
            </div>
            <div style="display:flex; align-items:flex-end;">
                <button type="submit">Добавить категорию</button>
            </div>
        </div>
    </form>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Slug</th>
            <th>Активна</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @forelse($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->is_active ? 'Да' : 'Нет' }}</td>
                <td>
                    <form method="post" action="{{ route('tenant.admin.categories.update', $category) }}" style="margin-bottom:6px;">
                        @csrf
                        @method('put')
                        <div class="grid2">
                            <input name="name" value="{{ $category->name }}">
                            <select name="is_active">
                                <option value="1" {{ $category->is_active ? 'selected' : '' }}>Да</option>
                                <option value="0" {{ ! $category->is_active ? 'selected' : '' }}>Нет</option>
                            </select>
                        </div>
                        <button type="submit" style="margin-top:6px;">Сохранить</button>
                    </form>
                    <form method="post" action="{{ route('tenant.admin.categories.destroy', $category) }}">
                        @csrf
                        @method('delete')
                        <button class="btn-danger" type="submit">Удалить</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5">Категории пока не добавлены.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
