<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solo Leveling GYM</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <header>
        <div class="brand">
            <h1>SOLO LEVELING GYM</h1>
        </div>
        <nav>
            <a href="#servicios">Servicios</a>
            <a href="#planes">Planes</a>
            <a href="#contacto">Contacto</a>
            <a href="login.php">Iniciar Sesión</a>
            <a href="registro.php">Registrarse</a>
        </nav>
    </header>
    <section class="hero">
        <img src="imagen/gym.jpg" alt="gym-imagen" class="img">
        <div class="overlay">
            <h2>Transforma tu cuerpo y supera tus límites</h2>
            <p>Entrena como un verdadero cazador</p>
        </div>
    </section>
    
    <section id="servicios" class="section-panel">
        <h2>Servicios</h2>
        <div class="cards">
            <div class="card">
                <h3>Entrenamiento Personal</h3>
                <p>Rutinas personalizadas para cada nivel y objetivo.</p>
            </div>
            <div class="card">
                <h3>Clases Grupales</h3>
                <p>Cardio, fuerza y boxeo en un ambiente motivador.</p>
            </div>
            <div class="card">
                <h3>Nutrición</h3>
                <p>Planes alimenticios diseñados para tu progreso.</p>
            </div>
        </div>
    </section>
    <section id="planes" class="planes">
        <h2>Planes</h2>
        <div class="card">
            <h3>Plan Básico</h3>
            <p>$50.000</p>
        </div>
        <div class="card">
            <h3>Plan Premium</h3>
            <p>$90.000</p>
        </div>
        <div class="card">
            <h3>Plan Elite</h3>
            <p>$150.000</p>
        </div>
    </section>
    <section id="contacto" class="section-panel">
        <h2>Contacto</h2>
        <form id="formulario">
            <input type="text" placeholder="Nombre" required>
            <input type="email" placeholder="Correo" required>
            <textarea placeholder="Mensaje"></textarea>
            <button type="submit">Enviar</button>
        </form>
    </section>
    <footer>
        <p>© 2026 Solo Leveling GYM</p>
    </footer>
</body>

</html>