<?php
session_start();
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: login.php');
    exit;
}
require_once 'db.php';

$mensaje = ''; $tipo_msg = '';

// CREATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'crear') {
    $stmt = $conn->prepare("INSERT INTO herramientas (nombre,marca,tipo,precio,cantidad,descripcion) VALUES (?,?,?,?,?,?)");
    $n=$_POST['nombre']; $m=$_POST['marca']; $t=$_POST['tipo'];
    $p=floatval($_POST['precio']); $c=intval($_POST['cantidad']); $d=$_POST['descripcion'];
    $stmt->bind_param('ssssis',$n,$m,$t,$p,$c,$d);
    if ($stmt->execute()) { $mensaje="✅ Herramienta <strong>".htmlspecialchars($n)."</strong> registrada."; $tipo_msg='exito'; }
    else { $mensaje="❌ Error: ".$conn->error; $tipo_msg='error'; }
    $stmt->close();
}

// UPDATE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['accion'] ?? '') === 'actualizar') {
    $stmt = $conn->prepare("UPDATE herramientas SET nombre=?,marca=?,tipo=?,precio=?,cantidad=?,descripcion=? WHERE id=?");
    $n=$_POST['nombre']; $m=$_POST['marca']; $t=$_POST['tipo'];
    $p=floatval($_POST['precio']); $c=intval($_POST['cantidad']); $d=$_POST['descripcion']; $id=intval($_POST['id']);
    $stmt->bind_param('sssdisi',$n,$m,$t,$p,$c,$d,$id);
    if ($stmt->execute()) { $mensaje="✅ Herramienta actualizada correctamente."; $tipo_msg='exito'; }
    else { $mensaje="❌ Error: ".$conn->error; $tipo_msg='error'; }
    $stmt->close();
}

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'GET' && ($_GET['accion'] ?? '') === 'eliminar') {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM herramientas WHERE id=?");
    $stmt->bind_param('i',$id);
    if ($stmt->execute()) { $mensaje="🗑️ Herramienta eliminada."; $tipo_msg='advertencia'; }
    else { $mensaje="❌ Error: ".$conn->error; $tipo_msg='error'; }
    $stmt->close();
}

