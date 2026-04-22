<div>
    <h1>Add New Book</h1>
    <form action="{{ route('books.store') }}" method="post">
        @csrf
        <label for="title">Title:</label>
        <input type="text" name="title" id="title" required>
        <hr>
        <label for="author">Author:</label>
        <input type="text" name="author" id="author" required>
        <hr>
        <label for="published_date">Published Date:</label>
        <input type="date" id="published_date" name="published_date" required>
        <button type="submit">Create</button>
    </form>    
</div>
