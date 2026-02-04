@extends('layouts.app')
@section('content')
<h3>Clients</h3><a href="/invite-client">Invite</a>
<table border="1">
<tr><th>Name</th><th>Users</th><th>Total URLs</th></tr>
@foreach($clients as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->users_count }}</td><td>{{ $c->short_urls_count }}</td></tr>@endforeach
</table>
@endsection