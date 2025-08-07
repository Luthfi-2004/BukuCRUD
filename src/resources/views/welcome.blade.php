<!DOCTYPE html>
<html>
<head>
    <title>Data Post</title>
</head>
<body>
    <h1>List Post</h1>
    <ul>
        @foreach ($posts as $post)
            <li><strong>{{ $post->title }}</strong>: {{ $post->content }}</li>
        @endforeach
    </ul>
</body>
</html>
