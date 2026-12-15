<?php
session_start();

// Validar que la variable coincida exactamente con la creada en login.php
if (!isset($_SESSION['admin_logged']) || $_SESSION['admin_logged'] !== true) {
    header('Location: login.php');
    exit();
}

require 'config.php'; // Tu archivo de configuración o lógica de base de datos


$mensaje = "";
$json_file = 'radios.json';

$radios = file_exists($json_file) ? json_decode(file_get_contents($json_file), true) : [];
if (!is_array($radios)) $radios = [];

// Procesamiento protegido de formularios (solo accesible con sesión válida)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $accion = $_POST['accion'] ?? '';

    // Eliminar equipo (sin necesidad de pedir contraseña en cada acción)
    if ($accion === 'eliminar') {
        $id_eliminar = $_POST['id'] ?? '';
        $nuevas_radios = [];

        foreach ($radios as $radio) {
            if ($radio['id'] == $id_eliminar) {
                if (!empty($radio['imagenes'])) {
                    foreach ($radio['imagenes'] as $img_path) {
                        if (file_exists($img_path)) @unlink($img_path);
                    }
                }
            } else {
                $nuevas_radios[] = $radio;
            }
        }

        $radios = $nuevas_radios;
        file_put_contents($json_file, json_encode($radios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $mensaje = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> Radio eliminada con éxito.</div>";
    }

    // Guardar nuevo equipo (carga directa sin contraseña manual)
    if ($accion === 'guardar') {
        $titulo = trim($_POST['titulo'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $precio = trim($_POST['precio'] ?? '');
        $estado = trim($_POST['estado'] ?? '');
        $destacado = isset($_POST['destacado']) ? true : false;
        
        $rutas_imagenes = [];
        if (isset($_FILES['imagenes']) && !empty($_FILES['imagenes']['name'][0])) {
            $directorio_subida = 'Assets/Img/uploads/';
            if (!is_dir($directorio_subida)) {
                mkdir($directorio_subida, 0755, true);
            }

            $total_archivos = count($_FILES['imagenes']['name']);
            for ($i = 0; $i < $total_archivos; $i++) {
                if ($_FILES['imagenes']['error'][$i] === UPLOAD_ERR_OK) {
                    $nombre_archivo = time() . '_' . $i . '_' . basename($_FILES['imagenes']['name'][$i]);
                    $destino = $directorio_subida . $nombre_archivo;
                    if (move_uploaded_file($_FILES['imagenes']['tmp_name'][$i], $destino)) {
                        $rutas_imagenes[] = $destino;
                    }
                }
            }
        }

        $nueva_radio = [
            'id' => time(),
            'titulo' => $titulo,
            'categoria' => $categoria,
            'precio' => $precio,
            'estado' => $estado,
            'descripcion' => trim($_POST['descripcion'] ?? ''),
            'destacado' => $destacado,
            'imagenes' => $rutas_imagenes
        ];

        array_unshift($radios, $nueva_radio);
        file_put_contents($json_file, json_encode($radios, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $mensaje = "<div class='alert alert-success'><i class='fas fa-check-circle'></i> ¡Radio guardada con éxito en el catálogo!</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - SegundaRadio</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --color-primary: #012647;
            --color-primary-dark: #00182e;
            --color-primary-light: #063c6e;
            --color-accent-amber: #e67e22;
            --color-accent-amber-hover: #d35400;
            --color-danger: #ef4444;
            --color-danger-hover: #dc2626;
            --bg-page: #f4f7fa;
            --bg-surface: #ffffff;
            --text-primary: #0f172a;
            --text-secondary: #475569;
            --text-muted: #8392a5;
            --text-inverse: #ffffff;
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --shadow-sm: 0 2px 6px rgba(1, 38, 71, 0.05);
            --shadow-md: 0 6px 18px rgba(1, 38, 71, 0.08);
            --font-main: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-page);
            color: var(--text-secondary);
            line-height: 1.6;
        }

        /* Barra Superior del Administrador */
        .admin-nav {
            background-color: var(--color-primary);
            color: var(--text-inverse);
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .admin-nav-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: var(--text-inverse);
        }

        .admin-nav-brand i {
            font-size: 1.4rem;
            color: var(--color-accent-amber);
        }

        .admin-nav-brand span.title {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: 0.3px;
        }

        .admin-nav-brand span.badge {
            background: rgba(255, 255, 255, 0.15);
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .admin-nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: var(--radius-sm);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 600;
            transition: background-color 0.2s, transform 0.15s;
        }

        .btn-nav-catalogo {
            background: rgba(255, 255, 255, 0.12);
            color: var(--text-inverse);
        }

        .btn-nav-catalogo:hover {
            background: rgba(255, 255, 255, 0.22);
            color: var(--text-inverse);
        }

        .btn-nav-logout {
            background: #e74c3c;
            color: var(--text-inverse);
        }

        .btn-nav-logout:hover {
            background: #c0392b;
            color: var(--text-inverse);
        }

        /* Contenedor Principal */
        .container {
            max-width: 960px;
            margin: 30px auto 60px;
            padding: 0 20px;
        }

        .admin-card {
            background: var(--bg-surface);
            padding: 30px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(1, 38, 71, 0.08);
            margin-bottom: 30px;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 14px;
            border-bottom: 1px solid #e2e8f0;
        }

        .card-header i {
            font-size: 1.35rem;
            color: var(--color-primary);
        }

        .card-header h2 {
            color: var(--color-primary);
            font-size: 1.35rem;
            font-weight: 800;
            margin: 0;
        }

        .alert {
            padding: 14px 18px;
            border-radius: var(--radius-sm);
            font-size: 0.92rem;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .alert-success {
            background-color: #ecfdf5;
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        /* Formularios */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 0.88rem;
            color: var(--text-primary);
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: var(--radius-sm);
            font-family: var(--font-main);
            font-size: 0.92rem;
            color: var(--text-primary);
            background: #ffffff;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        input[type="text"]:focus,
        select:focus,
        textarea:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(1, 38, 71, 0.12);
        }

        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1.5px dashed #cbd5e1;
            border-radius: var(--radius-sm);
            background: var(--bg-page);
            cursor: pointer;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--bg-page);
            padding: 12px 16px;
            border-radius: var(--radius-sm);
            border: 1px solid #e2e8f0;
            cursor: pointer;
        }

        .checkbox-group input {
            width: 18px;
            height: 18px;
            accent-color: var(--color-primary);
            cursor: pointer;
        }

        .checkbox-group label {
            margin: 0;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            background: var(--color-primary);
            color: var(--text-inverse);
            border: none;
            padding: 14px;
            font-family: var(--font-main);
            font-size: 1rem;
            font-weight: 700;
            border-radius: var(--radius-sm);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(1, 38, 71, 0.2);
            transition: background-color 0.2s, transform 0.15s;
        }

        .btn-submit:hover {
            background-color: var(--color-primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(1, 38, 71, 0.28);
        }

        /* Tabla de Catálogo */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.92rem;
        }

        th {
            background-color: #f8fafc;
            color: var(--text-primary);
            font-weight: 700;
            text-align: left;
            padding: 12px 14px;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        tr:hover td {
            background-color: #f8fafc;
        }

        .thumb {
            width: 58px;
            height: 44px;
            object-fit: cover;
            border-radius: 6px;
            background: #e2e8f0;
            border: 1px solid #cbd5e1;
            display: block;
        }

        .tag-estado {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 4px;
            background: rgba(1, 38, 71, 0.08);
            color: var(--color-primary);
        }

        .btn-delete {
            background: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
            padding: 7px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.2s, color 0.2s;
        }

        .btn-delete:hover {
            background: #ef4444;
            color: #ffffff;
            border-color: #ef4444;
        }

        @media (max-width: 640px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .admin-nav {
                flex-direction: column;
                gap: 12px;
                padding: 14px;
                text-align: center;
            }

            .admin-card {
                padding: 20px 16px;
            }
        }
    </style>
</head>
<body>

<!-- Barra de Navegación del Administrador -->
<header class="admin-nav">
    <div class="admin-nav-brand">
        <i class="fas fa-broadcast-tower"></i>
        <span class="title">SegundaRadio</span>
        <span class="badge">Administración</span>
    </div>

    <div class="admin-nav-actions">
        <a href="index.html" target="_blank" class="btn-nav btn-nav-catalogo">
            <i class="fas fa-external-link-alt"></i>
            <span>Ver Catálogo</span>
        </a>
        <a href="logout.php" class="btn-nav btn-nav-logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Cerrar Sesión</span>
        </a>
    </div>
</header>

<main class="container">
    <?= $mensaje ?>

    <!-- Formulario de Alta de Equipos (Carga directa, sin contraseña manual) -->
    <section class="admin-card">
        <div class="card-header">
            <i class="fas fa-plus-circle"></i>
            <h2>Cargar Nuevo Equipo al Catálogo</h2>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="accion" value="guardar">

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="titulo">Título / Modelo del Equipo *</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Ej: Yaesu FT-2980R 80W" required>
                </div>

                <div class="form-group">
                    <label for="categoria">Categoría *</label>
                    <select id="categoria" name="categoria" required>
                        <option value="categoria-vhf">Radios / VHF</option>
                        <option value="categoria-uhf">Radios / UHF</option>
                        <option value="categoria-hf">Radios / HF</option>
                        <option value="categoria-handy">Handies</option>
                        <option value="categoria-microfonos">Micrófonos</option>
                        <option value="categoria-osciloscopios">Instrumental / Osciloscopios</option>
                        <option value="categoria-instrumental">Instrumental General</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="precio">Precio Publicado *</label>
                    <input type="text" id="precio" name="precio" placeholder="Ej: $380.000 o Consultar" required>
                </div>

                <div class="form-group">
                    <label for="estado">Etiqueta de Estado (Opcional)</label>
                    <input type="text" id="estado" name="estado" placeholder="Ej: Nuevo Ingreso, Impecable, Revisado, Colección">
                </div>

                <div class="form-group">
                    <label>Visibilidad en Portada</label>
                    <div class="checkbox-group">
                        <input type="checkbox" name="destacado" id="destacado">
                        <label for="destacado">Mostrar en Últimos Ingresos (Destacados)</label>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="imagenes">Fotos del Equipo * (Podés seleccionar varias a la vez)</label>
                    <input type="file" id="imagenes" name="imagenes[]" accept="image/*" multiple required>
                </div>

                <div class="form-group full-width">
                    <label for="descripcion">Descripción y Detalles Técnicos (Accesorios, potencia real, estado estético):</label>
                    <textarea id="descripcion" name="descripcion" rows="4" placeholder="Ej: Revisado en banco de trabajo. Entrega 85W reales en VHF. Incluye micrófono original MH-48, cable de alimentación y soporte. Estética 9.5/10."></textarea>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i>
                <span>Guardar y Publicar Equipo</span>
            </button>
        </form>
    </section>

    <!-- Lista y Gestión de Equipos Existentes -->
    <section class="admin-card">
        <div class="card-header">
            <i class="fas fa-boxes-stacked"></i>
            <h2>Equipos en el Catálogo (<?= count($radios) ?>)</h2>
        </div>

        <?php if (empty($radios)): ?>
            <p style="text-align:center; padding: 20px; color: var(--text-muted);">No hay radios registradas actualmente en el catálogo.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 70px;">Foto</th>
                            <th>Título / Modelo</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Estado</th>
                            <th style="text-align: right;">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($radios as $item): 
                            $img = (!empty($item['imagenes']) && isset($item['imagenes'][0])) ? $item['imagenes'][0] : ($item['imagen'] ?? 'Assets/Img/logo.webp');
                        ?>
                            <tr>
                                <td><img src="<?= htmlspecialchars($img) ?>" class="thumb" alt="Miniatura"></td>
                                <td><strong><?= htmlspecialchars($item['titulo'] ?? 'Sin título') ?></strong></td>
                                <td><?= htmlspecialchars(str_replace('categoria-', '', $item['categoria'] ?? '')) ?></td>
                                <td><span style="color: var(--color-primary); font-weight: 700;"><?= htmlspecialchars($item['precio'] ?? '') ?></span></td>
                                <td>
                                    <?php if (!empty($item['estado'])): ?>
                                        <span class="tag-estado"><?= htmlspecialchars($item['estado']) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td style="text-align: right;">
                                    <form method="POST" onsubmit="return confirm('¿Seguro que querés eliminar <?= htmlspecialchars(addslashes($item['titulo'] ?? 'este equipo')) ?>? Esta acción no se puede deshacer.');" style="display:inline;">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($item['id']) ?>">
                                        <button type="submit" class="btn-delete" title="Eliminar equipo">
                                            <i class="fas fa-trash-alt"></i>
                                            <span>Borrar</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</main>

</body>
</html>