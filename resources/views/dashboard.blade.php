@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Welcome, {{ Auth::user()->name }}</h1>
    <p>You are now logged in.</p>
    <a href="{{ route('ujjwaltyagi.index') }}" class="btn btn-primary">Go to CRUD</a>
</div>
@endsection
