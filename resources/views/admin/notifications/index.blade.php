@extends('admin.layouts.app')

@section('title', 'Notifikasi')

@section('content')


<div class="page-content">

    {{-- HEADER --}}
    <div class="notification-header d-flex justify-content-between align-items-center flex-wrap gap-2">

        <div>

            <h6>
                Notifikasi
            </h6>

            <small>
                Aktivitas terbaru sistem
            </small>

        </div>

        <div class="d-flex gap-1">

            <form action="{{ route('admin.notifications.readAll') }}"
                  method="POST">

                @csrf

                <button class="btn btn-custom btn-header-primary">
                    Dibaca
                </button>

            </form>

            <form action="{{ route('admin.notifications.deleteAll') }}"
                  method="POST">

                @csrf
                @method('DELETE')

                <button class="btn btn-custom btn-header-danger">
                    Hapus
                </button>

            </form>

        </div>

    </div>

    {{-- LIST --}}
    <div class="notification-card">

        @forelse($notifications as $notification)

        <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }}">

            {{-- ICON --}}
            @if($notification->type == 'success')

                <div class="notification-icon icon-success">
                    ✓
                </div>

            @elseif($notification->type == 'warning')

                <div class="notification-icon icon-warning">
                    !
                </div>

            @elseif($notification->type == 'danger')

                <div class="notification-icon icon-danger">
                    ✕
                </div>

            @else

                <div class="notification-icon icon-info">
                    i
                </div>

            @endif

            {{-- CONTENT --}}
            <div class="flex-grow-1">

                <div class="d-flex justify-content-between align-items-start">

                    <div>

                        <div class="notification-title">
                            {{ $notification->title }}
                        </div>

                        <div class="notification-message">
                            {{ $notification->message }}
                        </div>

                    </div>

                    @if(!$notification->is_read)

                        

                    @endif

                </div>

                <div class="d-flex justify-content-between align-items-center mt-2">

                    <div class="notification-time">
                        {{ $notification->created_at->diffForHumans() }}
                    </div>

                    <div class="d-flex gap-1">

                        @if(!$notification->is_read)

                        <form action="{{ route('admin.notifications.read', $notification->id) }}"
                              method="POST">

                            @csrf

                            <button class="btn btn-custom btn-read">
                                Dibaca
                            </button>

                        </form>

                        @endif

                        <form action="{{ route('admin.notifications.destroy', $notification->id) }}"
                              method="POST">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-custom btn-delete">
                                Hapus
                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

        @empty

        <div class="empty-notification">

            <h6 class="fw-bold mb-1">
                Belum ada notifikasi
            </h6>

            <small>
                Notifikasi terbaru akan muncul di sini
            </small>

        </div>

        @endforelse

    </div>

</div>

@endsection