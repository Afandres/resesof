    <!DOCTYPE html>
    <?php
    session_start();
    require_once 'src/model/config.php';

    try {
        // Traer habitaciones activas con una imagen principal y amenidades concatenadas
        $stmt = $pdo->query("
            SELECT h.*, 
                (SELECT url_imagen FROM imagenes_habitaciones WHERE habitacion_id = h.id LIMIT 1) AS url_imagen,
                GROUP_CONCAT(a.nombre) AS amenidades
            FROM habitaciones h
            LEFT JOIN habitaciones_amenities ha ON h.id = ha.habitacion_id
            LEFT JOIN amenities a ON ha.amenity_id = a.id
            WHERE h.is_active = 1
            GROUP BY h.id
            ORDER BY h.id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        // Cargar imágenes para cada habitación (mejor evitar consulta dentro del modal)
        foreach ($stmt as &$habitacion) {
            $stmtImgs = $pdo->prepare("SELECT url_imagen FROM imagenes_habitaciones WHERE habitacion_id = ?");
            $stmtImgs->execute([$habitacion['id']]);
            $imgs = $stmtImgs->fetchAll(PDO::FETCH_COLUMN); // Solo los URLs

            $habitacion['imagenes'] = $imgs;

            // Convertir amenidades a array (puede ser NULL)
            $habitacion['amenidades'] = $habitacion['amenidades'] ? explode(',', $habitacion['amenidades']) : [];
        }
        unset($habitacion);

        $habitaciones = $stmt;
    } catch (Exception $e) {
        echo "Error al cargar habitaciones: " . $e->getMessage();
        $habitaciones = [];
    }
    ?>
    <html lang="es">

    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Reservas en Línea - Hotel Resesof</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="./public/assets/css/stylere.css" />
    </head>

    <body>
        <div id="landing-page">
            <header>
                <div class="logo">Hotel Resesof</div>
                <nav>
                    <ul>
                        <li><a href="#home">Inicio</a></li>
                        <li><a href="#rooms">Habitaciones</a></li>
                        <li><a href="#services">Servicios</a></li>
                        <li><a href="#contact">Contacto</a></li>
                    </ul>
                </nav>
                <div class="auth-buttons">
                    <?php if (isset($_SESSION['usuario'])): ?>
                        <span class="me-2">Hola, <?= htmlspecialchars($_SESSION['nombre']) ?></span>
                        <?php
                        $rol = $_SESSION['rol'] ?? '';
                        if ($rol === 'admin'): ?>
                            <a class="btn btn-primary" href="./src/views/containers/paneladmin.php">Panel Admin</a>
                        <?php elseif ($rol === 'cliente'): ?>
                            <a class="btn btn-primary" href="./src/views/containers/panelcliente.php">Panel Cliente</a>
                        <?php else: ?>
                            <a class="btn btn-secondary" href="./src/views/containers/panelcliente.php">Panel</a>
                        <?php endif; ?>
                        <a class="btn btn-danger ms-2" href="src/views/auth/logout.php">Cerrar Sesión</a>
                    <?php else: ?>
                        <a class="btn btn-success" href="./src/views/auth/login.php">Ingreso</a>
                    <?php endif; ?>
                </div>
            </header>

            <main>
                <section class="hero" id="home" class="text-center py-5 bg-light">
                    <h1>Bienvenido al Hotel Resesof</h1>
                    <p>Descubre el confort y la elegancia en cada una de nuestras habitaciones</p>
                </section>

                <section class="room-categories container my-5" id="rooms">
                    <h2 class="section-title mb-4">Nuestras Habitaciones</h2>
                    <div class="row g-4">
                        <?php if (!empty($habitaciones)): ?>
                            <?php foreach ($habitaciones as $habitacion): ?>
                                <div class="col-md-4">
                                    <div class="card h-100 shadow-sm">
                                        <div style="height: 200px; background-size: cover; background-position: center; background-image: url('public/<?= htmlspecialchars($habitacion['url_imagen'] ?: 'https://via.placeholder.com/400x250') ?>');"></div>
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title"><?= htmlspecialchars($habitacion['tipo']) ?></h5>
                                            <p class="card-text flex-grow-1"><?= htmlspecialchars($habitacion['descripcion']) ?></p>

                                            <?php if (!empty($habitacion['amenidades'])): ?>
                                                <p><strong>Amenidades:</strong> <?= htmlspecialchars(implode(', ', $habitacion['amenidades'])) ?></p>
                                            <?php endif; ?>

                                            <p class="fw-bold">$<?= number_format($habitacion['precio_por_noche'], 0, ',', '.') ?>/noche</p>

                                            <button class="btn btn-info mt-auto mb-2" data-bs-toggle="modal" data-bs-target="#modalDetalles<?= $habitacion['id'] ?>">Ver Detalles</button>

                                            <?php
                                            $estado = strtolower($habitacion['estado']); // Aseguramos comparación en minúsculas
                                            if ($estado === 'Ocupada' || $estado === 'mantenimiento'):
                                            ?>
                                                <button class="btn btn-secondary w-100" disabled>No se puede reservar</button>
                                            <?php else: ?>
                                                <form method="POST" action="src/views/containers/reservar.php" class="mt-auto">
                                                    <input type="hidden" name="habitacion_id" value="<?= $habitacion['id'] ?>">
                                                    <button type="submit" class="btn btn-primary w-100">Reservar</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                            <?php foreach ($habitaciones as $habitacion): ?>
                                <!-- Modal -->
                                <div class="modal fade" id="modalDetalles<?= $habitacion['id'] ?>" tabindex="-1" aria-labelledby="modalLabel<?= $habitacion['id'] ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalLabel<?= $habitacion['id'] ?>">
                                                    Detalles de la Habitación <?= htmlspecialchars($habitacion['numero_habitacion']) ?>
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Tipo:</strong> <?= htmlspecialchars($habitacion['tipo']) ?></p>
                                                <p><strong>Capacidad:</strong> <?= htmlspecialchars($habitacion['capacidad']) ?> personas</p>
                                                <p><strong>Precio por noche:</strong> $<?= number_format($habitacion['precio_por_noche'], 0, ',', '.') ?></p>
                                                <p><strong>Descripción:</strong> <?= htmlspecialchars($habitacion['descripcion']) ?></p>

                                                <?php if (!empty($habitacion['amenidades'])): ?>
                                                    <p><strong>Amenidades:</strong></p>
                                                    <ul class="list-unstyled ms-3">
                                                        <?php foreach ($habitacion['amenidades'] as $amenidad): ?>
                                                            <li>• <?= htmlspecialchars($amenidad) ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php endif; ?>

                                                <p><strong>Galería de Imágenes:</strong></p>
                                                <div class="row">
                                                    <?php if (!empty($habitacion['imagenes'])): ?>
                                                        <?php foreach ($habitacion['imagenes'] as $img): ?>
                                                            <div class="col-md-4 col-sm-6 mb-3">
                                                                <img src="public/<?= htmlspecialchars($img) ?>" class="img-fluid rounded shadow-sm" alt="Imagen habitación" />
                                                            </div>
                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <p class="text-muted">No hay imágenes disponibles.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>

                        <?php else: ?>
                            <p>No hay habitaciones disponibles actualmente.</p>
                        <?php endif; ?>
                    </div>
                </section>

            </main>

            <footer class="bg-dark text-white py-4 mt-5">
                <div class="container d-flex justify-content-between flex-wrap">
                    <div>
                        <h5>Hotel Resesof</h5>
                        <p>Ofreciendo confort y calidad desde 2010. Su hogar lejos de casa.</p>
                    </div>
                    <div>
                        <h5>Contacto</h5>
                        <p>Dirección: Calle Principal #123, Ciudad</p>
                        <p>Teléfono: +123 456 7890</p>
                        <p>Email: info@hotelresesoft.com</p>
                    </div>
                    <div>
                        <h5>Enlaces Rápidos</h5>
                        <ul class="list-unstyled">
                            <li><a href="#" class="text-white">Políticas de Privacidad</a></li>
                            <li><a href="#" class="text-white">Términos y Condiciones</a></li>
                            <li><a href="#" class="text-white">Preguntas Frecuentes</a></li>
                        </ul>
                    </div>
                </div>
                <div class="text-center mt-3">
                    &copy; 2023 Hotel Resesof. Todos los derechos reservados.
                </div>
            </footer>
        </div>
    </body>

    </html>