// LEER para editar
$editando = null;
if (($_GET['accion'] ?? '') === 'editar' && isset($_GET['id'])) {
    $stmt = $conn->prepare("SELECT * FROM herramientas WHERE id=? LIMIT 1");
    $id = intval($_GET['id']);
    $stmt->bind_param('i',$id);
    $stmt->execute();
    $editando = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// LEER todos
$herramientas = $conn->query("SELECT * FROM herramientas ORDER BY id ASC")->fetch_all(MYSQLI_ASSOC);
$total = count($herramientas);
$totalVal = array_sum(array_map(fn($h) => $h['precio'] * $h['cantidad'], $herramientas));
$tipos_count = count(array_unique(array_column($herramientas, 'tipo')));
$tipos_lista = ['Manual','Eléctrico','Medición','Corte','Sujeción','Plomería','Seguridad','Pintura','Acabado','Adhesivo','Sellado','Almacenamiento','Acceso','Madera','Perforación','Ajuste','Limpieza'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Truper – Panel Administrativo</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; }
        header { background: #1a1a1a; color: #fff; padding: 0 32px; height: 60px; display: flex; align-items: center; justify-content: space-between; }
        .logo { font-size: 1.4rem; font-weight: 900; color: #f5a800; letter-spacing: 2px; }
        .logo span { color: #fff; }
        .user-info { font-size: 0.85rem; color: #aaa; display: flex; align-items: center; gap: 16px; }
        .user-info strong { color: #f5a800; }
        .btn-out { background: transparent; border: 1px solid #555; color: #ccc; padding: 5px 14px; border-radius: 4px; cursor: pointer; font-size: 0.8rem; text-decoration: none; }
        .btn-out:hover { border-color: #f5a800; color: #f5a800; }
        .cont { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .stats { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 24px; }
        .stat { background: #fff; border-radius: 8px; padding: 20px 24px; border-left: 5px solid #f5a800; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        .stat .val { font-size: 2rem; font-weight: 900; color: #1a1a1a; }
        .stat .etq { font-size: 0.82rem; color: #888; margin-top: 2px; }
        .msg { padding: 12px 18px; border-radius: 6px; margin-bottom: 20px; font-size: 0.92rem; font-weight: 500; }
        .exito      { background: #d4edda; border: 1px solid #a3d9aa; color: #155724; }
        .error      { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }
        .advertencia{ background: #fff3cd; border: 1px solid #ffc107; color: #856404; }
        .card { background: #fff; border-radius: 8px; padding: 28px; margin-bottom: 24px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        .card h2 { font-size: 1.1rem; font-weight: 700; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid #f0f0f0; display: flex; align-items: center; gap: 8px; }
        .card h2 em { font-style: normal; background: #f5a800; color: #1a1a1a; font-size: 0.75rem; font-weight: 800; padding: 2px 8px; border-radius: 4px; }
        .fg { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }
        .cf { display: flex; flex-direction: column; gap: 5px; }
        .cf.full { grid-column: 1/-1; }
        .cf label { font-size: 0.78rem; font-weight: 700; color: #555; text-transform: uppercase; letter-spacing: 0.4px; }
        .cf input, .cf select, .cf textarea { padding: 9px 12px; border: 2px solid #e5e5e5; border-radius: 6px; font-size: 0.9rem; outline: none; transition: border-color 0.2s; font-family: inherit; }
        .cf input:focus, .cf select:focus, .cf textarea:focus { border-color: #f5a800; }
        .cf textarea { resize: vertical; min-height: 70px; }
        .form-acc { display: flex; gap: 10px; margin-top: 16px; }
        .btn { padding: 10px 22px; border: none; border-radius: 6px; font-size: 0.9rem; font-weight: 700; cursor: pointer; text-decoration: none; display: inline-block; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.85; }
        .b-am { background: #f5a800; color: #1a1a1a; }
        .b-os { background: #1a1a1a; color: #f5a800; }
        .b-gr { background: #e5e5e5; color: #444; }
        .b-ro { background: #dc3545; color: #fff; font-size: 0.8rem; padding: 6px 12px; }
        .b-ed { background: #f5a800; color: #1a1a1a; font-size: 0.8rem; padding: 6px 12px; }
        .tw { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
        thead tr { background: #1a1a1a; color: #f5a800; }
        thead th { padding: 12px 14px; text-align: left; white-space: nowrap; }
        tbody tr { border-bottom: 1px solid #f0f0f0; transition: background 0.15s; }
        tbody tr:hover { background: #fffbf0; }
        tbody td { padding: 10px 14px; vertical-align: middle; }
        .pb { background: #1a1a1a; color: #f5a800; padding: 2px 8px; border-radius: 4px; font-weight: 700; font-size: 0.82rem; }
        .tb { background: #f0f0f0; color: #555; padding: 2px 8px; border-radius: 4px; font-size: 0.78rem; }
        .ac { display: flex; gap: 6px; }
        footer { text-align: center; padding: 20px; font-size: 0.8rem; color: #aaa; }
        @media(max-width:700px){ .stats,.fg{grid-template-columns:1fr;} }
    </style>
</head>
<body>

<header>
    <div class="logo">Tru<span>per</span> <span style="font-size:0.85rem;color:#666;font-weight:400">/ Admin</span></div>
    <div class="user-info">
        <span>🔑 <strong>dev_user</strong> — <?= htmlspecialchars($_SESSION['usuario']) ?></span>
        <a href="logout.php" class="btn-out">Cerrar sesión</a>
    </div>
</header>

<div class="cont">

    <div class="stats">
        <div class="stat"><div class="val"><?= $total ?></div><div class="etq">📦 Herramientas registradas</div></div>
        <div class="stat"><div class="val">$<?= number_format($totalVal,0,'.',',') ?></div><div class="etq">💰 Valor total del inventario</div></div>
        <div class="stat"><div class="val"><?= $tipos_count ?></div><div class="etq">🗂️ Categorías distintas</div></div>
    </div>

    <?php if ($mensaje): ?>
        <div class="msg <?= $tipo_msg ?>"><?= $mensaje ?></div>
    <?php endif; ?>

    <!-- FORMULARIO -->
    <div class="card">
        <?php if ($editando): ?>
            <h2>✏️ Editar herramienta <em>UPDATE</em></h2>
            <form method="POST" action="admin.php">
                <input type="hidden" name="accion" value="actualizar">
                <input type="hidden" name="id" value="<?= $editando['id'] ?>">
                <div class="fg">
                    <div class="cf"><label>Nombre</label><input type="text" name="nombre" value="<?= htmlspecialchars($editando['nombre']) ?>" required></div>
                    <div class="cf"><label>Marca</label><input type="text" name="marca" value="<?= htmlspecialchars($editando['marca']) ?>" required></div>
                    <div class="cf"><label>Tipo</label>
                        <select name="tipo" required>
                            <?php foreach ($tipos_lista as $t): ?>
                                <option value="<?= $t ?>" <?= $editando['tipo']===$t?'selected':'' ?>><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="cf"><label>Precio ($)</label><input type="number" name="precio" step="0.01" min="0" value="<?= $editando['precio'] ?>" required></div>
                    <div class="cf"><label>Cantidad</label><input type="number" name="cantidad" min="0" value="<?= $editando['cantidad'] ?>" required></div>
                    <div class="cf full"><label>Descripción</label><textarea name="descripcion"><?= htmlspecialchars($editando['descripcion']) ?></textarea></div>
                </div>
                <div class="form-acc">
                    <button type="submit" class="btn b-os">💾 Guardar cambios</button>
                    <a href="admin.php" class="btn b-gr">✕ Cancelar</a>
                </div>
            </form>
        <?php else: ?>
            <h2>➕ Nueva herramienta <em>CREATE</em></h2>
            <form method="POST" action="admin.php">
                <input type="hidden" name="accion" value="crear">
                <div class="fg">
                    <div class="cf"><label>Nombre</label><input type="text" name="nombre" placeholder="Ej: Martillo de uña" required></div>
                    <div class="cf"><label>Marca</label><input type="text" name="marca" placeholder="Ej: Truper" required></div>
                    <div class="cf"><label>Tipo</label>
                        <select name="tipo" required>
                            <option value="">— Selecciona —</option>
                            <?php foreach ($tipos_lista as $t): ?>
                                <option value="<?= $t ?>"><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="cf"><label>Precio ($)</label><input type="number" name="precio" step="0.01" min="0" placeholder="0.00" required></div>
                    <div class="cf"><label>Cantidad</label><input type="number" name="cantidad" min="0" placeholder="0" required></div>
                    <div class="cf full"><label>Descripción</label><textarea name="descripcion" placeholder="Descripción del producto..."></textarea></div>
                </div>
                <div class="form-acc">
                    <button type="submit" class="btn b-am">✅ Registrar herramienta</button>
                    <button type="reset" class="btn b-gr">🔄 Limpiar</button>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <!-- TABLA READ -->
    <div class="card">
        <h2>📋 Inventario de herramientas <em>READ</em></h2>
        <div class="tw">
            <table>
                <thead>
                    <tr>
                        <th>#</th><th>Nombre</th><th>Marca</th><th>Tipo</th>
                        <th>Precio</th><th>Stock</th><th>Descripción</th><th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($herramientas)): ?>
                    <tr><td colspan="8" style="text-align:center;padding:30px;color:#aaa;">Sin registros.</td></tr>
                <?php else: ?>
                    <?php foreach ($herramientas as $h): ?>
                    <tr>
                        <td style="color:#bbb;font-size:0.8rem;"><?= $h['id'] ?></td>
                        <td><strong><?= htmlspecialchars($h['nombre']) ?></strong></td>
                        <td><?= htmlspecialchars($h['marca']) ?></td>
                        <td><span class="tb"><?= htmlspecialchars($h['tipo']) ?></span></td>
                        <td><span class="pb">$<?= number_format($h['precio'],2) ?></span></td>
                        <td><?= $h['cantidad'] ?></td>
                        <td style="max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#666;"><?= htmlspecialchars($h['descripcion']) ?></td>
                        <td>
                            <div class="ac">
                                <a href="admin.php?accion=editar&id=<?= $h['id'] ?>" class="btn b-ed">✏️ Editar</a>
                                <a href="admin.php?accion=eliminar&id=<?= $h['id'] ?>" class="btn b-ro"
                                   onclick="return confirm('¿Eliminar <?= addslashes($h['nombre']) ?> de forma permanente?')">
                                   🗑️ Eliminar
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <p style="margin-top:14px;font-size:0.82rem;color:#aaa;">
            Total: <strong><?= $total ?></strong> registros &nbsp;|&nbsp;
            Usuario: <strong>dev_user</strong> &nbsp;|&nbsp; BD: <strong>truperDoce</strong>
        </p>
    </div>

</div>

<footer>Truper – Sistema de Administración &nbsp;|&nbsp; Taller de Sistemas Operativos – Equipo 12 – ITO Oaxaca</footer>
</body>
</html>
