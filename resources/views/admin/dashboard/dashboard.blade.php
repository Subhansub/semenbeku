<div class="card mb-3">
    <div class="card-header bg-dark text-white">
        Notifikasi
    </div>
    <div class="card-body">
        @if($notifications->count() > 0)
            <ul class="list-group">
                @foreach($notifications as $notif)
                    <li class="list-group-item">
                        <strong>{{ $notif->title }}</strong><br>
                        <small>{{ $notif->message }}</small>
                        <br>
                        <span class="badge bg-info">
                            {{ $notif->created_at->diffForHumans() }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="alert alert-info">
                Tidak ada notifikasi
            </div>
        @endif
    </div>
</div>