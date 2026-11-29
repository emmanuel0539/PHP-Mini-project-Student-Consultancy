<h1>Blog</h1>

@foreach($posts as $post)
    <h2>
        <a href="{{ url('/blog/' . $post->slug) }}">
            {{ $post->title }}
        </a>
    </h2>
    <p>{{ Str::limit(strip_tags($post->content), 150) }}</p>
@endforeach

{{ $posts->links() }}
