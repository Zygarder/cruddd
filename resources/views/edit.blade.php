<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Editt</title>
</head>
<body>
    <title>edit</title>
    <form action="{{route('items.update', $item->id)}}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Name: </label>
        <input type="text" name="name" id="name" value="{{ $item->name }}" required>
        <br>
        <label for="price">Price: </label>
        <input type="number" name="price" id="price" value="{{ $item->price }}" required>
        <br>
        <br>
        <button type="submit">Edit</button>
    </form>
    <a href="{{ route('items.index') }}">back to items</a>
</body>
</html>