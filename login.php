<?php
session_start();

if (isset($_SESSION['logueado']) && $_SESSION['logueado'] === true) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario    = trim($_POST['usuario'] ?? '');
    $contrasena = trim($_POST['contrasena'] ?? '');

    if ($usuario === 'C22161487@itoaxaca.edu.mx' && $contrasena === '131095') {
        $_SESSION['logueado'] = true;
        $_SESSION['usuario']  = $usuario;
        $_SESSION['rol']      = 'dev_user';
        header('Location: admin.php');
        exit;
    }
if ($usuario === 'angeles@gmail.com' && $contrasena === '131095') {
    $_SESSION['logueado'] = true;
    $_SESSION['usuario']  = $usuario;
    $_SESSION['rol']      = 'audit_user';
    header('Location: admin.php');
    exit;
}
else {
        $error = 'Usuario o contraseña incorrectos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Truper – Acceso Administrativo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #1a1a1a; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .wrapper { display: flex; width: 860px; max-width: 98vw; min-height: 480px; border-radius: 12px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.5); }
        .izq { width: 42%; background: linear-gradient(135deg, #f5a800, #e07b00); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 40px 30px; text-align: center; }
        .izq .logo { font-size: 2.4rem; font-weight: 900; color: #1a1a1a; letter-spacing: 3px; margin-bottom: 12px; }
        .izq .logo span { color: #fff; }
        .izq .ic { font-size: 5rem; margin-bottom: 20px; }
        .izq p { color: rgba(0,0,0,0.6); font-size: 0.9rem; line-height: 1.6; }
        .der { flex: 1; background: #fff; padding: 50px 40px; display: flex; flex-direction: column; justify-content: center; }
        .der h2 { font-size: 1.6rem; font-weight: 800; color: #1a1a1a; margin-bottom: 6px; }
        .der .sub { font-size: 0.88rem; color: #888; margin-bottom: 24px; }
        .badge { display: inline-block; background: #1a1a1a; color: #f5a800; font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 20px; margin-bottom: 24px; }
        .campo { margin-bottom: 20px; }
        .campo label { display: block; font-size: 0.82rem; font-weight: 600; color: #555; margin-bottom: 6px; text-transform: uppercase; }
        .campo input { width: 100%; padding: 12px 14px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 0.95rem; outline: none; transition: border-color 0.2s; }
        .campo input:focus { border-color: #f5a800; }
        .error { background: #fff3cd; border: 1px solid #f5a800; color: #856404; padding: 10px 14px; border-radius: 6px; font-size: 0.88rem; margin-bottom: 20px; }
        .btn-sub { width: 100%; padding: 13px; background: #1a1a1a; color: #f5a800; font-size: 1rem; font-weight: 700; border: none; border-radius: 6px; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; }
        .btn-sub:hover { background: #333; }
        .volver { text-align: center; margin-top: 20px; font-size: 0.85rem; }
        .volver a { color: #f5a800; text-decoration: none; font-weight: 600; }
        @media (max-width: 600px) { .izq { display: none; } .der { padding: 30px 24px; } }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="izq">
        <div class="ic">🔐</div>
        <div class="logo">Admin<span>Alondraa</span></div>
        <p>Portal de administración interna.<br>Acceso restringido al personal autorizado.</p>
    </div>
    <div class="der">
        <h2>Iniciar sesión</h2>
        <p class="sub">Panel de gestión de inventario</p>
        <span class="badge">🔑 dev_user — Acceso CRUD</span>

        <?php if ($error): ?>
            <div class="error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="campo">
                <label>Correo electrónico</label>
                <input type="email" name="usuario" placeholder="usuario@correo.com" value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>" required>
            </div>
            <div class="campo">
                <label>Contraseña</label>
                <input type="password" name="contrasena" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-sub">Entrar al sistema</button>
        </form>
        <div class="volver"><a href="index.php">← Volver al sitio principal</a></div>
    </div>
</div>
</body>
</html>
