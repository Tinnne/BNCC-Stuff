<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Edit Item</h1>
    <div>
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
        @endif
    </div>
    <form method="post" action="{{route('canteen.update', ['canteen' => $canteen])}}">
        @csrf
        @method('put')
        <div>
            <label>Name</label>
            <input type="text" name="name" placeholder="Input item name" value="{{$canteen->name}}"/>
        </div>
        <div>
            <label>Price</label>
            <input type="text" name="price" placeholder="Input item price" value="{{$canteen->price}}"/>
        </div>
        <div>
            <label>Description</label>
            <input type="text" name="description" placeholder="Input the description" value="{{$canteen->description}}"/>
        </div>
        <div>
            <label>Description</label>
            <input type="file" name="image" placeholder="Input the Image"/>
        </div>
        <div>
            <input type="submit" value = "Update">
        </div>
    </form>
</body>
</html>
