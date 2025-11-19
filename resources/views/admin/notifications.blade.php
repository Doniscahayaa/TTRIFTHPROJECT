@extends('admin.layout')

@section('content')
  <div class="d-flex align-items-center justify-content-between mb-2">
    <h5 class="m-0">Notifikasi Pesanan</h5>
    @if(!$notes->isEmpty())
      <span class="badge bg-danger">{{ $notes->where('is_read', false)->count() }} belum dibaca</span>
    @endif
  </div>

  @if($notes->isEmpty())
    <div class="alert alert-secondary">Belum ada notifikasi.</div>
  @else
    @php $sorted = $notes->sortByDesc('created_at'); @endphp
    <style>
      .notif-list { display:flex; flex-direction:column; gap:10px; }
      .notif-item { border:1px solid #e5e7eb; border-radius:12px; padding:12px 14px; background:#fff; display:flex; flex-direction:column; }
      .notif-item.unread { background:#fff8f8; border-color:#ffd4d4; }
      .notif-head { display:flex; justify-content:space-between; align-items:flex-start; }
      .notif-title { font-size:.9rem; font-weight:700; margin:0 8px 0 0; }
      .notif-body { font-size:.75rem; color:#555; white-space:pre-line; margin-top:4px; }
      .notif-foot { display:flex; justify-content:space-between; align-items:center; margin-top:8px; }
      .notif-foot time { font-size:.65rem; color:#666; }
      .notif-action button { font-size:.65rem; padding:2px 8px; }
    </style>
    <div class="notif-list" aria-label="Daftar notifikasi terbaru">
      @foreach($sorted as $n)
        <div class="notif-item @if(!$n->is_read) unread @endif">
          <div class="notif-head">
            <div class="d-flex align-items-center">
              <span class="notif-title">{{ $n->title }}</span>
              @if(!$n->is_read)
                <span class="badge bg-danger" style="font-size:.55rem;">BARU</span>
              @else
                <span class="badge bg-secondary" style="font-size:.55rem;">DIBACA</span>
              @endif
            </div>
          </div>
          @if($n->body)
            <div class="notif-body">{{ $n->body }}</div>
          @endif
          <div class="notif-foot">
            <time datetime="{{ $n->created_at->toIso8601String() }}">{{ $n->created_at->format('d M Y H:i') }}</time>
            @if(!$n->is_read)
              <form action="{{ route('admin.notifications.read', $n->id) }}" method="POST" class="notif-action">
                @csrf
                <button class="btn btn-sm btn-outline-success">Tandai dibaca</button>
              </form>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  @endif
@endsection
