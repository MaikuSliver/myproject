@php
    use Illuminate\Support\Facades\Auth;
@endphp 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fc;
        }

        /* TOP BAR */
        .topbar {
            background: linear-gradient(90deg, #0033a0, #0056ff);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .brand {
            font-weight: bold;
            font-size: 20px;
        }

        .brand span {
            color: #ffcc00;
        }

        .logout-btn {
            background: #ffcc00;
            border: none;
            padding: 6px 12px;
            font-weight: bold;
            color: #0033a0;
            border-radius: 6px;
        }

        /* DASHBOARD CONTENT */
        .main {
            padding: 20px;
        }

        .card-box {
            border-radius: 12px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .blue { background: #0056ff; }
        .yellow { background: #ffcc00; color: #0033a0; }
        .darkblue { background: #0033a0; }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        @media (max-width: 900px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .stats {
                grid-template-columns: 1fr;
            }
        }

        /* Sidebar hover */
        .offcanvas-body a:hover {
            background: #ffcc00;
            color: #0033a0 !important;
            transition: 0.3s;
        }
        .offcanvas {
    transition: transform 0.45s cubic-bezier(0.25, 0.8, 0.25, 1) !important;
}

/* Smooth backdrop fade */
.offcanvas-backdrop.show {
    opacity: 0.6;
    transition: opacity 0.3s ease;
}

/* Smooth menu items animation */
.offcanvas-body a {
    transform: translateX(-10px);
    opacity: 0;
    animation: slideIn 0.4s forwards;
}

.offcanvas.show .offcanvas-body a:nth-child(1) { animation-delay: 0.05s; }
.offcanvas.show .offcanvas-body a:nth-child(2) { animation-delay: 0.10s; }
.offcanvas.show .offcanvas-body a:nth-child(3) { animation-delay: 0.15s; }
.offcanvas.show .offcanvas-body a:nth-child(4) { animation-delay: 0.20s; }
.offcanvas.show .offcanvas-body a:nth-child(5) { animation-delay: 0.25s; }

@keyframes slideIn {
    to {
        transform: translateX(0);
        opacity: 1;
    }
}
.offcanvas-body {
    box-shadow: inset 0 0 20px rgba(0,0,0,0.2);
}

.offcanvas-header {
    box-shadow: 0 2px 10px rgba(0,0,0,0.3);
}
    </style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="d-flex align-items-center gap-3">

        <!-- MENU BUTTON -->
        <button class="btn btn-warning fw-bold" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
            ☰ Menu
        </button>

        <div class="brand">
            GAISANO <span>GRAND DASHBOARD</span>
        </div>
    </div>

    <div class="d-flex align-items-center">
        <div class="text-white me-3">
            Hello, <b>{{ Auth::user()->name }}</b>
        </div>

        <!-- LOGOUT -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="logout-btn">Logout</button>
        </form>
    </div>
</div>

<!-- OFFCANVAS SIDEBAR -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="sidebar">

    <div class="offcanvas-header" style="background:#0033a0; color:white;">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body p-0" style="background:#0033a0; height:100%;">

        <a href="#" class="nav-link text-white p-3">📊 Dashboard</a>
        <a href="#" class="nav-link text-white p-3">🛒 Sales</a>
        <a href="#" class="nav-link text-white p-3">📦 Inventory</a>
        <a href="#" class="nav-link text-white p-3">👥 Users</a>
        <a href="#" class="nav-link text-white p-3">⚙ Settings</a>

    </div>
</div>

<!-- MAIN CONTENT -->
<div class="main">

   <div class="mb-4">
    <h2>Welcome, {{ Auth::user()->name }} 👋</h2>
    <p class="text-muted">Here is your system overview</p>
</div>

    <!-- STATS -->
    <div class="stats">

        <div class="card-box blue">
            <h5>Total Sales</h5>
            <h2>₱ 120,450</h2>
            <small>+12% today</small>
        </div>

        <div class="card-box yellow">
            <h5>Orders</h5>
            <h2>320</h2>
            <small>+8 new orders</small>
        </div>

        <div class="card-box darkblue">
            <h5>Users</h5>
            <h2>45</h2>
            <small>Active accounts</small>
        </div>

        <div class="card-box blue">
            <h5>Inventory</h5>
            <h2>1,250 items</h2>
            <small>Stock status OK</small>
        </div>

    </div>

    <!-- TABLE -->
    <div class="mt-4">
        <h4>Recent Activity</h4>

        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Action</th>
                    <th>User</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>#001</td>
                    <td>Login</td>
                    <td>Admin</td>
                    <td>Success</td>
                </tr>
                <tr>
                    <td>#002</td>
                    <td>Added Product</td>
                    <td>Admin</td>
                    <td>Success</td>
                </tr>
                <tr>
                    <td>#003</td>
                    <td>Update Inventory</td>
                    <td>Admin</td>
                    <td>Pending</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>

<!-- BOOTSTRAP JS (IMPORTANT) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>