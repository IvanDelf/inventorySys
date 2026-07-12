@extends('layouts.app')

@section('content')
<div class="page-header mb-5">
    <div class="row align-items-center gy-3">
        <div class="col-lg-8">
            <h1 class="mb-2 fw-bold">Inventory Dashboard</h1>
            <p class="mb-0 text-secondary">Monitor stock levels, add new products, and spotlight critical low-stock items in one modern dashboard.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <span class="badge bg-primary bg-opacity-10 text-primary py-2 px-3 rounded-pill">Inventory</span>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm rounded-4 border-0 alert-dismissible fade show" role="alert">
        <strong>Success!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger shadow-sm rounded-4 border-0">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card section-card border-start border-4 border-primary metric-card bg-white">
            <div class="card-body">
                <p class="text-uppercase text-muted small mb-2">Total Products</p>
                <h3 class="fw-bold mb-0">{{ $totalProducts }}</h3>
                <p class="text-muted mb-0 mt-2">All inventory items currently stored in the system.</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card section-card border-start border-4 border-danger metric-card bg-white">
            <div class="card-body">
                <p class="text-uppercase text-muted small mb-2">Low Stock Alerts</p>
                <h3 class="fw-bold mb-0 text-danger">{{ $lowStockCount }}</h3>
                <p class="text-muted mb-0 mt-2">Products that require restocking or immediate attention.</p>
            </div>
        </div>
    </div>
</div>

@if($lowStocks->count() > 0)
    <div class="card section-card mb-4 bg-danger bg-opacity-10 border border-danger">
        <div class="card-body">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                <div>
                    <h5 class="fw-bold text-danger mb-2">⚠️ Critical Low Stock Warnings</h5>
                    <p class="text-muted mb-3">These products have reached or fallen below the configured minimum stock threshold.</p>
                </div>
            </div>
            <div class="row gx-3 gy-3">
                @foreach($lowStocks as $item)
                    <div class="col-md-6">
                        <div class="rounded-4 p-3 bg-white shadow-sm border border-danger/10 h-100">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div>
                                    <h6 class="fw-bold mb-1">{{ $item->product_name }}</h6>
                                    <small class="text-muted">{{ $item->category }}</small>
                                </div>
                                <span class="badge bg-danger">Low Stock</span>
                            </div>
                            <p class="mb-1">Current stock: <strong>{{ $item->stock }}</strong></p>
                            <p class="mb-0 text-muted">Minimum threshold: {{ $item->minimum_stock }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-xl-4">
        <div class="card section-card bg-white p-4">
            <div class="d-flex align-items-start justify-content-between mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Add New Product</h5>
                    <p class="text-muted mb-0">Add a product to your inventory, define its restocking threshold, and set the unit price so the system can monitor availability automatically.</p>
                </div>
                <span class="badge badge-soft-success">Fast entry</span>
            </div>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-muted">Product Name</label>
                    <input type="text" name="product_name" class="form-control" placeholder="Enter product name" value="{{ old('product_name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Category</label>
                    <input type="text" name="category" class="form-control" placeholder="Enter category" value="{{ old('category') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Stock Quantity</label>
                    <input type="number" name="stock" class="form-control" placeholder="0" value="{{ old('stock') }}" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted">Minimum Alert Level</label>
                    <input type="number" name="minimum_stock" class="form-control" placeholder="10" value="{{ old('minimum_stock', 10) }}" min="0" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted">Unit Price (Php)</label>
                    <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" value="{{ old('price') }}" min="0" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-semibold">Add Product</button>
            </form>
        </div>
    </div>

    <div class="col-xl-8">
        <div class="card section-card bg-white p-4">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Current Inventory Ledger</h5>
                    <p class="text-muted mb-0">Review inventory details, status, and actions for each product.</p>
                </div>
                <span class="badge badge-soft-success">Updated now</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Stock</th>
                            <th>Minimum</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td class="text-muted fw-semibold">{{ $product->id }}</td>
                                <td class="fw-semibold text-dark">{{ $product->product_name }}</td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $product->category }}</span></td>
                                <td>{{ $product->stock }}</td>
                                <td class="text-muted">{{ $product->minimum_stock }}</td>
                                <td class="fw-semibold">₱{{ number_format($product->price, 2) }}</td>
                                <td>
                                    @if($product->stock <= $product->minimum_stock)
                                        <span class="badge bg-danger text-white">Critical</span>
                                    @else
                                        <span class="badge bg-success text-white">Available</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline-primary me-1">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No products found. Add a product to begin managing your inventory.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
