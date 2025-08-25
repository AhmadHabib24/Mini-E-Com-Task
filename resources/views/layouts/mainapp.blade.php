<!-- resources/views/layouts/app.blade.php -->
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}">
                    {{ config('app.name', 'Laravel') }}
                </a>
                
                <div class="navbar-nav ms-auto">
                    @guest
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    @else
                        <!-- Notifications Bell (Only for Admins) -->
                        @if(Auth::user()->isAdmin())
                            <div class="nav-item dropdown me-3">
                                <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" id="notificationDropdown">
                                    <i class="bi bi-bell fs-5"></i>
                                    @if(Auth::user()->unreadNotifications->count() > 0)
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ Auth::user()->unreadNotifications->count() }}
                                            <span class="visually-hidden">unread notifications</span>
                                        </span>
                                    @endif
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" style="width: 300px; max-height: 400px; overflow-y: auto;">
                                    <li><h6 class="dropdown-header">Notifications</h6></li>
                                    
                                    @forelse(Auth::user()->notifications->take(5) as $notification)
                                        <li>
                                            <a class="dropdown-item {{ is_null($notification->read_at) ? 'bg-light' : '' }}" 
                                               href="{{ route('notifications.markAsRead', $notification->id) }}">
                                                <div class="d-flex">
                                                    <div class="flex-shrink-0">
                                                        <i class="bi bi-box-seam text-primary"></i>
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">
                                                        <div class="small">{{ $notification->data['message'] ?? 'New notification' }}</div>
                                                        <div class="text-muted small">{{ $notification->created_at->diffForHumans() }}</div>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        @if(!$loop->last)<li><hr class="dropdown-divider"></li>@endif
                                    @empty
                                        <li><span class="dropdown-item-text">No new notifications</span></li>
                                    @endforelse
                                    
                                    @if(Auth::user()->notifications->count() > 0)
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-center" href="{{ route('notifications.index') }}">
                                                View all notifications
                                            </a>
                                        </li>
                                        @if(Auth::user()->unreadNotifications->count() > 0)
                                            <li>
                                                <form action="{{ route('notifications.markAllAsRead') }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="dropdown-item text-center">
                                                        Mark all as read
                                                    </button>
                                                </form>
                                            </li>
                                        @endif
                                    @endif
                                </ul>
                            </div>
                        @endif

                        <!-- User Dropdown -->
                        <div class="dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu">
                                @if(Auth::user()->isVendor())
                                    <li><a class="dropdown-item" href="{{ route('products.index') }}">My Products</a></li>
                                @endif
                                @if(Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.products.index') }}">Manage Products</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        Logout
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </nav>

        <main class="py-4">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="container">
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Auto-refresh notification count -->
    <script>
        @auth
        @if(Auth::user()->isAdmin())
        setInterval(function() {
            fetch('{{ route("notifications.unreadCount") }}')
                .then(response => response.json())
                .then(data => {
                    const badge = document.querySelector('#notificationDropdown .badge');
                    if (data.count > 0) {
                        if (badge) {
                            badge.textContent = data.count;
                        } else {
                            // Create badge if it doesn't exist
                            const bellIcon = document.querySelector('#notificationDropdown');
                            const newBadge = document.createElement('span');
                            newBadge.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger';
                            newBadge.innerHTML = data.count + '<span class="visually-hidden">unread notifications</span>';
                            bellIcon.appendChild(newBadge);
                        }
                    } else {
                        if (badge) {
                            badge.remove();
                        }
                    }
                });
        }, 30000); // Refresh every 30 seconds
        @endif
        @endauth
    </script>
</body>
</html>