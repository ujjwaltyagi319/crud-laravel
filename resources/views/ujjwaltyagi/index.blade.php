<!DOCTYPE html>
<html>
<head>
    <title>Ujjwal Tyagi CRUD</title>
</head>
<body>

<h2>All Records</h2>

<a href="{{ route('ujjwaltyagi.create') }}">Add New</a>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>mobile</th>

        <th>Actions</th>
    </tr>
    @foreach($data as $item)
    <tr>
        <td>{{ $item->id }}</td>
        <td>{{ $item->name }}</td>
        <td>{{ $item->email }}</td>
         <td>{{ $item->mobile }}</td>

        <td>
            <a href="{{ route('ujjwaltyagi.show', $item->id) }}">View</a> |
            <a href="{{ route('ujjwaltyagi.edit', $item->id) }}">Edit</a> |
            <form action="{{ route('ujjwaltyagi.destroy', $item->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Delete this record?')">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

</body>
</html>
