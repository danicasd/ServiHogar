-- ============================================================
-- ServiHogar  - REST API
-- Proyecto final - Módulo 9 PHP - DGTIC UNAM
-- Datos de ejemplo
-- ============================================================

-- Ejecutar después de las migraciones de Laravel.
-- Las tablas deben estar vacías.

SET NAMES utf8mb4;
SET time_zone = '+00:00';

START TRANSACTION;

-- ============================================================
-- 1. Categorías
-- ============================================================

INSERT INTO categories
    (id, name, description, status, created_at, updated_at)
VALUES
    (1, 'Limpieza',
    'Servicios de limpieza para casas y oficinas.',
    1, '2026-11-26 03:21:16', '2026-11-26 03:21:16'),

    (2, 'Plomería',
    'Servicios relacionados con tuberías, fugas e instalaciones de agua.',
    1, '2026-11-26 03:21:19', '2026-11-26 03:21:19'),

    (3, 'Electricidad',
    'Instalaciones y reparaciones eléctricas.',
    1, '2026-11-26 03:21:21', '2026-11-26 03:21:21');


-- ============================================================
-- 2. Servicios
-- ============================================================

INSERT INTO services
    (id, name, category_id, description, base_price,
    estimated_duration, status, created_at, updated_at)
VALUES
    (1, 'Limpieza básica', 1,
    'Limpieza general del hogar.',
    500.00, 180, 1,
    '2026-11-26 03:26:47', '2026-11-26 03:26:47'),

    (2, 'Limpieza profunda', 1,
    'Cocina, baño y áreas difíciles.',
    800.00, 300, 1,
    '2026-11-26 03:26:50', '2026-11-26 03:26:50'),

    (3, 'Reparación de fugas', 2,
    'Baños, cocinas, lavabos y tuberías.',
    350.00, 90, 1,
    '2026-11-26 03:26:51', '2026-11-26 03:26:51'),

    (4, 'Instalación de grifos', 2,
    'Llaves y mezcladoras.',
    400.00, 60, 1,
    '2026-11-26 03:26:53', '2026-11-26 03:26:53'),

    (5, 'Instalación de contactos', 3,
    'Contactos y apagadores.',
    350.00, 60, 1,
    '2026-11-26 03:26:55', '2026-11-26 03:26:55'),

    (6, 'Instalación de lámparas', 3,
    'Lámparas y focos decorativos.',
    400.00, 60, 1,
    '2026-11-26 03:26:57', '2026-11-26 03:26:57');


-- ============================================================
-- 3. Reservaciones
-- ============================================================

INSERT INTO bookings
    (id, service_id, scheduled_at, status, total,
    notes, created_at, updated_at)
VALUES
    (1, 1, '2026-12-15 10:00:00', 'pendiente', 500.00,
    'Limpieza general de sala, comedor y habitaciones.',
    '2026-11-26 03:44:02', '2026-11-26 03:44:02'),

    (2, 2, '2026-12-16 09:00:00', 'pendiente', 800.00,
    'Limpieza profunda de cocina y baños.',
    '2026-11-26 03:44:04', '2026-11-26 03:44:04'),

    (3, 3, '2026-12-17 12:00:00', 'pendiente', 350.00,
    'Revisar una fuga de agua debajo del lavabo.',
    '2026-11-26 03:44:06', '2026-11-26 03:44:06'),

    (4, 6, '2026-12-18 11:00:00', 'pendiente', 400.00,
    'Instalación de dos lámparas en la sala.',
    '2026-11-26 03:44:08', '2026-11-26 03:44:08');

COMMIT;

-- ============================================================
-- Fin de los datos de ejemplo
-- ============================================================