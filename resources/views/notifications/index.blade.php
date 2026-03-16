@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">My Notifications</h1>
    @if($notifications->where('is_read', false)->count() > 0)
        <form method="POST" action="{{ route('notifications.markAllRead') }}">
            @csrf
            <button class="btn btn-outline-dark btn-sm" type="submit">Mark All as Read</button>
        </form>
    @endif
</div>

<div class="card">
    <ul class="list-group list-group-flush">
        @forelse($notifications as $notification)
            <li class="list-group-item {{ !$notification->is_read ? 'bg-light' : '' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-{{ $notification->type }}">{{ ucfirst($notification->type) }}</span>
                            <strong>{{ $notification->title }}</strong>
                            @if(!$notification->is_read)
                                <span class="badge bg-primary">New</span>
                            @endif
                        </div>
                        <p class="mb-1">{{ $notification->message }}</p>
                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                    </div>
                    @if($notification->link || !$notification->is_read)
                        <form method="POST" action="{{ route('notifications.markAsRead', $notification) }}">
                            @csrf
                            <button class="btn btn-sm {{ $notification->link ? 'btn-dark' : 'btn-outline-secondary' }}" type="submit">
                                {{ $notification->link ? 'View' : 'Mark Read' }}
                            </button>
                        </form>
                    @endif
                </div>
            </li>
        @empty
            <li class="list-group-item text-center text-muted py-5">
                No notifications yet.
            </li>
        @endforelse
    </ul>
</div>

<div class="mt-3">
    {{ $notifications->links() }}
</div>
@endsection
