<form action="{{ route('ujjwaltyagi.store') }}" method="POST">
    @csrf
    <p>
        <label>Name:</label><br>
        <input type="text" name="name" placeholder="Enter name">
    </p>
    <p>
        <label>Email:</label><br>
        <input type="email" name="email" placeholder="Enter email">
    </p>
     <p>
        <label>mobile:</label><br>
        <input type="mobile" name="mobile" placeholder="Enter mobile">
    </p>
    <button type="submit">Save</button>
</form>
