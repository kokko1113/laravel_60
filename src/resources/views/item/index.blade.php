@extends('app')
@section('content')
    <h1>商品一覧</h1>
    <a href="{{route("logout")}}" class="btn btn-outline-danger">ログアウト</a>

    <a href="{{route("item.create")}}" class="btn btn-primary">商品新規登録</a>
    
    <a href="{{route("coupon.index")}}">クーポン一覧</a>

    <table class="table">
        <tr>
            <th>店舗名</th>
            <th>商品名</th>
            <th>値段</th>
            <th></th>
            <th></th>
        </tr>
        @foreach ($items as $item)
            <tr>
                <td>{{$item->shop->name}}</td>
                <td>{{$item->name}}</td>
                <td>{{$item->price}}</td>
                <td><a href="{{route("item.edit",$item->id)}}" class="btn btn-success">編集</a></td>
                <td>
                    <form action="{{route("item.destroy",$item->id)}}" method="post">
                        @csrf
                        @method("delete")
                        <button class="btn btn-danger" onclick="return confirm('削除してよろしいですか？')">削除</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection