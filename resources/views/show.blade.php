<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Show Items</title>
</head>
<body>
    <h1>Item details</h1>
    <p><strong>NAME:</strong>{{$item->name}}</p>
    <h1>Item details</h1>
    <p><strong>PRICE:</strong>{{$item->price}}</p>

    <a href="{{ route('items.index') }}">Go back</a>
</body>
</html>