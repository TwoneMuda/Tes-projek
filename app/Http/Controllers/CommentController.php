<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
        public function store(Request $request, $slug)
    {
        // 1. Cek apakah user login?
        if (!Auth::check()) {
            return redirect()->route('filament.dashboard.auth.login')
                ->with('error', 'Silakan login untuk berkomentar.');
        }

        // 2. Validasi
        $request->validate([
            'content' => 'required|string|max:500',
        ]);

        // 3. Cari Berita berdasarkan Slug
        $news = News::where('slug', $slug)->firstOrFail();

        // 4. Simpan Komentar
        Comment::create([
            'user_id' => Auth::id(),
            'news_id' => $news->id,
            'isi_komentar' => $request->content,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim!');
    }
}
