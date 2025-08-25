@extends('layouts.mainapp')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Notifications</h5>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <form action="{{ route('notifications.markAllAsRead') }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                Mark All as Read
                            </button>
                        </form>
                    @endif
                </div>

                <div class="card-body">
                    @forelse($notifications as $notification)
                        <div class="d-flex align-items-start p-3 {{ is_null($notification->read_at) ? 'bg-light' : '' }} border-bottom">
                            <div class="flex-shrink-0 me-3">
                                <i class="bi bi-box-seam fs-4 text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="mb-1">
                                    {{ $notification->data['message'] ?? 'New notification' }}
                                </div>
                                <small class="text-muted">
                                    {{ $notification->created_at->format('M d, Y \a\t g:i A') }}
                                    ({{ $notification->created_at->diffForHumans() }})
                                </small>
                            </div>
                            <div class="flex-shrink-0">
                                @if(is_null($notification->read_at))
                                    <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            Mark as Read
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-secondary">Read</span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-bell-slash fs-1 text-muted"></i>
                            <p class="text-muted mt-2">No notifications yet</p>
                        </div>
                    @endforelse

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $notifications->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection