<form method="POST" action="/invite-user">@csrf
<input name="email">
<select name="role"><option>Member</option><option>Sales</option></select>
<button>Invite</button>
</form>