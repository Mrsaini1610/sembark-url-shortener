<?php 
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\Role;
use App\Models\Company;
use App\Models\User;

class InvitationController extends Controller {
    public function showClientForm() { return view('invitations.invite_client'); }

    public function inviteClient(Request $request) {
        if (Company::count() >= 1) {
        abort(403, 'Multiple companies not allowed');
    }
        $request->validate(['name'=>'required|string','email'=>'required|email|unique:users,email']);
        $client = Company::create(['name'=>$request->name]);
        Invitation::create(['email'=>$request->email,'company_id'=>$client->id]);
        return redirect('/dashboard')->with('success','Client Invited Successfully');
    }

    public function showUserForm() { return view('invitations.invite_user'); }
    
    public function inviteUser(Request $request) {
        $request->validate(['email'=>'required|email|unique:users,email','role'=>'required|string']);
        $roleName = $request->role;
        if(in_array($roleName,['Admin','SuperAdmin'])) abort(403,'Cannot assign this role');
        $user = User::create([
            'name'=>explode('@',$request->email)[0],
            'email'=>$request->email,
            'password'=>bcrypt('password'),
            'company_id'=>auth()->user()->company_id
        ]);
        $role = Role::where('name',$roleName)->first();
        $user->roles()->attach($role->id);
        return redirect('/dashboard')->with('success','User Invited Successfully');
    }
}