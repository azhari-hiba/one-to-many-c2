<h1>Edit Article</h1>

<form method="POST" action="{{ route('articles.update',$article) }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $article->title }}"><br>

    <textarea name="content">{{ $article->content }}</textarea><br>

    <!-- <input type="text" name="author" value="{{ $article->author }}"><br> -->

    <button type="submit">Update</button>
</form>