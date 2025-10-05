@extends('app')
@section('content')
    <a href="{{route("coupon.index")}}">戻る</a>

    <form action="{{route("coupon.store")}}" method="post">
        @csrf
        店舗名
        <select name="shop_id">
            @foreach ($shops as $shop)
                <option value="{{$shop->id}}">{{$shop->name}}</option>
            @endforeach
        </select>
        コード <input type="text" name="code">
        割引価格 <input type="number" name="discount">
        <button class="btn btn-success">登録</button>
    </form>

    @if ($errors->any())
        <p class="text-danger">{{$errors->first()}}</p>
    @endif
    @if (session("message"))
        <p class="text-primary">{{session("message")}}</p>
    @endif
@endsection