<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Todo一覧</title>
</head>
<body>
    @extends('layouts.app')

@section('title', 'Todo一覧')

@section('content')

    <h1>Todo一覧</h1>

<form method="GET" action="{{ route('todos.index') }}">
    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="タイトル検索">

    <select name="sort">
        <option value="desc" {{ request('sort') == 'desc' ? 'selected' : '' }}>新しい順</option>
        <option value="asc" {{ request('sort') == 'asc' ? 'selected' : '' }}>古い順</option>
    </select>

    <button type="submit">検索</button>
</form>

    <p>
        <a href="{{ route('todos.create') }}">新規作成</a>
    </p>

    <ul>
        @foreach ($todos as $todo)
            <li>
                {{ $todo->title }}

                @if ($todo->is_done)
                    （完了）
                @else
                    （未完了）
                @endif

                <a href="{{ route('todos.edit', $todo) }}">編集</a>

                <form action="{{ route('todos.destroy', $todo) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('本当に削除しますか？')">削除</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>