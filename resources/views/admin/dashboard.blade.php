<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body>

    @include('admin.sidebar')

    <div class="main-content">
        <h4>welcome to admin dashboard</h4>

        <div class="user-info">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div>
                <strong>{{ Auth::user()->name }}</strong>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="logout-btn">logout</button>
                </form>
            </div>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <i class="bi bi-box-seam"></i>
        </div>
        <h3></h3>
        <p>total products</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <i class="bi bi-cart"></i>
        </div>
        <h3></h3>
        <p>total orders</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <i class="bi bi-cash-coin"></i>
        </div>
        <h3>Rp</h3>
        <p>total revenue</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <i class="bi bi-box-seam"></i>
        </div>
        <div class="quick-actions">
            <h3>quick action</h3>
            <a href="{{ route('products.index') }}" class="action-btn">
                <i class="bi bi-box-seam"></i>manage products
            </a>
            <a href="{{ route('products.create') }}" class="action-btn">
                <i class="bi bi-plus-circle"></i>add new product
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
