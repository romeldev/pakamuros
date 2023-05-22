USE SIGH;
-- AGREGAR MÓDULO: OXÍGENO
INSERT INTO ListBarGrupos([IdListGrupo],[Texto],[Clave],[Indice])
VALUES (2004, 'Oxígeno', 'OX', 28);

-- AGREGAR SUBMÓDULO: OXIGENO
INSERT INTO ListBarItems ([Texto], [Clave], [IdListGrupo], [Indice], [KeyIcon])
VALUES 
('Contenedores de oxígeno', 'OXBC', 2004, 1, 'HistoriaClinica'),
('Registro de consumo', 'OXCO', 2004, 2, 'HistoriaClinica'),
('Registro de ingreso', 'OXIN', 2004, 3, 'HistoriaClinica'),
('Producción', 'OXPR', 2004, 4, 'HistoriaClinica'),
('Reportes', 'OXRE', 2004, 5, 'HistoriaClinica'),
('Trasiego', 'OXTR', 2004, 6, 'HistoriaClinica')
GO