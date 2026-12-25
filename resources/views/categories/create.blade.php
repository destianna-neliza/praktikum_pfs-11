@extends('layouts.app')

@section('content')

<style>
    .category-wrapper {
        max-width: 650px;
        margin: 35px auto;
    }

    .category-card {
        background: white;
        border: 1px solid #f4d5e3;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(190, 110, 145, 0.10);
    }

    .category-header {
        background: #f8dce8;
        padding: 25px 30px;
        text-align: center;
    }

    .category-header h2 {
        margin: 0;
        color: #a94f77;
        font-size: 23px;
        font-weight: 700;
    }

    .category-header p {
        margin: 7px 0 0;
        color: #94677b;
        font-size: 14px;
    }

    .category-body {
        padding: 30px;
    }

    .category-body label {
        display: block;
        color: #805267;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .category-body input {
        width: 100%;
        box-sizing: border-box;
        padding: 13px 15px !important;
        border: 1px solid #edc5d6 !important;
        border-radius: 10px !important;
        font-size: 15px;
    }

    .category-actions {
        display: flex;
        gap: 12px;
        margin-top: 25px;
    }

    .btn-save {
        background: #d979a5;
        color: white !important;
        padding: 12px 22px;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-save:hover {
        background: #c65f8d;
    }

    .btn-cancel {
        background: white;
        color: #bd648b !important;
        padding: 12px 22px;
        border: 1px solid #e8b8cc;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background: #fff1f6;
    }

    .error-message {
        color: #dc3545;
        font-size: 13px;
        margin-top: 7px;
    }

    @media (max-width: 500px) {
        .category-body {
            padding: 22px;
        }

        .category-actions {
            flex-direction: column;
        }

        .category-actions a,
        .category-actions button {
            text-align: center;
        }
    }
</style>

<div class="category-wrapper">
    <div class="category-card">

        <div class="category-header">
            <h2>Tambah Kategori Baru ♡</h2>
            <p>Tambahkan kategori baru ke toko kamu</p>
        </div>

        <div class="category-body">

            <form action="{{ route('categories.store') }}" method="POST">
                @csrf

                <div>
                    <label for="name">Nama Kategori</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Masukkan nama kategori..."
                        value="{{ old('name') }}"
                    >

                    @error('name')
                        <div class="error-message">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="category-actions">
                    <button type="submit" class="btn-save">
                        Simpan Kategori
                    </button>

                    <a href="{{ route('categories.index') }}" class="btn-cancel">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
