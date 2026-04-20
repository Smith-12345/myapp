<!DOCTYPE html>
<html>
<head>
    <title>Plugin Dashboard</title>
    <style>
        body {
            font-family: Arial;
            background: #f5f5f5;
            padding: 40px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
        }

        .plugin {
            padding: 15px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
        }

        .active {
            color: green;
            font-weight: bold;
        }

        a {
            text-decoration: none;
            color: blue;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Plugin Dashboard</h1>

    @if(empty($modules))
        <p>No plugins loaded</p>
    @else

        @foreach($modules as $module)
            <div class="plugin">
                <div>
                    {{ $module }}
                    <span class="active">(Active)</span>
                </div>

                <div>
                    <a href="/{{ strtolower($module) }}">Open</a>
                </div>
            </div>
        @endforeach

    @endif

</div>

</body>
</html>