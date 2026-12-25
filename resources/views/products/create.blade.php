@extends('layouts.app')

@section('content')

<style>
    .product-form-wrapper {
        max-width: 750px;
        margin: 25px auto;
    }

    .product-form-card {
        background: #ffffff;
        border: 1px solid #f3dce7;
        border-radius: 20px;
        padding: 35px;
        box-shadow: 0 8px 25px rgba(190, 110, 145, 0.10);
    }

    .product-heading {
        text-align: center;
        margin-bottom: 30px;
    }

    .product-heading h2 {
        color: #a94f77;
        font-size: 25px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .product-heading p {
        color: #a18b96;
        font-size: 14px;
    }

    .product-form-group {
        margin-bottom: 22px;
    }

    .product-form-group label {
        display: block;
        color: #654b58;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .product-form-group input,
    .product-form-group textarea,
    .product-form-group select {
        width: 100%;
        padding: 13px 15px;
        border: 1px solid #edc5d6;
        border-radius: 11px;
        background: #fffafd;
        color: #51434a;
        font-size: 14px;
        box-sizing: border-box;
    }

    .product-form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .product-form-group input:focus,
    .product-form-group textarea:focus,
    .product-form-group select:focus {
        outline: none;
        border-color: #d979a5;
        box-shadow: 0 0 0 3px rgba(217, 121, 165, 0.12);
    }

    .product-actions {
        display: flex;
        gap: 12px;
        margin-top: 30px;
    }

    .btn-save-product {
        background: #d979a5;
        color: white;
        border: none;
        border-radius: 11px;
        padding: 13px 25px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .btn-save-product:hover {
        background: #c65f8d;
        color: white;
    }

    .btn-cancel-product {
        background: #fff1f6;
        color: #b45d83;
        border: 1px solid #f0c9d9;
        border-radius: 11px;
        padding: 13px 25px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-cancel-product:hover {
        background: #f8dce8;
        color: #a94f77;
    }

    @media (max-width: 600px) {
        .product-form-card {
            padding: 22px;
        }

        .product-actions {
            flex-direction: column;
        }

        .product-actions a,
        .product-actions button {
            text-align: center;
        }
    }
</style>

<div class="product-form-wrapper">
    <div class="product-form-card">

        <div class="product-heading">
            <h2>Tambah Produk Baru</h2>
            <p>Lengkapi informasi produk yang ingin ditambahkan.</p>
        </div>

        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="product-form-group">
                <label for="name">Nama Produk</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Masukkan nama produk"
                    value="{{ old('name') }}"
                    class="@error('name') is-invalid @enderror"
                >
                @error('name')
                    <small style="color: #dc3545;">{{ $message }}</small>
                @enderror
            </div>

            <div class="product-form-group">
                <label for="description">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Tuliskan deskripsi produk..."
                >{{ old('description') }}</textarea>
            </div>

            <div class="product-form-group">
                <label for="price">Harga Produk (Rp)</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    placeholder="Masukkan harga produk"
                    value="{{ old('price') }}"
                >
            </div>

            <div class="product-form-group">
                <label for="category_id">Kategori Produk</label>
                <select id="category_id" name="category_id">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="product-actions">
                <button type="submit" class="btn-save-product">
                    Simpan Produk
                </button>

                <a href="{{ route('products.index') }}" class="btn-cancel-product">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>

@endsection
