<!DOCTYPE html>
<html>
<head>
    <title>My Blog</title>
</head>
<body>
    <h1>My Blog Posts</h1>
    <a href="/create">New Post</a>

    @foreach($posts as $post)
        <div style="border:1px solid #ccc; margin:10px 0; padding:10px;">
            <h2>{{ $post->title }}</h2>
            <p>{{ $post->content }}</p>
        </div>
    @endforeach
</body>
</html>
