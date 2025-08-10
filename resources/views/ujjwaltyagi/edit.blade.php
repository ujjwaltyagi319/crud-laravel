<!DOCTYPE html>
<html>
<head>
    <title>Edit Record</title>
</head>
<body>

<h2>Edit Record</h2>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('ujjwaltyagi.update', $record->id) }}" method="POST">
    @csrf
    @method('PUT')
    <p>
        Name: <input type="text" name="name" value="{{ old('name', $record->name) }}">
    </p>
    <p>
        Email: <input type="email" name="email" value="{{ old('email', $record->email) }}">
    </p>
  <p>
        mobile : <input type="mobile" name="mobile" value="{{ old('mobile', $record->mobile) }}">
    </p>

    <button type="submit">Update</button>
</form>

<a href="{{ route('ujjwaltyagi.index') }}">Back</a>

</body>
</html>
