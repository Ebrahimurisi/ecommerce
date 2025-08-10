{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>متجر المريسي - @yield('title')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        #app {
            flex: 1;
            display: flex;
            overflow: hidden;
        }
        aside.sidebar {
            width: 250px;
            background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
            color: rgba(255, 255, 255, 0.85);
            flex-shrink: 0;
            box-shadow: 2px 0 10px rgb(0 0 0 / 0.1);
        }
        aside.sidebar a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.85rem 1.5rem;
            font-weight: 600;
            font-size: 1rem;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        aside.sidebar a:hover,
        aside.sidebar a.active {
            background-color: #3b82f6;
            color: white;
            border-left-color: #60a5fa;
            box-shadow: inset 5px 0 10px #2563eb;
            font-weight: 700;
        }
        aside.sidebar a i {
            font-size: 1.2rem;
            min-width: 24px;
            text-align: center;
        }
        main.content {
            flex: 1;
            padding: 2.5rem 3rem;
            overflow-y: auto;
            background-color: #f8fafc;
            box-shadow: inset 0 0 10px rgb(0 0 0 / 0.05);
        }
        .form-label {
            font-weight: 700;
            color: #1e293b;
        }
        input.form-control, select.form-select, textarea.form-control {
            font-size: 1rem;
            height: 42px;
            border-radius: 8px;
            border: 1.5px solid #cbd5e1;
            transition: border-color 0.3s ease;
        }
        input.form-control:focus, select.form-select:focus, textarea.form-control:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 5px #3b82f6aa;
            outline: none;
        }
        textarea.form-control {
            min-height: 100px;
        }
        .card {
            box-shadow: 0 0 25px rgb(59 130 246 / 0.15);
            border-radius: 1rem;
            border: none;
        }
        header.navbar {
            background: linear-gradient(90deg, #0f172a 0%, #1e3a8a 100%);
            color: white;
            padding: 1rem 2rem;
            font-size: 1.5rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 3px 8px rgb(0 0 0 / 0.2);
            user-select: none;
        }
        header.navbar i.bi-shop {
            font-size: 2rem;
            color: #60a5fa;
        }
    </style>
    @yield('styles')
</head>
<body>
    <header class="navbar">
        <div class="d-flex align-items-center gap-3">
            <i class="bi bi-shop"></i>
            <span>متجر المريسي</span>
        </div>
    </header>
    <div id="app">
        <aside class="sidebar">
            <nav class="pt-4">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> لوحة التحكم
                </a>
                <a href="{{ route('suppliers.index') }}" class="{{ request()->routeIs('suppliers.*') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> الموردين
                </a>
                <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> الفئات
                </a>
                <a href="{{ route('brands.index') }}" class="{{ request()->routeIs('brands.*') ? 'active' : '' }}">
                    <i class="bi bi-award"></i> العلامات التجارية
                </a>
                <a href="{{ route('sizes.index') }}" class="{{ request()->routeIs('sizes.*') ? 'active' : '' }}">
                    <i class="bi bi-arrows-fullscreen"></i> الأحجام والوحدات
                </a>
                <a href="{{ route('colors.index') }}" class="{{ request()->routeIs('colors.*') ? 'active' : '' }}">
                    <i class="bi bi-palette"></i> الألوان
                </a>
                <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> المنتجات
                </a>
                <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'active' : '' }}">
                    <i class="bi bi-cart"></i> السلة
                </a>
                <a href="{{ route('orders.index') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">
                    <i class="bi bi-card-checklist"></i> الطلبات
                </a>
            </nav>
        </aside>
        <main class="content">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
    @stack('scripts')

</body>
</html>
