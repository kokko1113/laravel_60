@extends('app')
@section('content')
    <h1>クーポン一覧</h1>
    <a href="{{route("item.index")}}">戻る</a>

    <a href="{{route("coupon.create")}}" class="btn btn-primary">クーポン新規登録</a>

    <table class="table">
        <tr>
            <th>店舗名</th>
            <th>コード</th>
            <th>割引価格</th>
            <th></th>
            <th></th>
        </tr>
        @foreach ($items as $item)
            <tr>
                <td>{{$item->shop->name}}</td>
                <td>{{$item->code}}</td>
                <td>{{$item->discount}}</td>
                <td><a href="" class="btn btn-success">編集</a></td>
                <td>
                    <form action="{{route("coupon.destroy",$item->id)}}" method="post">
                        @csrf
                        @method("delete")
                        <button class="btn btn-danger" onclick="return confirm('削除してよろしいですか？')">削除</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
@endsection