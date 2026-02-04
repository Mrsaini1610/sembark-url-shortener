<table border="1">
<tr><th>Short</th><th>Long</th><th>Created</th></tr>
@foreach($urls as $u)<tr><td>{{ $u->short_code }}</td><td>{{ $u->original_url }}</td><td>{{ $u->created_at->format('d M Y') }}</td></tr>@endforeach
</table>
{{ $urls->links() }}


