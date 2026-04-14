
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Panel Museum Brawijaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Bree+Serif&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Bree Serif', serif;
            background-color: #f5f5f5;
        }
        
        .admin-navbar {
            background: #663300;
            padding: 1rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .admin-navbar h1 {
            margin: 0;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }
        
        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
            font-family: 'Bree Serif', serif;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .container-admin {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            border: 1px solid #c3e6cb;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
            border: 1px solid #f5c6cb;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        
        .sidebar {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .sidebar h3 {
            color: #663300;
            margin-top: 0;
            border-bottom: 2px solid #663300;
            padding-bottom: 0.75rem;
        }
        
        .sidebar a {
            display: block;
            padding: 0.75rem;
            color: #333;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
            margin-bottom: 0.5rem;
        }
        
        .sidebar a:hover {
            background: #f0f0f0;
            color: #663300;
            font-weight: 600;
        }
        
        .sidebar a.active {
            background: #663300;
            color: white;
            font-weight: 600;
        }
    </style>
    @yield('css')
</head>
<body>

    <!-- Admin Navbar -->
    <nav class="admin-navbar">
        <h1>
            <i class="fas fa-lock"></i>Admin Panel
        </h1>
        
        <div class="navbar-right">
            <div class="user-info">
                <i class="fas fa-user-circle" style="font-size: 1.5rem;"></i>
                <div>
                    <div style="font-size: 0.85rem; color: #ccc;">Logged in as</div>
                    <strong>{{ Auth::user()->name }}</strong>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>Logout
                </button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-admin">
        
        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @yield('content')
    </div>

    @yield('js')

</body>
</html>