<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\BeritaLike;
use App\Models\BeritaComment;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest()->paginate(10);
        return view('berita.index', compact('beritas'));
    }

    public function show(Berita $berita)
    {
        $berita->load('comments.user', 'likes');
        $liked = false;
        if (auth()->check()) {
            $liked = $berita->likes()->where('user_id', auth()->id())->exists();
        }
        return view('berita.show', compact('berita', 'liked'));
    }

    public function like(Berita $berita)
    {
        if (!auth()->check()) return redirect()->route('login');

        $existing = $berita->likes()->where('user_id', auth()->id())->first();
        if ($existing) {
            $existing->delete();
        } else {
            BeritaLike::create(['berita_id' => $berita->id, 'user_id' => auth()->id()]);
        }
        return back();
    }

    public function commentStore(Request $request, Berita $berita)
    {
        if (!auth()->check()) return redirect()->route('login');

        $data = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        BeritaComment::create([
            'berita_id' => $berita->id,
            'user_id' => auth()->id(),
            'body' => $data['body'],
        ]);

        return back();
    }
}
