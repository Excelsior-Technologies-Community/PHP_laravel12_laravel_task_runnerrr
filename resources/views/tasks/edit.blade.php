<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial;
        }

        body{
            background:#f4f4f4;
        }

        .container{
            width:500px;
            background:#fff;
            margin:50px auto;
            padding:30px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }

        h1{
            margin-bottom:20px;
            text-align:center;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
        }

        input,
        textarea,
        select{
            width:100%;
            padding:12px;
            margin-bottom:20px;
            border:1px solid #ccc;
            border-radius:5px;
            outline:none;
        }

        textarea{
            height:120px;
            resize:none;
        }

        .btn{
            width:100%;
            padding:12px;
            background:#000;
            color:#fff;
            border:none;
            border-radius:5px;
            cursor:pointer;
            font-size:16px;
        }

        .btn:hover{
            background:#333;
        }

        .back{
            display:inline-block;
            margin-bottom:20px;
            text-decoration:none;
            color:#000;
        }

        .error{
            color:red;
            margin-bottom:15px;
        }

    </style>
</head>
<body>

<div class="container">

    <a href="{{ route('tasks.index') }}" class="back">
        ← Back
    </a>

    <h1>Edit Task</h1>

    @if ($errors->any())

        <div class="error">

            @foreach ($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif

    <form method="POST" action="{{ route('tasks.update', $task->id) }}">

        @csrf
        @method('PUT')

        <label>Title</label>

        <input
            type="text"
            name="title"
            value="{{ $task->title }}"
        >

        <label>Description</label>

        <textarea name="description">{{ $task->description }}</textarea>

        <label>Priority</label>

        <select name="priority">

            <option value="low"
                {{ $task->priority == 'low' ? 'selected' : '' }}>
                Low
            </option>

            <option value="medium"
                {{ $task->priority == 'medium' ? 'selected' : '' }}>
                Medium
            </option>

            <option value="high"
                {{ $task->priority == 'high' ? 'selected' : '' }}>
                High
            </option>

        </select>

        <label>Run At</label>

        <input
            type="datetime-local"
            name="run_at"
            value="{{ $task->run_at }}"
        >

        <button type="submit" class="btn">
            Update Task
        </button>

    </form>

</div>

</body>
</html>