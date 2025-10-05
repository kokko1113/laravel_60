@extends('app')
@section('content')
    <a href="{{ route('item.index') }}">戻る</a>

    <form action="{{ route('item.update', $item->id) }}" method="post">
        @csrf
        @method('patch')
        店舗名
        <select name="shop_id">
            @foreach ($shops as $shop)
                <option value="{{ $shop->id }}" {{ $shop->id === $item->id ? 'selected' : '' }}>
                    {{ $shop->name }}
                </option>
            @endforeach
        </select>
        商品名 <input type="text" name="name" value="{{$item->name}}">
        値段 <input type="number" name="price" value="{{$item->price}}">
        <button class="btn btn-success">保存</button>
    </form>

    @if ($errors->any())
        <p class="text-danger">{{ $errors->first() }}</p>
    @endif
    @if (session('message'))
        <p class="text-primary">{{ session('message') }}</p>
    @endif
@endsection
