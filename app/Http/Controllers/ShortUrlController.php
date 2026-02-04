<?php

namespace App\Http\Controllers;
use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShortUrlController extends Controller {
public function index(Request $request) {
    $user = auth()->user();
    abort_if($user->hasRole('SuperAdmin'),403);

    $query = ShortUrl::query();

    if($user->hasRole('Admin'))
        $query->where('company_id','!=',$user->company_id);

    if($user->hasRole('Member'))
        $query->where('user_id','!=',$user->id);

    $urls = $query->paginate(10);
    return view('short_urls.index', compact('urls'));
}


    public function create() {
        $user = auth()->user();
        abort_if(!$user->hasRole('Sales') && !$user->hasRole('Manager'),403);
        return view('short_urls.create');
    }

    public function store(Request $request) {
        $user = auth()->user();
        abort_if(!$user->hasRole('Sales') && !$user->hasRole('Manager'),403);
        $request->validate(['url'=>'required|url']);
        ShortUrl::create([
            'original_url'=>$request->url,
            'short_code'=>Str::random(6),
            'user_id'=>$user->id,
            'company_id'=>$user->company_id
        ]);
        return redirect()->route('dashboard');
    }
}
