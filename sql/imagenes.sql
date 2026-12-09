-- Asigna imagen a los productos de prueba (ejecutar en phpMyAdmin > SQL, sin reimportar todo)
USE autopunto;
UPDATE productos SET imagen='assets/img/productos/aceite-5w30.svg' WHERE nombre='Aceite motor 5W-30 sintético 5L';
UPDATE productos SET imagen='assets/img/productos/aceite-10w40.svg' WHERE nombre='Aceite motor 10W-40 semisintético 4L';
UPDATE productos SET imagen='assets/img/productos/neumatico-205-55.svg' WHERE nombre='Neumático 205/55 R16 91V';
UPDATE productos SET imagen='assets/img/productos/neumatico-195-65.svg' WHERE nombre='Neumático 195/65 R15 91T';
UPDATE productos SET imagen='assets/img/productos/pastillas-freno.svg' WHERE nombre='Pastillas de freno delanteras';
UPDATE productos SET imagen='assets/img/productos/discos-freno.svg' WHERE nombre='Discos de freno delanteros (par)';
UPDATE productos SET imagen='assets/img/productos/filtro-aceite.svg' WHERE nombre='Filtro de aceite';
UPDATE productos SET imagen='assets/img/productos/filtro-habitaculo.svg' WHERE nombre='Filtro de habitáculo carbón activo';
UPDATE productos SET imagen='assets/img/productos/escobillas.svg' WHERE nombre='Escobillas limpiaparabrisas (par)';
UPDATE productos SET imagen='assets/img/productos/alfombrillas.svg' WHERE nombre='Alfombrillas universales (4 uds)';