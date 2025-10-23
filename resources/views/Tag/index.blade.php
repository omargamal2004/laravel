<x-layout :title="$page_title">
<h2>Tags</h2>
@foreach($Tags as $Tag)

<h2>{{ $Tag->title }}</h2>



@endforeach
</x-layout>