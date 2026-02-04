@extends('layouts.app')
@section('content')
<form method="POST" action="/short-url">@csrf
<input type="text" name="url" placeholder="Long URL">
<button>Generate</button>
</form>
@endsection