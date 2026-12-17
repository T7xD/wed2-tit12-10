@extends('layouts.app')

@section('title','เพิ่มสินค้าใหม้')

@section('content')
    <style>
        .product-create {
            --forest: #214331;
            --forest-deep: #173325;
            --matcha: #74875b;
            --matcha-pale: #e8eedf;
            --sage: #d7e0d2;
            --beige: #f0e9da;
            --cream: #fbf8f0;
            max-width: 900px;
            margin: 36px auto;
            color: var(--forest-deep);
            font-family: Arial, sans-serif;
        }

        .product-create *,
        .product-create *::before,
        .product-create *::after {
            box-sizing: border-box;
        }

        .product-create__intro {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            padding: 32px;
            border: 1px solid var(--sage);
            border-radius: 24px;
            background: linear-gradient(120deg, var(--matcha-pale), var(--cream));
        }

        .product-create__eyebrow {
            display: inline-block;
            margin-bottom: 12px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #fff;
            color: var(--matcha);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .product-create__intro h1 {
            margin: 0;
            color: var(--forest);
            font-size: clamp(28px, 5vw, 40px);
        }

        .product-create__intro p {
            margin: 10px 0 0;
            color: #647568;
            line-height: 1.7;
        }

        .product-create__leaf {
            display: grid;
            width: 82px;
            height: 82px;
            flex: 0 0 auto;
            place-items: center;
            border-radius: 24px;
            background: var(--forest);
            color: var(--cream);
            font-size: 38px;
        }

        .product-create__form {
            margin-top: 24px;
            padding: 30px;
            border: 1px solid var(--sage);
            border-radius: 24px;
            background: #fff;
            box-shadow: 0 18px 50px #1733250d;
        }

        .product-create__form h2 {
            margin: 0 0 24px;
            padding-bottom: 18px;
            border-bottom: 1px solid var(--matcha-pale);
            color: var(--forest);
            font-size: 19px;
        }

        .product-create__fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .product-create__field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .product-create__field--wide {
            grid-column: 1 / -1;
        }

        .product-create__field label {
            color: var(--forest);
            font-size: 14px;
            font-weight: 700;
        }

        .product-create__field input {
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border: 1px solid var(--sage);
            border-radius: 12px;
            background: var(--cream);
            color: var(--forest-deep);
            font: inherit;
        }

        .product-create__field input:focus {
            border-color: var(--matcha);
            outline: 3px solid var(--matcha-pale);
        }

        .product-create__actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 26px;
            padding-top: 20px;
            border-top: 1px solid var(--matcha-pale);
        }

        .product-create__submit {
            padding: 12px 22px;
            border: 0;
            border-radius: 12px;
            background: var(--forest);
            color: #fff;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            transition: background 160ms ease, transform 160ms ease;
        }

        .product-create__submit:hover {
            transform: translateY(-1px);
            background: var(--forest-deep);
        }

        @media (max-width: 640px) {
            .product-create {
                margin: 20px auto;
            }

            .product-create__intro,
            .product-create__form {
                padding: 22px;
            }

            .product-create__leaf {
                display: none;
            }

            .product-create__fields {
                grid-template-columns: 1fr;
            }

            .product-create__field--wide {
                grid-column: auto;
            }
        }
    </style>

    <main class="product-create">
        <header class="product-create__intro">
            <div>
                <span class="product-create__eyebrow">Matcha collection</span>
                <h1>เพิ่มสินค้าใหม่</h1>
                <p>เติมสินค้าใหม่ลงในคอลเลกชันของคุณ</p>
            </div>
            <span class="product-create__leaf" aria-hidden="true">🌱</span>
        </header>

        <form class="product-create__form" action="{{route('products.store')}}" method="POST">
            @csrf
            <h2>รายละเอียดสินค้า</h2>

            <div class="product-create__fields">
                <div class="product-create__field">
                    <label for="create-name">ชื่อสินค้า</label>
                    <input id="create-name" type="text" name="name">
                </div>

                <div class="product-create__field">
                    <label for="create-price">ราคา</label>
                    <input id="create-price" type="text" name="price">
                </div>

                <div class="product-create__field product-create__field--wide">
                    <label for="create-desc">รายระเอียด</label>
                    <input id="create-desc" type="text" name="desc">
                </div>

                <div class="product-create__field product-create__field--wide">
                    <label for="create-image">ลิ่งค์ภาพ</label>
                    <input id="create-image" type="text" name="image">
                </div>
            </div>

            <div class="product-create__actions">
                <button class="product-create__submit" type="submit">บันทึก</button>
            </div>
        </form>
    </main>

@endsection
