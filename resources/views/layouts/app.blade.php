<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF=8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <style>
        .product-navigation {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            margin-bottom: 24px;
            padding: 12px;
            border: 1px solid #d7e0d2;
            border-radius: 18px;
            background: #fbf8f0;
        }

        .product-navigation__link {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 12px;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: background 160ms ease, color 160ms ease, transform 160ms ease;
        }

        .product-navigation__link:hover {
            transform: translateY(-1px);
        }

        .product-navigation__link:focus-visible {
            outline: 3px solid #b8c99a;
            outline-offset: 3px;
        }

        .product-navigation__link--home {
            border-color: #d7e0d2;
            background: #fff;
            color: #214331;
        }

        .product-navigation__link--home:hover {
            background: #e8eedf;
        }

        .product-navigation__link--create {
            background: #214331;
            color: #fbf8f0;
        }

        .product-navigation__link--create:hover {
            background: #173325;
        }

        @media (max-width: 480px) {
            .product-navigation__link {
                flex: 1 1 140px;
            }
        }
    </style>
</head>
<body>
    <div>
        <nav class="product-navigation" aria-label="เมนูหลัก">
            <a class="product-navigation__link product-navigation__link--home" href="{{route('products.index')}}">หน้าแรก</a>
            <a class="product-navigation__link product-navigation__link--create" href="{{route('products.crate')}}">เพิ่มสินค้า</a>
        </nav>
    @yield('content')
</body>
</html>
