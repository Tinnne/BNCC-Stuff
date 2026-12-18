<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Input New Item</h1>
    <div>
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
        @endif
    </div>
    <form method="post" action="{{route('canteen.store')}}">
        @csrf
        @method('post')
        <div>
            <label>Name</label>
            <input type="text" name="name" placeholder="Input item name"/>
        </div>
        <div>
            <label>Price</label>
            <input type="integer" name="price" placeholder="Input item price"/>
        </div>
        <div>
            <label>Description</label>
            <input type="text" name="description" placeholder="Input the description"/>
        </div>
        <div>
            <input type="submit" value = "Save">
        </div>
    </form>
</body>
</html>
