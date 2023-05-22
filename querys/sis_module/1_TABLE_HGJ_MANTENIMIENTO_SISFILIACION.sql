create table HGJ_MANTENIMIENTO_SISFILIACION
(
	id int primary key identity,
	idSiasis int,
	aplica_nrodoc int,
	ejecutado int,
	estado_nrodoc int,
	estado_contrato int,
	fecha datetime default current_timestamp
);

-- drop table  HGJ_MANTENIMIENTO_SISFILIACION