<!DOCTYPE html>
<html>
<head>
    <title>Task Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f6f1ff;
            font-family:'Segoe UI',sans-serif;
        }

        .container-fluid{
            max-width:1500px;
        }

        .header-card{
            background:linear-gradient(
                135deg,
                #a78bfa,
                #c4b5fd
            );
            border:none;
            border-radius:20px;
            color:white;
        }

        .custom-card{
            border:none;
            border-radius:20px;
            box-shadow:0 8px 25px rgba(95,75,139,.10);
        }

        .section-title{
            color:#5f4b8b;
            font-weight:700;
        }

        .btn-lavender{
            background:#8b6fd6;
            color:white;
            border:none;
        }

        .btn-lavender:hover{
            background:#7458c5;
            color:white;
        }

        .btn-filter{
            background:#7e57c2;
            color:white;
            border:none;
        }

        .btn-filter:hover{
            background:#6842aa;
            color:white;
        }

        .btn-reset{
            background:#b39ddb;
            color:white;
            border:none;
        }

        .btn-reset:hover{
            background:#9575cd;
            color:white;
        }

        .form-control{
            border-radius:12px;
        }

        .table{
            margin-bottom:0;
        }

        .table thead{
            background:#ede7f6;
        }

        .table th{
            color:#5f4b8b;
        }

        .table tbody tr:hover{
            background:#faf7ff;
        }

        .badge-pending{
            background:#ffd54f;
            color:black;
        }

        .badge-completed{
            background:#4caf50;
            color:white;
        }

        .badge-overdue{
            background:#ef5350;
            color:white;
        }

        .strike{
            text-decoration:line-through;
            opacity:.7;
        }

        .table-wrapper{
            max-height:520px;
            overflow-y:auto;
        }

    </style>
</head>

<body>

<div class="container-fluid py-4">

    <div class="card header-card mb-4">
        <div class="card-body text-center py-4">

            <h1 class="display-5 fw-bold mb-2">
            Task Management System
            </h1>

            <p class="mb-0">
                Organize, track, and complete your tasks efficiently
            </p>

        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>
        </div>
    @endif

    <div class="row">

        <!-- LEFT SIDE -->

        <div class="col-lg-4">

            <div class="card custom-card">

                <div class="card-body">

                    <h3 class="section-title mb-4">
                        Add New Task
                    </h3>

                    <form action="{{ route('tasks.store') }}"
                          method="POST">

                        @csrf

                        <div class="mb-3">
                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                placeholder="Task Title"
                                required>
                        </div>

                        <div class="mb-3">
                            <textarea
                                name="description"
                                class="form-control"
                                rows="4"
                                placeholder="Task Description"></textarea>
                        </div>

                        <div class="mb-3">
                            <select
                                name="category_id"
                                class="form-control"
                                required>

                                <option value="">
                                    Select Category
                                </option>

                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}">
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="mb-4">
                            <input
                                type="date"
                                name="due_date"
                                class="form-control"
                                required>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-lavender w-100">

                            Add Task

                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->

        <div class="col-lg-8">

            <!-- FILTERS -->

            <div class="card custom-card mb-3">

                <div class="card-body">

                    <h4 class="section-title mb-3">
                        Filters
                    </h4>

                    <form method="GET">

                        <div class="row g-2">

                            <div class="col-md-4">

                                <select
                                    name="status"
                                    class="form-control">

                                    <option value="">
                                        All Status
                                    </option>

                                    <option value="Pending"
                                        {{ request('status') == 'Pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="Completed"
                                        {{ request('status') == 'Completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                </select>

                            </div>

                            <div class="col-md-4">

                                <select
                                    name="category_id"
                                    class="form-control">

                                    <option value="">
                                        All Categories
                                    </option>

                                    @foreach($categories as $category)

                                        <option
                                            value="{{ $category->id }}"
                                            {{ request('category_id') == $category->id ? 'selected' : '' }}>

                                            {{ $category->name }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                            <div class="col-md-4">

                                <button
                                    type="submit"
                                    class="btn btn-filter">

                                    Filter

                                </button>

                                <a
                                    href="{{ route('tasks.index') }}"
                                    class="btn btn-reset">

                                    Reset

                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <!-- TASK TABLE -->

            <div class="card custom-card">

                <div class="card-body">

                    <h4 class="section-title mb-3">
                        Task List
                    </h4>

                    <div class="table-wrapper">

                        <table class="table table-hover align-middle">

                            <thead>

                            <tr>

                                <th>Title</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th>Actions</th>

                            </tr>

                            </thead>

                            <tbody>

                            @forelse($tasks as $task)

                                <tr>

                                    <td>

                                        @if($task->status == 'Completed')

                                            <span class="strike">
                                                {{ $task->title }}
                                            </span>

                                        @else

                                            {{ $task->title }}

                                        @endif

                                    </td>

                                    <td>
                                        {{ $task->description }}
                                    </td>

                                    <td>
                                        {{ $task->category->name }}
                                    </td>

                                    <td>

                                        @if($task->status == 'Completed')

                                            <span class="badge badge-completed">
                                                Completed
                                            </span>

                                        @else

                                            <span class="badge badge-pending">
                                                Pending
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        {{ $task->due_date }}

                                        @if(
                                            $task->status == 'Pending'
                                            &&
                                            \Carbon\Carbon::parse($task->due_date)->isPast()
                                        )

                                            <span class="badge badge-overdue">
                                                Overdue
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        <form
                                            action="{{ route('tasks.toggle', $task) }}"
                                            method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="btn btn-warning btn-sm">

                                                Toggle

                                            </button>

                                        </form>

                                        <form
                                            action="{{ route('tasks.destroy', $task) }}"
                                            method="POST"
                                            class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Delete this task?')">

                                                Delete

                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="6" class="text-center">

                                        No Tasks Found

                                    </td>

                                </tr>

                            @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>