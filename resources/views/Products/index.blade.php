@extends('layouts.app')

@section('title','รายการสินค้า')

@section('content')

    <table border="1">
        <tr>
            <tr>รหัส</tr>
            <tr>ชื่อ</tr>
            <tr>ราคา</tr>
            <tr>รายระเอียด</tr>
            <tr>ภาพ</tr>
        </tr>
        @foreach ($products as $p)
        <tr>
            <td>{{ $p->id }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->price }}</td>
            <td>{{ $p->desc }}</td>
            <td>
                <img src="{{$p->image}}"alt="" width="200">
            </td>
        </tr>
        @endforeach
    </table>

@endsection
