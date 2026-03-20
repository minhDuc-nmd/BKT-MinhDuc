<!DOCTYPE html>
<html>
<head>
    <title>Sửa danh mục</title>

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
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">Sửa danh mục</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Tên danh mục</label>
                            <input 
                                type="text" 
                                name="name" 
                                class="form-control"
                                value="{{ $category->name }}"
                            >
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('categories.index') }}" class="btn btn-secondary">
                                Quay lại
                            </a>

                            <button type="submit" class="btn btn-success">
                                Cập nhật
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>
    </div>
</div>
</body>
</html>