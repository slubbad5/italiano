<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>مطعم إيطاليانو</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand bg-body-tertiary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">🍕 مطعم إيطاليانو</a>
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a @class(['nav-link', 'active fw-bold' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active fw-bold' => request()->routeIs('about')]) href="{{ route('about') }}">من نحن</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active fw-bold' => request()->routeIs('contact')]) href="{{ route('contact') }}">تواصل معنا</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active fw-bold' => request()->routeIs('faq')]) href="{{ route('faq') }}">الأسئلة الشائعة</a>
                </li>
                                <li class="nav-item">
                    <a @class(['nav-link', 'active fw-bold' => request()->routeIs('meals.*')]) href="{{ route('meals.index') }}">قائمة الطعام</a>
                </li>
            </ul>
        </div>
    </nav>

    <main class="container flex-grow-1">
        @yield('content')
    </main>

 
</body>
</html>