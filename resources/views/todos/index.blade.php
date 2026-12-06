<!DOCTYPE html>
<html>
<head>
    <title>My Todo App</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 40px 15px;
        }

        .container {
            background: white;
            max-width: 700px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        h1 {
            text-align: center;
            color: #333;
        }

        input, textarea {
            width: 96%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button {
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin: 4px;
        }

        .add-btn {
            background: #2563eb;
            color: white;
        }

        .edit-btn {
            background: #f59e0b;
            color: white;
        }

        .delete-btn {
            background: #dc2626;
            color: white;
        }

        .complete-btn {
            background: #16a34a;
            color: white;
        }

        .todo {
            background: #f8fafc;
            padding: 15px;
            margin-top: 15px;
            border-radius: 8px;
            border-left: 5px solid #2563eb;
        }

        .completed {
            border-left-color: #16a34a;
            opacity: 0.7;
        }

        .completed h3 {
            text-decoration: line-through;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
        }

        .error {
            color: red;
            font-size: 14px;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .dashboard {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin: 35px 0;
        }

        .stat-card {
            background: white;
            padding: 28px;
            border-radius: 16px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.06);
            transition: 0.3s;
            border-bottom: 4px solid transparent;
        }

        .stat-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        }

        .stat-icon {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .stat-card h3 {
            font-size: 18px;
            color: #555;
            margin-bottom: 12px;
        }

        .stat-card h1 {
            font-size: 40px;
            color: #263445;
            margin: 10px 0;
        }

        .stat-card p {
            color: #888;
            font-size: 14px;
        }

        .stat-total {
            border-bottom-color: #3498db;
        }

        .stat-pending {
            border-bottom-color: #f39c12;
        }

        .stat-completed {
            border-bottom-color: #27ae60;
        }

        @media (max-width: 768px) {
            .dashboard {
                grid-template-columns: 1fr;
            }
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #263445;
            padding: 22px 35px;
            border-radius: 14px;
            margin-bottom: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 30px;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #f1c40f;
        }
        .container {
            max-width: 1000px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.06);
        }

        .container h1 {
            text-align: center;
            color: #263445;
            font-size: 32px;
            margin-bottom: 30px;
        }

        .container h2 {
            color: #263445;
            margin-bottom: 20px;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 15px;
            margin-bottom: 15px;
            box-sizing: border-box;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52,152,219,0.2);
        }

        button {
            padding: 12px 22px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
        }

        button:hover {
            opacity: 0.85;
            transform: translateY(-2px);
        }

        .search-form {
            display: flex;
            gap: 12px;
            margin: 25px 0;
        }

        .search-input {
            flex: 1;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-size: 15px;
        }

        .search-btn {
            background: #263445;
            color: white;
            padding: 12px 25px;
        }

        .filter-buttons {
            display: flex;
            gap: 12px;
            margin: 20px 0;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 11px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .all-btn {
            background: #263445;
            color: white;
        }

        .pending-btn {
            background: #fff3cd;
            color: #856404;
        }

        .completed-btn {
            background: #d4edda;
            color: #155724;
        }

        .filter-btn:hover {
            transform: translateY(-3px);
            opacity: 0.85;
        }

        .todo-card {
            background: white;
            padding: 25px;
            margin: 20px 0;
            border-radius: 14px;
            border: 1px solid #eee;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .todo-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.09);
        }

        .todo-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .todo-header h3 {
            color: #263445;
            font-size: 20px;
            margin: 0;
        }

        .todo-description {
            color: #777;
            margin: 18px 0;
            line-height: 1.6;
        }

        .status-badge {
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-done {
            background: #d4edda;
            color: #155724;
        }

        .task-completed {
            border-left: 5px solid #27ae60;
        }

        .todo-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .todo-actions form {
            margin: 0;
        }

        .todo-actions a,
        .todo-actions button {
            padding: 10px 18px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .edit-btn {
            background: #3498db;
            color: white;
        }

        .complete-btn {
            background: #27ae60;
            color: white;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
        }

        .empty-state {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 12px;
            color: #777;
        }

        /* Tablet Responsive */
        @media screen and (max-width: 992px) {

            .dashboard {
                grid-template-columns: repeat(2, 1fr);
            }

            .container {
                width: 90%;
                padding: 25px;
            }

        }

        /* Mobile Responsive */
        @media screen and (max-width: 600px) {

            body {
                padding: 15px 10px;
            }

            /* Navbar */
            .navbar {
                flex-direction: column;
                gap: 18px;
                padding: 20px;
                text-align: center;
            }

            .logo {
                font-size: 22px;
            }

            .nav-links {
                justify-content: center;
                gap: 20px;
                flex-wrap: wrap;
            }

            /* Dashboard Cards */
            .dashboard {
                grid-template-columns: 1fr;
                gap: 15px;
                margin: 20px 0;
            }

            .stat-card {
                padding: 22px;
            }

            /* Main Container */
            .container {
                width: 100%;
                box-sizing: border-box;
                padding: 20px 15px;
                margin: 20px auto;
            }

            .container h1 {
                font-size: 25px;
            }

            /* Search */
            .search-form {
                flex-direction: column;
                gap: 5px;
            }

            .search-input {
                width: 100%;
                box-sizing: border-box;
            }

            .search-btn {
                width: 100%;
            }

            /* Filter Buttons */
            .filter-buttons {
                gap: 8px;
            }

            .filter-btn {
                flex: 1;
                text-align: center;
                padding: 10px;
                font-size: 13px;
            }

            /* Todo Cards */
            .todo-card {
                padding: 18px;
            }

            .todo-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .todo-header h3 {
                font-size: 18px;
            }

            .todo-actions {
                gap: 8px;
            }

            .todo-actions a,
            .todo-actions button {
                padding: 10px 13px;
                font-size: 13px;
            }

        }
        
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="logo">
            My Todo App
        </div>

        <div class="nav-links">
            <a href="{{ route('todos.index') }}">Dashboard</a>
            <a href="{{ route('todos.index') }}">My Tasks</a>
        </div>
    </nav>

    <div class="dashboard">

        <div class="stat-card stat-total">
            <div class="stat-icon">📋</div>
            <h3>Total Tasks</h3>
            <h1>{{ $totalTodos }}</h1>
            <p>All your tasks</p>
        </div>

        <div class="stat-card stat-pending">
            <div class="stat-icon">⏳</div>
            <h3>Pending Tasks</h3>
            <h1>{{ $pendingTodos }}</h1>
            <p>Tasks waiting to be completed</p>
        </div>

        <div class="stat-card stat-completed">
            <div class="stat-icon">✅</div>
            <h3>Completed Tasks</h3>
            <h1>{{ $completedTodos }}</h1>
            <p>Successfully completed tasks</p>
        </div>

    </div>

    <div class="container">

        <h1>My Todo Application</h1>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <h2>Add New Task</h2>

        <!-- Search Form -->

        <form action="{{ route('todos.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search your tasks..."
                value="{{ request('search') }}"
                class="search-input"
            >

            <button type="submit" class="search-btn">Search</button>
        </form>
        <!-- Filter Buttons -->

        <div class="filter-buttons">

            <a href="{{ route('todos.index') }}" class="filter-btn all-btn">
                All Tasks
            </a>

            <a href="{{ route('todos.index', ['status' => 'pending']) }}" class="filter-btn pending-btn">
                Pending
            </a>

            <a href="{{ route('todos.index', ['status' => 'completed']) }}" class="filter-btn completed-btn">
                Completed
            </a>

        </div>

        <hr>

        <form action="{{ route('todos.store') }}" method="POST">

            @csrf

            <input type="text"
                name="title"
                placeholder="Enter task title"
                value="{{ old('title') }}">

            @error('title')
                <p class="error">{{ $message }}</p>
            @enderror

            <textarea name="description"
                    placeholder="Enter description">{{ old('description') }}</textarea>

            <button type="submit" class="add-btn">
                Add Todo
            </button>

        </form>

        <hr>

        <h2>My Tasks</h2>

        @forelse($todos as $todo)

            <div class="todo-card {{ $todo->completed ? 'task-completed' : '' }}">

                <div class="todo-header">

                    <h3>{{ $todo->title }}</h3>

                    <span class="status-badge {{ $todo->completed ? 'status-done' : 'status-pending' }}">
                        {{ $todo->completed ? 'Completed' : 'Pending' }}
                    </span>

                </div>

                <p class="todo-description">
                    {{ $todo->description ?: 'No description available.' }}
                </p>

                <div class="todo-actions">

                    <a href="{{ route('todos.edit', $todo->id) }}" class="edit-btn">
                        Edit
                    </a>

                    <form action="{{ route('todos.complete', $todo->id) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="complete-btn">
                            {{ $todo->completed ? 'Undo' : 'Complete' }}
                        </button>

                    </form>

                    <form action="{{ route('todos.destroy', $todo->id) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this task?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="delete-btn">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="empty-state">
                <h3>No Tasks Found!</h3>
                <p>Add your first task to get started.</p>
            </div>

        @endforelse

    </div>

</body>
</html>