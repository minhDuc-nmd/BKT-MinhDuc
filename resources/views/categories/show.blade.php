<!DOCTYPE html>
<html>
<head>
    <title>Sản phẩm</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">☕ Coffee Shop</span>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">

    <h2 class="mb-4">Danh mục: {{ $category->name }}</h2>

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">

                    <!-- (có thể thêm ảnh sau) -->
                    <img src="https://via.placeholder.com/300x200" class="card-img-top">

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted">
                            {{ $product->description }}
                        </p>
                    </div>

                    <div class="card-footer text-center">
                        <strong class="text-danger">
                            {{ number_format($product->price) }} VND
                        </strong>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

    <a href="{{ route('categories.index') }}" class="btn btn-secondary mt-3">
        ← Quay lại
    </a>

</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-4">
    <p>© 2026 - Coffee Shop</p>
</footer>

</body>
</html>