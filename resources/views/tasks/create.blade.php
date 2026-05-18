<!DOCTYPE html>
<html>
<head>
    <title>Create Task</title>

    <style>
        body{
            font-family: Arial;
            margin:40px;
        }

        input, textarea, select{
            width:100%;
            padding:10px;
            margin-top:10px;
            margin-bottom:20px;
        }

        button{
            padding:10px 20px;
            background:#000;
            color:#fff;
            border:none;
        }
    </style>
</head>
<body>

    <h1>Create Task</h1>

    <form method="POST" action="{{ route('tasks.store') }}">
    @csrf

    <label>Title</label>
    <input type="text" name="title">

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>Priority</label>
    <select name="priority">
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
    </select>

    <label>Run At</label>
    <input type="datetime-local" name="run_at">

    <button type="submit">
        Save Task
    </button>
</form>

</body>
</html>