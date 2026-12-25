@extends('layouts.app')

@section('content')

<style>
    .category-list {
        max-width: 1000px;
        margin: 25px auto;
    }

    .list-card {
        background: white;
        border: 1px solid #f4d5e3;
        border-radius: 18px;
        padding: 28px;
        box-shadow: 0 8px 25px rgba(190, 110, 145, 0.08);
    }

    .list-title {
        color: #a94f77;
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .list-subtitle {
        color: #987687;
        margin-bottom: 22px;
    }

    .btn-add {
        display: inline-block;
        background: #d979a5;
        color: white !important;
        padding: 11px 18px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 22px;
    }

    .btn-add:hover {
        background: #c65f8d;
    }

    .pink-table {
        width: 100%;
        border-collapse: collapse;
        overflow: hidden;
    }

    .pink-table th {
        background: #f8dce8;
        color: #96516f;
        padding: 15px;
        text-align: left;
    }

    .pink-table td {
        padding: 15px;
        border-bottom: 1px solid #f5e5ec;
        color: #65515b;
    }

    .pink-table tbody tr:hover {
        background: #fff7fa;
    }

    .btn-edit, .btn-delete {
        display: inline-block;
        border: none;
        border-radius: 8px;
        padding: 8px 13px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-edit {
        background: #f7d6e5;
        color: #a94f77 !important;
    }

    .btn-delete {
        background: #ffe3e3;
        color: #bd5151;
    }

    .btn-edit:hover {
        background: #edbfd2;
    }

    .btn-delete:hover {
        background: #ffd1d1;
    }

    .success-message {
        background: #eaf8ee;
        color: #36784a;
        border: 1px solid #ccebd5;
        padding: 13px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .empty-data {
        text-align: center;
        color: #a58b98;
        padding: 25px !important;
    }

    @media(max-width: 600px) {
        .list-card {
            padding: 15px;
            overflow-x: auto;
        }
    }
</style>

<div class="category-list">
    <div class="list-card">

        <h1 class="list-title">Daftar Kategori ♡</h1>
        <p class="list-subtitle">Kelola kategori produk toko kamu.</p>

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('categories.create') }}" class="btn-add">
            + Tambah Kategori
        </a>

        <table class="pink-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        <td>
                            <a href="{{ route('categories.edit', $category->id) }}"
                               class="btn-edit">Edit</a>

                            <form action="{{ route('categories.destroy', $category->id) }}"
                                  method="POST"
                                  style="display:inline-block;"
                                  onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn-delete">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="empty-data">
                            Belum ada kategori. Yuk, tambahkan kategori pertama!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection
