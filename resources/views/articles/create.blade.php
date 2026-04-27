<h1>Create Article</h1>

<form method="POST" action="{{ route('articles.store') }}">
    @csrf

    <input type="text" name="title" placeholder="Title"><br>

    <textarea name="content" placeholder="Content"></textarea><br>

    <!-- <input type="text" name="author" placeholder="Author"><br> -->

    <button type="submit">Save</button>
</form>