@extends('layouts.app')

@section('title', $news->title)

@section('content')
  <div class="container mt-5 pt-5">
      
      {{-- Tombol Kembali (Link ke route landing) --}}
      <a href="{{ route('landing') }}" class="btn btn-outline-secondary mb-3 text-decoration-none">
          &larr; Kembali
      </a>

      <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">

              {{-- JUDUL --}}
              <h1 class="fw-bold mb-4">{{ $news->title }}</h1>

              {{-- GAMBAR ARTIKEL --}}
              <div class="position-relative mb-3">
                  <img src="{{ asset('storage/' . $news->thumbnail) }}" 
                       class="img-fluid rounded-3 w-100" 
                       alt="{{ $news->title }}">
                  
                  {{-- KATEGORI --}}
                  <span class="badge bg-dark position-absolute top-0 end-0 m-3 px-3 py-2 fs-6">
                      {{ $news->newsCategory->title }}
                  </span>
              </div>

              {{-- INFO ARTIKEL --}}
              <div class="d-flex align-items-center text-muted small mb-4 flex-wrap">
                 <p class="text-muted mb-4">
                    <span class="fw-bold">{{ $news->author->user->name }}</span> - 
                    {{ $news->created_at->format('d F Y') }}
                 </p>
              </div>

              {{-- ISI ARTIKEL --}}
              {{-- PENTING: Gunakan {!! !!} karena data dari RichEditor adalah HTML --}}
              <article class="text-secondary lh-lg">
                  {!! $news->content !!}
              </article>

              <hr class="my-5">

              <div class="card shadow-sm border-0 bg-light">
                  <div class="card-body p-4">
                      
                      <h4 class="mb-4 fw-bold">Komentar ({{ $news->comments->count() }})</h4>

                      {{-- 1. FORM INPUT KOMENTAR --}}
                      @auth
                          <form action="{{ route('news.comment.store', $news->slug) }}" method="POST" class="mb-5">
                              @csrf
                              <div class="form-floating mb-3">
                                  <textarea class="form-control" name="content" placeholder="Tulis komentar..." id="floatingTextarea2" style="height: 100px" required></textarea>
                                  <label for="floatingTextarea2">Tulis komentar Anda...</label>
                              </div>
                              <div class="d-flex justify-content-end">
                                  <button type="submit" class="btn btn-primary px-4">Kirim Komentar</button>
                              </div>
                          </form>
                      @else
                          {{-- Jika belum login --}}
                          <div class="alert alert-warning d-flex align-items-center" role="alert">
                              <i class="bi bi-exclamation-circle-fill me-2"></i>
                              <div>
                                  Ingin berkomentar? Silakan <a href="/dashboard/login" class="alert-link">Login</a> terlebih dahulu.
                              </div>
                          </div>
                      @endauth

                      {{-- 2. DAFTAR KOMENTAR --}}
                      <div class="comment-list">
                          @forelse($news->comments as $comment)
                              <div class="d-flex mb-4">
                                  {{-- Avatar Inisial --}}
                                  <div class="flex-shrink-0">
                                    @if($comment->user->avatar)
                                            <img src="{{ asset('storage/' . $comment->user->avatar) }}" 
                                            class="rounded-circle border shadow-sm" 
                                            style="width: 45px; height: 45px; object-fit: cover;">
                                    @else
                                      <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center fw-bold shadow-sm" 
                                           style="width: 45px; height: 45px;">
                                          {{ substr($comment->user->name ?? 'A', 0, 1) }}
                                      </div>
                                    @endif
                                  </div>
                                  
                                  {{-- Isi Komentar --}}
                                  <div class="flex-grow-1 ms-3 bg-white p-3 rounded shadow-sm">
                                      <div class="d-flex justify-content-between align-items-center mb-1">
                                          <h6 class="fw-bold mb-0 text-dark">{{ $comment->user->name ?? 'User Terhapus' }}</h6>
                                          <small class="text-muted" style="font-size: 0.8rem;">
                                              {{ $comment->created_at->diffForHumans() }}
                                          </small>
                                      </div>
                                      <p class="mb-0 text-secondary small">
                                          {{ $comment->isi_komentar }}
                                      </p>
                                  </div>
                              </div>
                          @empty
                              <div class="text-center py-4 text-muted">
                                  <p class="mb-0">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                              </div>
                          @endforelse
                      </div>

                  </div>
              </div>
            </div>
        </div>
    </div>
      
  </div>
@endsection
