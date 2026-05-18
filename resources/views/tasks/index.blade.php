<!DOCTYPE html>
<html>
<head>
    <title>Task List</title>

    <style>
        body{
            font-family: Arial;
            margin:40px;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        table, th, td{
            border:1px solid #ccc;
        }

        th, td{
            padding:10px;
        }

        a, button{
            padding:8px 12px;
            text-decoration:none;
            border:none;
            cursor:pointer;
        }

        .edit{
            background:orange;
            color:#fff;
        }

        .delete{
            background:red;
            color:#fff;
        }

        .add{
            background:black;
            color:#fff;
        }

        input{
            padding:10px;
            width:300px;
        }
    </style>
</head>
<body>

<h1>Task List</h1>

@if(session('success'))
    <p style="color:green;">
        {{ session('success') }}
    </p>
@endif

<a href="{{ route('tasks.create') }}" class="add">
    Add Task
</a>

<br><br>

<form method="GET" action="{{ route('tasks.index') }}">
    <input
        type="text"
        name="search"
        placeholder="Live Search..."
        value="{{ request('search') }}"
        onkeyup="this.form.submit()"
    >
</form>

<br>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Priority</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>

    @foreach($tasks as $task)
    <tr>
        <td>{{ $task->id }}</td>
        <td>{{ $task->title }}</td>
        <td>{{ $task->priority }}</td>
        <td>{{ $task->status }}</td>

        <td>

            <a
                href="{{ route('tasks.edit', $task->id) }}"
                class="edit"
            >
                Edit
            </a>

            <form
                action="{{ route('tasks.destroy', $task->id) }}"
                method="POST"
                style="display:inline-block;"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="delete"
                    onclick="return confirm('Delete this task?')"
                >
                    Delete
                </button>
            </form>

        </td>
    </tr>
    @endforeach

</table>

</body>
</html>