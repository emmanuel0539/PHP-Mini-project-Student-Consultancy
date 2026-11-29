<h1>{{ $post->title }}</h1>

@if($post->featured_image)
    <img src="{{ asset('storage/' . $post->featured_image) }}" width="600">
@endif

<p>{!! $post->content !!}</p>
