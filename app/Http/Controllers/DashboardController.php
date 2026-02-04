<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('SuperAdmin')) {
            $clients = Company::withCount(['users','shortUrls'])->paginate(10);
            return view('dashboard.super_admin', compact('clients'));
        }

        if ($user->hasRole('Admin')) {
            $urls = ShortUrl::where('company_id','!=',$user->company_id)->paginate(10);
            $users = User::where('company_id',$user->company_id)->paginate(10);
            return view('dashboard.admin', compact('urls','users'));
        }

        $urls = ShortUrl::where('user_id','!=',$user->id)->paginate(10);
        return view('dashboard.member', compact('urls'));
    }
}

