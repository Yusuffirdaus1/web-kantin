<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cupstore - Multi Store Marketplace')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">
                <i class="bi bi-shop"></i> Cupstore
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('stores.index') }}">
                            <i class="bi bi-shop-window"></i> Stores
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        @if(auth()->user()->isBuyer())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('balance.index') }}">
                                    <i class="bi bi-wallet2"></i> 
                                    <strong class="text-warning">Rp {{ number_format(auth()->user()->balance, 0, ',', '.') }}</strong>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('cart.index') }}">
                                    <i class="bi bi-cart3"></i> Cart
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('buyer.orders.index') }}">
                                    <i class="bi bi-box-seam"></i> My Orders
                                </a>
                            </li>
                        @elseif(auth()->user()->isSeller())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('seller.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('seller.orders.index') }}">
                                    <i class="bi bi-receipt"></i> Orders
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('seller.withdrawals.index') }}">
                                    <i class="bi bi-cash-stack"></i> Penarikan Saldo
                                </a>
                            </li>
                        @elseif(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-gear"></i> Admin Panel
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.withdrawals.index') }}">
                                    <i class="bi bi-cash-stack"></i> Penarikan Saldo
                                    @php
                                        $pendingCount = \App\Models\Withdrawal::where('status', 'PENDING')->count();
                                    @endphp
                                    @if($pendingCount > 0)
                                        <span class="badge bg-danger rounded-pill">{{ $pendingCount }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif
                        
                        <!-- Notifications -->
                        <li class="nav-item dropdown">
                            <a class="nav-link position-relative" href="#" role="button" data-bs-toggle="dropdown" id="notificationDropdown">
                                <i class="bi bi-bell fs-5"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notif-badge" style="display: none;">
                                    0
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" style="width: 350px; max-height: 400px; overflow-y: auto;">
                                <li class="dropdown-header d-flex justify-content-between align-items-center">
                                    <span>Notifikasi</span>
                                    <button class="btn btn-sm btn-link text-decoration-none p-0" id="mark-all-read" style="font-size: 0.8rem;">
                                        <i class="bi bi-check-all"></i> Tandai Semua Dibaca
                                    </button>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <div id="notification-list">
                                    <li class="text-center py-3 text-muted">
                                        <i class="bi bi-bell-slash"></i><br>
                                        <small>Tidak ada notifikasi</small>
                                    </li>
                                </div>
                            </ul>
                        </li>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <span class="dropdown-item-text small text-muted">
                                        {{ ucfirst(auth()->user()->role) }}
                                    </span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="bi bi-box-arrow-right"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-0 rounded-0" role="alert">
            <div class="container">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-0 rounded-0" role="alert">
            <div class="container">
                <i class="bi bi-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show m-0 rounded-0" role="alert">
            <div class="container">
                <i class="bi bi-exclamation-triangle"></i> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="py-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-shop"></i> Cupstore</h5>
                    <p class="text-muted">Your trusted multi-store marketplace</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="text-muted mb-0">&copy; {{ date('Y') }} Cupstore. All rights reserved.</p>
                    <small class="text-muted">Built with Laravel & Bootstrap 5</small>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @auth
    <!-- Notification Polling Script -->
    <script>
        let lastNotificationCount = 0;
        let notificationAudio = null;
        
        // Create notification sound
        function createNotificationSound() {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            const oscillator = audioCtx.createOscillator();
            const gainNode = audioCtx.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioCtx.destination);
            
            oscillator.frequency.value = 800;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.3, audioCtx.currentTime);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.5);
            
            oscillator.start(audioCtx.currentTime);
            oscillator.stop(audioCtx.currentTime + 0.5);
        }
        
        // Fetch and update notifications
        function updateNotifications() {
            fetch('{{ route("notifications.unread-count") }}')
                .then(response => response.json())
                .then(data => {
                    const count = data.count;
                    const badge = document.getElementById('notif-badge');
                    
                    if (count > 0) {
                        badge.textContent = count > 99 ? '99+' : count;
                        badge.style.display = 'inline-block';
                        
                        // Play sound if new notification
                        if (count > lastNotificationCount && lastNotificationCount > 0) {
                            try {
                                createNotificationSound();
                            } catch (e) {
                                console.log('Audio play failed:', e);
                            }
                        }
                        lastNotificationCount = count;
                    } else {
                        badge.style.display = 'none';
                        lastNotificationCount = 0;
                    }
                })
                .catch(error => console.error('Error fetching notifications:', error));
        }
        
        // Load notification list when dropdown is opened
        document.getElementById('notificationDropdown').addEventListener('click', function(e) {
            fetch('{{ route("notifications.index") }}')
                .then(response => response.json())
                .then(notifications => {
                    const list = document.getElementById('notification-list');
                    
                    if (notifications.length === 0) {
                        list.innerHTML = `
                            <li class="text-center py-3 text-muted">
                                <i class="bi bi-bell-slash"></i><br>
                                <small>Tidak ada notifikasi</small>
                            </li>
                        `;
                        return;
                    }
                    
                    list.innerHTML = notifications.map(notif => `
                        <li>
                            <a class="dropdown-item ${notif.is_read ? '' : 'bg-light'}" 
                               href="${notif.link || '#'}" 
                               onclick="markAsRead(${notif.id})"
                               style="white-space: normal; padding: 10px 15px;">
                                <div class="d-flex">
                                    <div class="flex-shrink-0 me-2">
                                        <i class="bi ${notif.icon || 'bi-info-circle'} fs-5 ${notif.is_read ? 'text-muted' : 'text-primary'}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <strong class="d-block">${notif.title}</strong>
                                        <small class="text-muted d-block mb-1">${notif.message}</small>
                                        <small class="text-muted">
                                            <i class="bi bi-clock"></i> ${formatDate(notif.created_at)}
                                        </small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider m-0"></li>
                    `).join('');
                })
                .catch(error => console.error('Error loading notifications:', error));
        });
        
        // Mark notification as read
        function markAsRead(notifId) {
            fetch(`/notifications/${notifId}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).then(() => updateNotifications());
        }
        
        // Mark all as read
        document.getElementById('mark-all-read').addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            fetch('{{ route("notifications.mark-all-read") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).then(() => {
                updateNotifications();
                document.getElementById('notification-list').innerHTML = `
                    <li class="text-center py-3 text-muted">
                        <i class="bi bi-bell-slash"></i><br>
                        <small>Tidak ada notifikasi</small>
                    </li>
                `;
            });
        });
        
        // Format date
        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000); // seconds
            
            if (diff < 60) return 'Baru saja';
            if (diff < 3600) return Math.floor(diff / 60) + ' menit lalu';
            if (diff < 86400) return Math.floor(diff / 3600) + ' jam lalu';
            if (diff < 604800) return Math.floor(diff / 86400) + ' hari lalu';
            
            return date.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
        }
        
        // Poll for new notifications every 5 seconds
        updateNotifications(); // Initial check
        setInterval(updateNotifications, 5000);
    </script>
    @endauth
    
    @stack('scripts')
</body>
</html>
