<form method="POST" action="../controllers/login.php">
    <?php if (isset($successMessage)): ?>
        <p style="color: green; font-weight: bold;">✓ <?= htmlspecialchars($successMessage) ?></p>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <p style="color: red; font-weight: bold;">✗ <?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <table>
        <tr>
            <td>Nama</td>
            <td> : </td>
            <td><input type="text" name="username" <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - To-Do List</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .container { background: white; padding: 2.5rem; border-radius: 15px; box-shadow: 0 15px 40px rgba(0,0,0,0.2); width: 100%; max-width: 400px; }
        h2 { color: #333; margin-bottom: 1.5rem; text-align: center; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.5rem; color: #555; font-weight: 500; }
        input { width: 100%; padding: 0.8rem; border: 2px solid #e0e0e0; border-radius: 8px; font-size: 1rem; transition: border 0.3s; }
        input:focus { outline: none; border-color: #667eea; }
        .btn { width: 100%; padding: 0.9rem; background: #667eea; color: white; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; margin-top: 1rem; transition: background 0.3s; }
        .btn:hover { background: #5568d3; }
        .alert { padding: 0.8rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .alert-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .text-center { text-align: center; margin-top: 1rem; }
        a { color: #667eea; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🔐 Login</h2>
        
        <?php 
        // Tampilkan flash message jika ada
        $flash = getFlash();
        if ($flash): 
        ?>
            <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                <?= e($flash['message']) ?>
            </div>
        <?php endif; ?>
        
        <form action="?page=process_login" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn">Login</button>
        </form>
        
        <div class="text-center">
            <p>Belum punya akun? <a href="?page=register">Daftar di sini</a></p>
            <p><a href="?page=home">← Kembali ke Home</a></p>
        </div>
    </div>
</body>
</html>="namaAnda"></td>
        </tr>

        <tr>
            <td>Email</td>
            <td> : </td>
            <td><input type="email" name="email"></td>
        </tr>

        <tr>
            <td>Password</td>
            <td> : </td>
            <td><input type="password" name="password"></td>
        </tr>
    </table>
    <button type="submit">Login</button>
</form>