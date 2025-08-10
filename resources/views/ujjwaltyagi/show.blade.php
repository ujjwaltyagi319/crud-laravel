<!DOCTYPE html>
<html>
<head>
    <title>Record Details</title>
</head>
<body>

<h2>Record Details</h2>

<p><strong>ID:</strong> {{ $record->id }}</p>
<p><strong>Name:</strong> {{ $record->name }}</p>
<p><strong>Email:</strong> {{ $record->email }}</p>
<p><strong>mobile:</strong> {{ $record->mobile }}</p>

<a href="{{ route('ujjwaltyagi.index') }}">Back</a>

</body>
</html>
