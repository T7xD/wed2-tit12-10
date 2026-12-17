@extends('layouts.app')

@section('title','แก้ไขสินค้า')

@section('content')
    <style>
        .product-edit {
            --forest: #214331;
            --forest-deep: #173325;
            --matcha: #74875b;
            --matcha-pale: #e8eedf;
            --sage: #d7e0d2;
            --beige: #f0e9da;
            --cream: #fbf8f0;
            max-width: 1040px;
            margin: 36px auto;
            color: var(--forest-deep);
            font-family: Arial, sans-serif;
        }

        .product-edit *,
        .product-edit *::before,
        .product-edit *::after {
            box-sizing: border-box;
        }

        .product-edit__header {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 20px;
            padding: 30px 34px;
            border-radius: 24px 24px 0 0;
            background: linear-gradient(120deg, var(--forest-deep), var(--forest));
            color: var(--cream);
        }

        .product-edit__eyebrow {
            display: inline-block;
            margin-bottom: 12px;
            color: #dce8ca;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }

        .product-edit__header h1 {
            margin: 0;
            font-size: clamp(28px, 5vw, 38px);
        }

        .product-edit__header p {
            margin: 9px 0 0;
            color: #ffffffc7;
            line-height: 1.6;
        }

        .product-edit__id {
            padding: 9px 14px;
            border: 1px solid #ffffff3b;
            border-radius: 12px;
            background: #ffffff12;
            color: #fff;
            font-size: 13px;
            white-space: nowrap;
        }

        .product-edit__panel {
            display: grid;
            grid-template-columns: minmax(190px, 0.65fr) minmax(0, 1.35fr);
            overflow: hidden;
            border: 1px solid var(--sage);
            border-top: 0;
            border-radius: 0 0 24px 24px;
            background: #fff;
            box-shadow: 0 18px 50px #1733250d;
        }

        .product-edit__note {
            padding: 28px;
            background: var(--beige);
        }

        .product-edit__note-mark {
            display: grid;
            width: 52px;
            height: 52px;
            margin-bottom: 20px;
            place-items: center;
            border-radius: 17px;
            background: var(--matcha-pale);
            color: var(--forest);
            font-size: 26px;
        }

        .product-edit__note h2 {
            margin: 0;
            color: var(--forest);
            font-size: 18px;
        }

        .product-edit__note p {
            margin: 10px 0 0;
            color: #647568;
            font-size: 14px;
            line-height: 1.7;
        }

        .product-edit__form {
            padding: 30px;
        }

        .product-edit__form h2 {
            margin: 0 0 22px;
            color: var(--forest);
            font-size: 19px;
        }

        .product-edit__fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .product-edit__field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .product-edit__field--wide {
            grid-column: 1 / -1;
        }

        .product-edit__field label {
            color: var(--forest);
            font-size: 14px;
            font-weight: 700;
        }

        .product-edit__field input {
            width: 100%;
            min-height: 46px;
            padding: 11px 14px;
            border: 1px solid var(--sage);
            border-radius: 12px;
            background: var(--cream);
            color: var(--forest-deep);
            font: inherit;
        }

        .product-edit__field input:focus {
            border-color: var(--matcha);
            outline: 3px solid var(--matcha-pale);
        }

        .product-edit__actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid var(--matcha-pale);
        }

        .product-edit__submit {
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

        .product-edit__submit:hover {
            transform: translateY(-1px);
            background: var(--forest-deep);
        }

        @media (max-width: 700px) {
            .product-edit {
                margin: 20px auto;
            }

            .product-edit__header,
            .product-edit__form,
            .product-edit__note {
                padding: 22px;
            }

            .product-edit__panel {
                grid-template-columns: 1fr;
            }

            .product-edit__note {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .product-edit__note-mark {
                flex: 0 0 auto;
                margin: 0;
            }
        }

        @media (max-width: 480px) {
            .product-edit__header {
                align-items: flex-start;
                flex-direction: column;
            }

            .product-edit__fields {
                grid-template-columns: 1fr;
            }

            .product-edit__field--wide {
                grid-column: auto;
            }
        }
    </style>

    <main class="product-edit">
        <header class="product-edit__header">
            <div>
                <span class="product-edit__eyebrow">Forest green · item details</span>
                <h1>แก้ไขสินค้า</h1>
                <p>ปรับข้อมูลสินค้าให้เป็นปัจจุบัน</p>
            </div>
            <span class="product-edit__id">รหัสสินค้า #{{ $products->id }}</span>
        </header>

        <section class="product-edit__panel">
            <aside class="product-edit__note">
                <span class="product-edit__note-mark" aria-hidden="true">✦</span>
                <div>
                    <h2>ดูแลรายละเอียด</h2>
                    <p>แก้ไขข้อมูลในช่องด้านข้าง แล้วบันทึกเพื่ออัปเดตสินค้า</p>
                </div>
            </aside>

            <div class="product-edit__form">
                <h2>รายละเอียดสินค้า</h2>
                <form action="{{route('products.update',$products)}}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="product-edit__fields">
                        <div class="product-edit__field">
                            <label for="edit-name">ชื่อสินค้า</label>
                            <input id="edit-name" type="text" name="name" value="{{$products->name}}">
                        </div>

                        <div class="product-edit__field">
                            <label for="edit-price">ราคา</label>
                            <input id="edit-price" type="text" name="price" value="{{$products->price}}">
                        </div>

                        <div class="product-edit__field product-edit__field--wide">
                            <label for="edit-desc">รายระเอียด</label>
                            <input id="edit-desc" type="text" name="desc" value="{{$products->desc}}">
                        </div>

                        <div class="product-edit__field product-edit__field--wide">
                            <label for="edit-image">ลิ่งค์ภาพ</label>
                            <input id="edit-image" type="text" name="image" value="{{$products->image}}">
                        </div>
                    </div>

                    <div class="product-edit__actions">
                        <button class="product-edit__submit" type="submit">บันทึกการแก้ไข</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

@endsection
