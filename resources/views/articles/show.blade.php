<h1>{{ $article->title }}</h1>

<p>{{ $article->content }}</p>

<!-- <p>Author: {{ $article->author }}</p> bghinaha twali denamique-->
 <p>Author: {{ $article->user->name }}</p>