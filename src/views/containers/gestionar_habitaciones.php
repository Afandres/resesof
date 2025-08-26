<?php
// --- VISTA gestionar_habitaciones.php ---
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../../model/config.php';

// Obtener habitaciones
$habitaciones = $pdo->query("
    SELECT h.*, 
        (SELECT url_imagen FROM imagenes_habitaciones WHERE habitacion_id = h.id LIMIT 1) AS imagen_principal,
        GROUP_CONCAT(a.nombre SEPARATOR ', ') AS amenidades
    FROM habitaciones h
    LEFT JOIN habitaciones_amenities ha ON h.id = ha.habitacion_id
    LEFT JOIN amenities a ON ha.amenity_id = a.id
    WHERE h.is_active = 1
    GROUP BY h.id
    ORDER BY h.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

// Obtener amenidades
$amenidades = $pdo->query("SELECT * FROM amenities ORDER BY nombre ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Habitaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include('../layouts/navbar_admin.php'); ?>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="mb-0">Habitaciones</h3>
            <div class="d-flex gap-2">
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#modalServicios">Registrar Servicios</button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRegistrar">Registrar Habitación</button>
            </div>
        </div>

        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Número</th>
                    <th>Tipo</th>
                    <th>Capacidad</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Servicios</th>
                    <th>Imagenes</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($habitaciones as $habitacion): ?>
                    <tr>
                        <td><?= $habitacion['id'] ?></td>
                        <td>
                            <?php if (!empty($habitacion['imagen_principal'])): ?>
                                <img src="../../../public/<?= $habitacion['imagen_principal'] ?>" alt="Imagen habitación" width="80" height="60" style="object-fit: cover;">
                            <?php else: ?>
                                <span class="text-muted">Sin imagen</span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($habitacion['numero_habitacion']) ?></td>
                        <td><?= htmlspecialchars($habitacion['tipo']) ?></td>
                        <td><?= $habitacion['capacidad'] ?>/<?= $habitacion['capacidad_maxima'] ?></td>
                        <td>$<?= number_format($habitacion['precio_por_noche'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($habitacion['estado']) ?></td>
                        <td><?= htmlspecialchars($habitacion['amenidades'] ?? 'Sin servicios') ?></td>
                        <td><a href="imagenes_habitacion.php?id=<?= $habitacion['id'] ?>" class="btn btn-sm btn-info">Imágenes</a></td>
                        <td>
                            <button
                                class="btn btn-sm btn-warning btn-editar"
                                data-id="<?= $habitacion['id'] ?>"
                                data-numero="<?= htmlspecialchars($habitacion['numero_habitacion']) ?>"
                                data-tipo="<?= htmlspecialchars($habitacion['tipo']) ?>"
                                data-capacidad="<?= $habitacion['capacidad'] ?>"
                                data-capacidad_max="<?= $habitacion['capacidad_maxima'] ?>"
                                data-precio="<?= $habitacion['precio_por_noche'] ?>"
                                data-estado="<?= htmlspecialchars($habitacion['estado']) ?>"
                                data-descripcion="<?= htmlspecialchars($habitacion['descripcion']) ?>"
                                data-amenidades="<?= htmlspecialchars($habitacion['amenidades']) ?>"
                                data-bs-toggle="modal"
                                data-bs-target="#modalEditar">Editar</button>

                            <a href="../../controllers/habitacionController.php?eliminar=<?= $habitacion['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar esta habitación?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Modal Registrar -->
    <div class="modal fade" id="modalRegistrar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="../../controllers/habitacionController.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="form_type" value="habitacion">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Habitación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Número de Habitación</label>
                            <input type="text" name="numero_habitacion" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Tipo</label>
                            <select name="tipo" class="form-control" required>
                                <option value="Familiar">Familiar</option>
                                <option value="Pareja">Pareja</option>
                                <option value="Sencilla">Sencilla</option>
                                <option value="Baño Compartido">Baño Compartido</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Capacidad Estándar</label>
                            <input type="number" name="capacidad" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Capacidad Máxima</label>
                            <input type="number" name="capacidad_maxima" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Precio por Noche</label>
                            <input type="number" name="precio_por_noche" class="form-control" step="0.01" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Estado</label>
                            <select name="estado" class="form-control" required>
                                <option value="Disponible">Disponible</option>
                                <option value="Ocupada">Ocupada</option>
                                <option value="Mantenimiento">Mantenimiento</option>
                            </select>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Servicios/Amenidades</label>
                            <div class="form-check">
                                <?php foreach ($amenidades as $am): ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="amenidades[]" value="<?= $am['id'] ?>">
                                        <label class="form-check-label"> <?= htmlspecialchars($am['nombre']) ?> </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label>Imágenes</label>
                            <input type="file" name="imagenes[]" class="form-control" accept="image/*" multiple required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="registrar_habitacion" class="btn btn-primary">Registrar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Registrar Servicios -->
    <div class="modal fade" id="modalServicios" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="../../controllers/habitacionController.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="form_type" value="amenidad">
                <div class="modal-header">
                    <h5 class="modal-title">Registrar Servicios</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group mb-3">
                            <label>Nombre</label>
                            <input type="text" name="nombre" class="form-control" required>
                        </div>
                        <div class="form-group mb-3">
                            <label>Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="registrar_habitacion" class="btn btn-primary">Registrar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Editar -->
    <div class="modal fade" id="modalEditar" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <form class="modal-content" action="../../controllers/habitacionController.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="form_type" value="editar_habitacion">
                <input type="hidden" name="habitacion_id" id="edit-id">
                <div class="modal-header">
                    <h5 class="modal-title">Editar Habitación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row">
                    <div class="col-md-6 mb-3">
                        <label>Número de Habitación</label>
                        <input type="text" name="numero_habitacion" id="edit-numero" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Tipo</label>
                        <select name="tipo" id="edit-tipo" class="form-control" required>
                            <option value="Familiar">Familiar</option>
                            <option value="Pareja">Pareja</option>
                            <option value="Sencilla">Sencilla</option>
                            <option value="Baño Compartido">Baño Compartido</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Capacidad Estándar</label>
                        <input type="number" name="capacidad" id="edit-capacidad" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Capacidad Máxima</label>
                        <input type="number" name="capacidad_maxima" id="edit-capacidad-max" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Precio por Noche</label>
                        <input type="number" name="precio_por_noche" id="edit-precio" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Estado</label>
                        <select name="estado" id="edit-estado" class="form-control" required>
                            <option value="Disponible">Disponible</option>
                            <option value="Ocupada">Ocupada</option>
                            <option value="Mantenimiento">Mantenimiento</option>
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Descripción</label>
                        <textarea name="descripcion" id="edit-descripcion" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Servicios/Amenidades</label>
                        <div id="edit-amenidades" class="form-check">
                            <?php foreach ($amenidades as $am): ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input edit-amenity" type="checkbox" name="amenidades[]" value="<?= $am['id'] ?>" id="amenity<?= $am['id'] ?>">
                                    <label class="form-check-label" for="amenity<?= $am['id'] ?>"> <?= htmlspecialchars($am['nombre']) ?> </label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Imágenes (opcional)</label>
                        <input type="file" name="imagenes[]" class="form-control" accept="image/*" multiple>
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="editar_habitacion" class="btn btn-success">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<script>
    document.querySelectorAll('.btn-editar').forEach(button => {
        button.addEventListener('click', () => {
            document.getElementById('edit-id').value = button.dataset.id;
            document.getElementById('edit-numero').value = button.dataset.numero;
            document.getElementById('edit-tipo').value = button.dataset.tipo;
            document.getElementById('edit-capacidad').value = button.dataset.capacidad;
            document.getElementById('edit-capacidad-max').value = button.dataset.capacidad_max;
            document.getElementById('edit-precio').value = button.dataset.precio;
            document.getElementById('edit-estado').value = button.dataset.estado;
            document.getElementById('edit-descripcion').value = button.dataset.descripcion;

            // Resetear todos los checkboxes
            document.querySelectorAll('.edit-amenity').forEach(cb => cb.checked = false);

            // Marcar los amenidades que ya están asignados
            const servicios = (button.dataset.amenidades || '').split(',').map(s => s.trim());
            servicios.forEach(nombre => {
                document.querySelectorAll('.edit-amenity').forEach(cb => {
                    const label = cb.nextElementSibling?.textContent?.trim();
                    if (label === nombre) cb.checked = true;
                });
            });
        });
    });
</script>
</html>