<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List App</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 3rem; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); text-align: center; max-width: 500px; }
        h1 { color: #333; margin-bottom: 1rem; font-size: 2.5rem; }
        p { color: #666; margin-bottom: 2rem; font-size: 1.1rem; }
        .buttons { display: flex; gap: 1rem; justify-content: center; }
        .btn { padding: 0.8rem 2rem; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; text-decoration: none; display: inline-block; transition: transform 0.2s; }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary { background: #667eea; color: white; }
        .btn-secondary { background: #764ba2; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 To-Do List App</h1>
        <p>Kelola tugas Anda dengan mudah dan efisien</p>
        <div class="buttons">
            <a href="?page=login" class="btn btn-primary">Login</a>
            <a href="?page=register" class="btn btn-secondary">Register</a>
        </div>
    </div>
</body>
</html>
