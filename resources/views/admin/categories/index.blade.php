@extends('layouts.admin')

@section('title', 'Kategori')

@section('content')
    <h1>Kategori</h1>

    <div class="card">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <label>
                Nama Kategori
                <input class="input" type="text" name="name" required>
            </label>

            <button type="submit" class="btn">Tambah</button>
        </form>
    </div>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jumlah Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>
                            <form class="row" method="POST" action="{{ route('admin.categories.update', $category) }}">
                                @csrf
                                @method('PUT')

                                <input
                                    class="input"
                                    style="max-width: 240px;"
                                    type="text"
                                    name="name"
                                    value="{{ $category->name }}"
                                    required
                                >
                                <button type="submit" class="btn">Simpan</button>
                            </form>
                        </td>
                        <td>{{ $category->products_count }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection