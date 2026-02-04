@extends('layouts.app')
@section('content')
<h3>URLs</h3>
<table border="1">
<tr><th>Short</th><th>Long</th><th>User</th></tr>
@foreach($urls as $u)<tr><td>{{ $u->short_code }}</td><td>{{ $u->original_url }}</td><td>{{ $u->user->name }}</td></tr>@endforeach
</table>
<h3>Members</h3>
<table border="1">
<tr><th>Name</th><th>Email</th><th>Role</th></tr>
@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->email }}</td><td>{{ $u->roles->first()->name }}</td></tr>@endforeach
</table>
@endsection