<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Canteen Food</h1>
    <div>
        @if (session()->has('success'))
            <div>
                {{Session('success')}}
            </div>
        @endif
    </div>
    <div>
        <div>
            <a href="{{route('canteen.create')}}">Insert New Item</a>
        </div>
        <table border = "1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Image</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            @foreach ($canteens as $canteen)
                <tr>
                    <td>{{$canteen->id}}</td>
                    <td>{{$canteen->name}}</td>
                    <td>{{$canteen->price}}</td>
                    <td>{{$canteen->description}}</td>
                    <td>
                        <img src="{{asset('foodimage/'.$canteen->image)}}" alt="" style="width: 200px;">
                    </td>
                    <td>
                        <a href="{{route('canteen.edit', ['canteen' => $canteen])}}">Edit</a>
                    </td>
                    <td>
                        <form method="post" action="{{route('canteen.delete', ['canteen' => $canteen])}}">
                            @csrf
                            @method('delete')
                            <input type="submit" value = "Delete">
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
</body>
</html>
