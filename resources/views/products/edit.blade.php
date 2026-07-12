@extends('layouts.app')

@section('content')
<div class="page-header mb-5">
    <div class="row align-items-center gy-3">
        <div class="col-lg-8">
            <h1 class="mb-2 fw-bold">Edit Product</h1>
            <p class="mb-0 text-secondary">Update the inventory details for this product and keep the stock information current.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Back to Inventory</a>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger shadow-sm rounded-4 border-0">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card section-card bg-white p-4">
    <div class="mb-4">
        <h5 class="fw-bold mb-1">Product Details</h5>
        <p class="text-muted mb-0">Modify the name, category, stock, and pricing for the selected inventory item.</p>
    </div>
    <form action="{{ route('products.update', $product) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label text-muted">Product Name</label>
                <input type="text" name="product_name" class="form-control" placeholder="Product Name" value="{{ old('product_name', $product->product_name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted">Category</label>
                <input type="text" name="category" class="form-control" placeholder="Category" value="{{ old('category', $product->category) }}" required>
            </div>
        </div>
        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label text-muted">Stock Quantity</label>
                <input type="number" name="stock" class="form-control" placeholder="Stock Quantity" value="{{ old('stock', $product->stock) }}" min="0" required>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted">Minimum Stock Level</label>
                <input type="number" name="minimum_stock" class="form-control" placeholder="Low-Stock Alert Level" value="{{ old('minimum_stock', $product->minimum_stock) }}" min="0" required>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label text-muted">Unit Price (Php)</label>
            <input type="number" step="0.01" name="price" class="form-control" placeholder="Unit Price" value="{{ old('price', $product->price) }}" min="0" required>
        </div>
        <button type="submit" class="btn btn-primary btn-lg fw-semibold">Save Product</button>
    </form>
</div>
@endsection
