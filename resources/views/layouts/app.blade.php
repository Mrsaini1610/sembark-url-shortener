<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
</head>
<body>

<div style="border-bottom:1px solid #ccc;padding:10px">
    <b>URL Shortener</b>

    <span style="margin-left:20px">
        <a href="/dashboard">Dashboard</a>
    </span>

    @if(auth()->check() && (auth()->user()->hasRole('Sales') || auth()->user()->hasRole('Manager')))
        <span style="margin-left:20px">
            <a href="/short-url/create">Create Short URL</a>
        </span>
    @endif

    <span style="float:right">
        <form method="POST" action="/logout">
            @csrf
            <button>Logout</button>
        </form>
    </span>
</div>

<div style="padding:15px">
    @yield('content')
</div>

</body>
</html>
