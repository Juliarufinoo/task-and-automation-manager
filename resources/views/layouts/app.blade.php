<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Task Manager</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="layout">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <span class="logo-icon">✓</span>
            <span class="logo-text">TaskManager</span>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Todas as Tarefas
            </a>
            <a href="{{ route('tasks.create') }}" class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> Nova Tarefa
            </a>
        </nav>

        <div class="sidebar-footer">
            <small>Laravel Task Manager</small>
        </div>
    </aside>

    <!-- Main content -->
    <main class="main">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

</div>

</body>
</html>
