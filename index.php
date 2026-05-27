<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Truper – Herramientas Profesionales</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #222; }

        nav {
            background: #1a1a1a;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .logo { font-size: 1.8rem; font-weight: 900; color: #f5a800; letter-spacing: 2px; }
        .logo span { color: #fff; }
        nav ul { list-style: none; display: flex; gap: 32px; }
        nav ul li a { color: #ccc; text-decoration: none; font-size: 0.95rem; font-weight: 500; transition: color 0.2s; }
        nav ul li a:hover { color: #f5a800; }
        .btn-login { background: #f5a800; color: #1a1a1a !important; padding: 8px 20px; border-radius: 4px; font-weight: 700 !important; }

        #inicio {
            background: linear-gradient(135deg, #1a1a1a, #2d2d2d);
            color: #fff;
            min-height: 90vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 60px 20px;
        }
        #inicio h1 { font-size: 3.5rem; font-weight: 900; margin-bottom: 16px; }
        #inicio h1 em { font-style: normal; color: #f5a800; }
        #inicio p.sub { font-size: 1.2rem; color: #aaa; max-width: 560px; margin-bottom: 36px; }
        .btn-hero {
            display: inline-block; background: #f5a800; color: #1a1a1a;
            padding: 14px 40px; border-radius: 4px; font-size: 1.05rem;
            font-weight: 700; text-decoration: none;
        }
        .hero-tags { display: flex; gap: 16px; margin-top: 48px; flex-wrap: wrap; justify-content: center; }
        .hero-tags span {
            background: rgba(255,255,255,0.08); border: 1px solid rgba(245,168,0,0.3);
            color: #f5a800; padding: 6px 16px; border-radius: 20px; font-size: 0.85rem;
        }

        section { padding: 80px 40px; }
        section h2 { text-align: center; font-size: 2rem; font-weight: 800; margin-bottom: 10px; }
        .sub-sec { text-align: center; color: #666; margin-bottom: 50px; }

        #productos { background: #f5f5f5; }
        .grid-prod {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 24px; max-width: 1100px; margin: 0 auto;
        }
        .card-prod {
            background: #fff; border-radius: 8px; padding: 28px 20px;
            text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.07);
            border-top: 4px solid #f5a800;
        }
        .card-prod .ic { font-size: 2.5rem; margin-bottom: 12px; }
        .card-prod h3 { font-size: 1rem; font-weight: 700; margin-bottom: 8px; }
        .card-prod p { font-size: 0.88rem; color: #666; line-height: 1.5; }

        #mision-vision { background: #fff; }
        .mv-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; max-width: 900px; margin: 0 auto; }
        .mv-card { background: #1a1a1a; color: #fff; border-radius: 8px; padding: 40px 32px; }
        .mv-card h3 { font-size: 1.3rem; font-weight: 800; color: #f5a800; margin-bottom: 16px; }
        .mv-card p { font-size: 0.95rem; color: #ccc; line-height: 1.7; }
        .vals { display: grid; grid-template-columns: repeat(3,1fr); gap: 20px; max-width: 900px; margin: 40px auto 0; }
        .val { text-align: center; padding: 20px; border: 2px solid #f0f0f0; border-radius: 8px; }
        .val .ic { font-size: 2rem; margin-bottom: 8px; }
        .val h4 { font-weight: 700; margin-bottom: 4px; }
        .val p { font-size: 0.82rem; color: #888; }

        footer { background: #1a1a1a; color: #aaa; padding: 48px 40px 24px; }
        .foot-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 40px; max-width: 1100px; margin: 0 auto 40px; }
        footer h4 { color: #fff; font-size: 0.95rem; margin-bottom: 14px; }
        footer ul { list-style: none; }
        footer ul li { margin-bottom: 8px; }
        footer ul li a { color: #888; text-decoration: none; font-size: 0.88rem; }
        footer ul li a:hover { color: #f5a800; }
        .foot-bottom { text-align: center; border-top: 1px solid #333; padding-top: 20px; font-size: 0.82rem; color: #555; max-width: 1100px; margin: 0 auto; }
    </style>
</head>
<body>

<nav>
    <div class="logo">Tru<span>per</span></div>
    <ul>
        <li><a href="#inicio">Inicio</a></li>
        <li><a href="#productos">Productos</a></li>
        <li><a href="#mision-vision">Nosotros</a></li>
        <li><a href="login.php" class="btn-login">Login</a></li>
    </ul>
</nav>

<section id="inicio">
    <h1>TRUPER Herramientas de <em>calidad</em><br>para profesionales</h1>
    <p class="sub">Más de 5,000 productos para construcción, plomería, electricidad y acabados.</p>
    <a href="#productos" class="btn-hero">Ver catálogo</a>
    <div class="hero-tags">
        <span>⚙️ Herramienta manual</span>
        <span>🔌 Herramienta eléctrica</span>
        <span>🪣 Plomería</span>
        <span>🦺 Seguridad</span>
        <span>🖌️ Pintura</span>
    </div>
</section>

<section id="productos">
    <h2>Nuestros Productos</h2>
    <p class="sub-sec">Catálogo seleccionado de las mejores marcas del mercado</p>
    <div class="grid-prod">
        <div class="card-prod"><div class="ic">🔨</div><h3>Herramienta Manual</h3><p>Martillos, desarmadores, llaves, pinzas y más.</p></div>
        <div class="card-prod"><div class="ic">🔌</div><h3>Herramienta Eléctrica</h3><p>Taladros, esmeriladores y sierras profesionales.</p></div>
        <div class="card-prod"><div class="ic">📏</div><h3>Medición y Trazo</h3><p>Cintas, niveles, escuadras y plomadas de precisión.</p></div>
        <div class="card-prod"><div class="ic">🪣</div><h3>Plomería</h3><p>Llaves de tubo, válvulas y selladores hidráulicos.</p></div>
        <div class="card-prod"><div class="ic">🖌️</div><h3>Pintura y Acabados</h3><p>Brochas, rodillos y lijas para acabados perfectos.</p></div>
        <div class="card-prod"><div class="ic">🦺</div><h3>Seguridad Industrial</h3><p>Cascos, lentes y guantes para tu protección.</p></div>
    </div>
</section>

<section id="mision-vision">
    <h2>Misión y Visión</h2>
    <p class="sub-sec">Los valores que nos definen como empresa</p>
    <div class="mv-grid">
        <div class="mv-card">
            <h3>🎯 Misión</h3>
            <p>Proveer herramientas y materiales de alta calidad a precios accesibles, apoyando el trabajo de profesionales, artesanos y familias mexicanas con productos innovadores y un servicio excepcional.</p>
        </div>
        <div class="mv-card">
            <h3>🚀 Visión</h3>
            <p>Ser la empresa ferretera líder de Latinoamérica para 2030, reconocida por la innovación en herramientas y el compromiso con el desarrollo de la industria de la construcción.</p>
        </div>
    </div>
    <div class="vals">
        <div class="val"><div class="ic">💎</div><h4>Calidad</h4><p>Estándares internacionales de manufactura</p></div>
        <div class="val"><div class="ic">🤝</div><h4>Compromiso</h4><p>Respaldo y garantía en cada herramienta</p></div>
        <div class="val"><div class="ic">🌱</div><h4>Sustentabilidad</h4><p>Procesos responsables con el ambiente</p></div>
    </div>
</section>

<footer>
    <div class="foot-grid">
        <div>
            <div class="logo" style="display:block;margin-bottom:12px;">Tru<span style="color:#fff">per</span></div>
            <p style="font-size:0.88rem;line-height:1.6;">Más de 50 años fabricando herramientas que construyen México.</p>
        </div>
        <div>
            <h4>Categorías</h4>
            <ul>
                <li><a href="#">Herramienta manual</a></li>
                <li><a href="#">Herramienta eléctrica</a></li>
                <li><a href="#">Plomería</a></li>
                <li><a href="#">Seguridad</a></li>
            </ul>
        </div>
        <div>
            <h4>Empresa</h4>
            <ul>
                <li><a href="#mision-vision">Misión y Visión</a></li>
                <li><a href="#">Distribuidores</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </div>
    </div>
    <div class="foot-bottom">
        © <?= date('Y') ?> Truper S.A. de C.V. &nbsp;|&nbsp; Taller de Sistemas Operativos – Equipo 12 – ITO Oaxaca
    </div>
</footer>

</body>
</html>
