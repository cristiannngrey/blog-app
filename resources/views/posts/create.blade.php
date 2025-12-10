<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>
</head>
<body>
    <h1>New Blog Post</h1>

    <form method="POST" action="/store">
        @csrf
        <input type="text" name="title" placeholder="Title"><br><br>
        <textarea name="content" placeholder="Write something..."></textarea><br><br>
        <button>Save</button>
    </form>
</body>
</html>
