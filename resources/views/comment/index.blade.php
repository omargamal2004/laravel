<x-layout :title="$page_title">
<h2>comments test</h2>
@foreach ($Comments as $Comment)

<h2 class="text-2xl">{{ $Comment->content }}</h2>
<h2 class="text-1xl">{{ $Comment->author }}</h2>
<a href="/blog/{{ $Comment->post->id }}">{{ $Comment->post->title }}</a>

@endforeach
{{ $Comments->links() }}
</x-layout>