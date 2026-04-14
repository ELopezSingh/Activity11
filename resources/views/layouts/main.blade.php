<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Menus Project</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; display: flex; flex-direction: column; min-height: 100vh; }
        nav { background-color: #2d3748; padding: 1.5rem; }
        nav a { color: white; text-decoration: none; margin-right: 20px; font-size: 1.1rem; padding-bottom: 5px; }
        
        nav a.active { font-weight: bold; color: #48bb78; border-bottom: 2px solid #48bb78; }
        
        main { flex: 1; padding: 40px; }
        footer { background-color: #edf2f7; text-align: center; padding: 20px; margin-top: auto; color: #4a5568; }
    </style>
</head>
<body>

    <nav>
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('photos') }}" class="{{ request()->routeIs('photos') ? 'active' : '' }}">Photos</a>
        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>Activity by: Emiliano López Singh | AL02968204</p>
    </footer>

</body>
</html>