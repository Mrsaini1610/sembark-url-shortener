@extends('layouts.app')
@section('content')
<h3>URLs</h3>
<table border="1">
<tr><th>Short</th><th>Long</th></tr>
@foreach($urls as $u)<tr><td>{{ $u->short_code }}</td><td>{{ $u->original_url }}</td></tr>@endforeach
</table>
@endsection