-- Establecer el idioma a español para esta sesión
ALTER LOGIN sa WITH DEFAULT_LANGUAGE = spanish;
GO

-- RESTAURAR SIGH
RESTORE DATABASE SIGH 
FROM DISK = '/var/opt/mssql/backup/SIGH.bak' 
WITH MOVE 'SIGH' TO '/var/opt/mssql/data/SIGH.mdf', 
     MOVE 'SIGH_Log' TO '/var/opt/mssql/data/SIGH_Log.ldf', 
     REPLACE, STATS = 10;
GO

-- RESTAURAR SISJAEN
RESTORE DATABASE SISJAEN 
FROM DISK = '/var/opt/mssql/backup/SISJAEN.bak' 
WITH MOVE 'SISJAEN' TO '/var/opt/mssql/data/SISJAEN.mdf', 
     MOVE 'SISJAEN_Log' TO '/var/opt/mssql/data/SISJAEN_Log.ldf', 
     REPLACE, STATS = 10;
GO

-- RESTAURAR SIGH_EXTERNA
RESTORE DATABASE SIGH_EXTERNA 
FROM DISK = '/var/opt/mssql/backup/SIGH_EXTERNA.bak' 
WITH MOVE 'SIGH_EXTERNA' TO '/var/opt/mssql/data/SIGH_EXTERNA.mdf', 
     MOVE 'SIGH_EXTERNA_Log' TO '/var/opt/mssql/data/SIGH_EXTERNA_Log.ldf', 
     REPLACE, STATS = 10;
GO

-- RESTAURAR SIS_PRO
RESTORE DATABASE SIS_PRO 
FROM DISK = '/var/opt/mssql/backup/SIS_PRO.bak' 
WITH MOVE 'SIS_PRO' TO '/var/opt/mssql/data/SIS_PRO.mdf', 
     MOVE 'SIS_PRO_Log' TO '/var/opt/mssql/data/SIS_PRO_Log.ldf', 
     REPLACE, STATS = 10;
GO

-- RESTAURAR SIGH_DOC
RESTORE DATABASE SIGH_DOC 
FROM DISK = '/var/opt/mssql/backup/SIGH_DOC.bak' 
WITH MOVE 'SIGH_DOC' TO '/var/opt/mssql/data/SIGH_DOC.mdf', 
     MOVE 'SIGH_DOC_Log' TO '/var/opt/mssql/data/SIGH_DOC.ldf', 
     REPLACE, STATS = 10;
GO
