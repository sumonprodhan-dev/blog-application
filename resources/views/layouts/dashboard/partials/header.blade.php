<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --sidebar-width: 250px; }
        body { background-color: #f4f7f6; font-family: 'Inter', sans-serif; }
        .sidebar { width: var(--sidebar-width); height: 100vh; position: fixed; background: #2c3e50; color: #fff; transition: all 0.3s; }
        .sidebar .nav-link { color: #bdc3c7; padding: 15px 25px; border-radius: 0; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: #34495e; color: #fff; border-left: 4px solid #3498db; }
        .main-content { margin-left: var(--sidebar-width); padding: 20px; transition: all 0.3s; }
        .stat-card { border: none; border-radius: 15px; transition: transform 0.3s; }
        .stat-card:hover { transform: translateY(-5px); }
        .navbar-admin { background: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
</head>