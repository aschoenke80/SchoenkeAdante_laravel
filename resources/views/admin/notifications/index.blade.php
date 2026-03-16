@extends('admin.layouts.app')

@section('content')
<h1 class="h3 fw-bold mb-3">Notifications</h1>

<div class="card mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Send Notification</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.notifications.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Title *</label>
                    <input type="text" name="title" class="form-control" placeholder="Notification title" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Type *</label>
                    <select name="type" class="form-select" required>
                        <option value="info">Info</option>
                        <option value="success">Success</option>
                        <option value="warning">Warning</option>
                        <option value="danger">Alert</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Recipient</label>
                    <select name="user_id" class="form-select" id="user-select">
                        <option value="">Select user (or global)</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Global</label>
                    <div class="form-check mt-2">
                        <input type="checkbox" name="is_global" value="1" class="form-check-input" id="is-global">
                        <label class="form-check-label" for="is-global">All Users</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Message *</label>
                    <textarea name="message" class="form-control" rows="2" placeholder="Notification message" required></textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Link (optional)</label>
                    <input type="text" name="link" class="form-control" placeholder="/orders or https://...">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <button class="btn btn-dark d-block w-100" type="submit">Send</button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Message</th>
                    <th>Type</th>
                    <th>Recipient</th>
                    <th>Sent</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $notification)
                    <tr>
                        <td><strong>{{ $notification->title }}</strong></td>
                        <td><small>{{ Str::limit($notification->message, 60) }}</small></td>
                        <td>
                            <span class="badge bg-{{ $notification->type }}">{{ ucfirst($notification->type) }}</span>
                        </td>
                        <td>
                            @if($notification->is_global)
                                <span class="badge bg-dark">All Users</span>
                            @else
                                {{ $notification->user->name ?? 'Deleted User' }}
                            @endif
                        </td>
                        <td><small>{{ $notification->created_at->diffForHumans() }}</small></td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('admin.notifications.destroy', $notification) }}" class="d-inline" onsubmit="return confirm('Delete this notification?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No notifications sent yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $notifications->links() }}
</div>

<script>
document.getElementById('is-global').addEventListener('change', function() {
    document.getElementById('user-select').disabled = this.checked;
});
</script>
@endsection
