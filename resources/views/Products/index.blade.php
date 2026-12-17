@extends('layouts.app')

@section('title','รายการสินค้า')

@section('content')
    <style>
        .product-index {
            --forest: #214331;
            --forest-deep: #173325;
            --matcha: #74875b;
            --matcha-pale: #e8eedf;
            --sage: #d7e0d2;
            --beige: #f0e9da;
            --cream: #fbf8f0;
            max-width: 1180px;
            margin: 36px auto;
            color: var(--forest-deep);
            font-family: Arial, sans-serif;
        }

        .product-index *,
        .product-index *::before,
        .product-index *::after {
            box-sizing: border-box;
        }

        .product-index__hero {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 24px;
            padding: 32px;
            border-radius: 24px;
            background: linear-gradient(120deg, var(--forest-deep), var(--forest));
            color: var(--cream);
        }

        .product-index__eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
            color: #dce8ca;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        .product-index__eyebrow::before {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #a9bd83;
            content: "";
        }

        .product-index__hero h1 {
            margin: 0;
            font-size: clamp(28px, 5vw, 40px);
        }

        .product-index__hero p {
            margin: 10px 0 0;
            color: #ffffffc7;
            line-height: 1.6;
        }

        .product-index__count {
            min-width: 145px;
            padding: 15px 18px;
            border: 1px solid #ffffff3b;
            border-radius: 16px;
            background: #ffffff12;
            text-align: center;
        }

        .product-index__count span {
            display: block;
            color: #ffffffc7;
            font-size: 12px;
        }

        .product-index__count strong {
            display: block;
            margin-top: 5px;
            color: #fff;
            font-size: 25px;
        }

        .product-index__card {
            overflow: hidden;
            margin-top: 24px;
            border: 1px solid var(--sage);
            border-radius: 22px;
            background: #fff;
            box-shadow: 0 18px 50px #1733250d;
        }

        .product-index__card-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--matcha-pale);
        }

        .product-index__card-heading h2 {
            margin: 0;
            color: var(--forest);
            font-size: 18px;
        }

        .product-index__card-heading span {
            color: var(--matcha);
            font-size: 13px;
        }

        .product-index__scroll {
            overflow-x: auto;
        }

        .product-index table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
            text-align: left;
        }

        .product-index thead {
            background: var(--matcha-pale);
            color: var(--forest);
        }

        .product-index th {
            padding: 14px 16px;
            font-size: 12px;
            letter-spacing: 0.04em;
        }

        .product-index td {
            padding: 15px 16px;
            border-top: 1px solid #edf1e9;
            color: #53675a;
            font-size: 14px;
            vertical-align: middle;
        }

        .product-index tbody tr:hover {
            background: var(--cream);
        }

        .product-index td:first-child {
            color: var(--matcha);
            font-weight: 700;
        }

        .product-index__image {
            display: block;
            width: 82px;
            height: 62px;
            border-radius: 12px;
            background: var(--beige);
            object-fit: cover;
        }

        .product-index__actions {
            display: flex;
            gap: 8px;
            white-space: nowrap;
        }

        .product-index__actions a {
            display: inline-block;
            padding: 8px 11px;
            border: 1px solid var(--sage);
            border-radius: 9px;
            color: var(--forest);
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: background 160ms ease;
        }

        .product-index__actions a:hover {
            background: var(--matcha-pale);
        }

        .product-index__actions a:last-child {
            border-color: #e8d8ca;
            color: #895b45;
        }

        .product-index__actions a:last-child:hover {
            background: #f8eee5;
        }

        @media (max-width: 640px) {
            .product-index {
                margin: 20px auto;
            }

            .product-index__hero {
                align-items: flex-start;
                flex-direction: column;
                padding: 24px;
            }

            .product-index__count {
                display: flex;
                align-items: center;
                gap: 12px;
                text-align: left;
            }

            .product-index__count strong {
                margin: 0;
            }

            .product-index__card-heading {
                padding: 17px;
            }
        }
    </style>

    <main class="product-index">
        <header class="product-index__hero">
            <div>
                <span class="product-index__eyebrow">Forest green · product garden</span>
                <h1>รายการสินค้า</h1>
                <p>จัดการสินค้าและรายละเอียดทั้งหมดในคอลเลกชันของคุณ</p>
            </div>
            <div class="product-index__count">
                <span>สินค้าทั้งหมด</span>
                <strong>{{ $products->count() }}</strong>
            </div>
        </header>

        <section class="product-index__card">
            <div class="product-index__card-heading">
                <h2>คลังสินค้า</h2>
                <span>{{ $products->count() }} รายการ</span>
            </div>

            <div class="product-index__scroll">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">รหัส</th>
                            <th scope="col">ชื่อ</th>
                            <th scope="col">ราคา</th>
                            <th scope="col">รายระเอียด</th>
                            <th scope="col">ภาพ</th>
                            <th scope="col">จัดการ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $p)
                            <tr>
                                <td>{{ $p->id }}</td>
                                <td>{{ $p->name }}</td>
                                <td>{{ $p->price }}</td>
                                <td>{{ $p->desc }}</td>
                                <td><img class="product-index__image" src="{{$p->image}}" alt=""></td>
                                <td>
                                    <div class="product-index__actions">
                                        <a href="{{route('products.edit',$p)}}">แก้ไข 📄</a>
                                        <a href="{{route('products.delete',$p)}}">ลบ 🗑️</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>

@endsection
