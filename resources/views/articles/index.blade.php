<h1>Articles</h1>

@if(session('success'))
<p>{{ session('success') }}</p>
@endif

<a href="{{ route('articles.create') }}">Add Article</a>

<table border="1">
<tr>
    <th>Title</th>
    <th>Author</th>
    <th>Actions</th>
</tr>

@foreach($articles as $article)
<tr>
    <td>{{ $article->title }}</td>
    <!-- <td>{{ $article->author }}</td> bghinaha twali denamique-->  
      <td>{{ $article->user->name }}</td>
    <td>
        <a href="{{ route('articles.show',$article) }}">Show</a>
        <a href="{{ route('articles.edit',$article) }}">Edit</a>

        <form action="{{ route('articles.destroy',$article) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>