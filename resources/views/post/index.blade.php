<x-layout :title="$page_title">
<h2>blog</h2>
@foreach ($posts as $post)

<h2 class="text-2xl">{{ $post->title }}</h2>
<h2 class="text-1xl">{{ $post->author }}</h2>
<p>{{ $post->body }}</p>


<ul>
    @foreach ($post->comments as $comment)

<li>{{ $comment->content }}, {{ $comment->author }}</li>

@endforeach
</ul>

@endforeach
{{ $posts->links() }}
</x-layout>