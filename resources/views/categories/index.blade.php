<!DOCTYPE html>
<html>
<head>
    <title>Danh mục</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- HEADER -->
<header class="bg-dark text-white p-3">
    <div class="container">
        <h2>☕ Coffee Shop</h2>
    </div>
</header>

<!-- MENU -->
<nav class="navbar navbar-expand-lg navbar-dark bg-secondary">
    <div class="container">
        <a class="navbar-brand" href="{{ route('categories.index') }}">Trang chủ</a>
    </div>
</nav>

<!-- MAIN -->
<div class="container-fluid mt-3">
    <div class="row">

        <!-- LEFT -->
        <div class="col-md-3 bg-light p-3">
            <h5>Danh mục</h5>
            <ul class="list-group">
                @foreach(\App\Models\Danh_muc::all() as $dm)
                    <li class="list-group-item">
                        <a href="{{ route('categories.show', $dm->slug) }}">
                            {{ $dm->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- CONTENT -->
        <div class="col-md-9">
            <h3>Danh sách danh mục</h3>

            <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">
                + Thêm danh mục
            </a>

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Tên</th>
                        <th>Slug</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->slug }}</td>
                        <td>
                            <a href="{{ route('categories.show', $item->slug) }}" class="btn btn-info btn-sm">Xem</a>
                            <a href="{{ route('categories.edit', $item->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                            <form action="{{ route('categories.delete', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" onclick="return confirm('Xóa?')">
                                    Xóa
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

    </div>
</div>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-3">
    <p>© 2026 - Coffee Shop Laravel</p>
</footer>

</body>
</html>