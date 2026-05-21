<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>

    <h1>Create New Post</h1>

    <form action="/posts" method="POST">

        @csrf

        <div>
            <label>Title:</label><br>

            <input 
                type="text" 
                name="title"
                value="{{ old('title') }}"
            >

            @error('title')
                <p style="color:red;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        <div>
            <label>Content:</label><br>

            <textarea 
                name="content" 
                rows="5" 
                cols="40"
            >{{ old('content') }}</textarea>

            @error('content')
                <p style="color:red;">
                    {{ $message }}
                </p>
            @enderror
        </div>

        <br>

        <button type="submit">
            Create Post
        </button>

    </form>

    <br>

    <a href="/posts">Back to Posts</a>

</body>
</html>