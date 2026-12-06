<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Todo</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f5f9;
            margin: 0;
            padding: 30px 15px;
        }

        .edit-container {
            max-width: 600px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 18px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
        }

        h1 {
            text-align: center;
            color: #263445;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #888;
            margin-bottom: 35px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: #263445;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 9px;
            font-size: 15px;
            margin-bottom: 25px;
            font-family: Arial, sans-serif;
        }

        textarea {
            height: 130px;
            resize: vertical;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 5px rgba(52,152,219,0.2);
        }

        .buttons {
            display: flex;
            gap: 12px;
        }

        .update-btn {
            flex: 1;
            background: #263445;
            color: white;
            padding: 14px;
            border: none;
            border-radius: 9px;
            cursor: pointer;
            font-size: 15px;
        }

        .cancel-btn {
            flex: 1;
            background: #e9ecef;
            color: #263445;
            padding: 14px;
            border-radius: 9px;
            text-align: center;
            text-decoration: none;
            font-size: 15px;
        }

        .update-btn:hover {
            background: #3498db;
        }

        .cancel-btn:hover {
            background: #d6dce2;
        }

        @media (max-width: 600px) {

            .edit-container {
                margin: 25px auto;
                padding: 25px 18px;
            }

            h1 {
                font-size: 25px;
            }

            .buttons {
                flex-direction: column;
            }

        }

        .error-box {
            background: #ffe6e6;
            color: #c0392b;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }

        .error-box ul {
            margin-bottom: 0;
        }

    </style>

</head>

<body>

    <div class="edit-container">

        <h1>✏️ Edit Your Task</h1>

        <p class="subtitle">Update your task details below</p>

        @if ($errors->any())
            <div class="error-box">
                <strong>Please fix the following errors:</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('todos.update', $todo->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <label>Task Title</label>

            <input type="text"
                   name="title"
                   value="{{ $todo->title }}"
                   required
                   maxlength="255">

            <label>Description</label>

            <textarea name="description">{{ $todo->description }}</textarea>

            <div class="buttons">

                <button type="submit" class="update-btn">
                    Update Task
                </button>

                <a href="{{ route('todos.index') }}" class="cancel-btn">
                    Cancel
                </a>

            </div>

        </form>

    </div>

</body>

</html>