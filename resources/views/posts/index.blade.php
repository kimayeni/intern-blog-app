<!DOCTYPE html>
<html>
<head>
    <title>All Posts</title>
</head>
<body>

    <h1>All Blog Posts</h1>

    @if(session('success'))
    <p style="color:green;">
        {{ session('success') }}
    </p>
@endif

    @foreach($posts as $post)
        <div style="margin-bottom: 20px;">
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>

            <a href="/posts/{{ $post->id }}">Read More</a>
        </div>
    @endforeach

</body>
</html>