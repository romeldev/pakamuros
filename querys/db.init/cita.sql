INSERT INTO [dbo].[EstadosCuenta] ([IdEstado], [Descripcion], [Color]) VALUES
('1', N'Abierto', N'#2196F3'),
('4', N'Pagado', N'#8BC34A'),
('5', N'Cerrado', N'#9E9E9E'),
('9', N'Anulado', N'#F44336'),
('10', N'Con Alta médica', N'#4CAF50'),
('11', N'Pendiente pago Seguros', N'#9E9E9E'),
('12', N'No llega al Servicio Hosp', N'#9E9E9E'),
('13', N'Cerrado automático', N'#9E9E9E'),
('14', N'Con Alta Adm,deuda y  Garante', N'#4CAF50'),
('15', N'ReembolsoParcial', N'#9E9E9E');

---------------------------------------------------------------------------------
INSERT INTO [dbo].[TiposEstadosCita] ([IdEstadoCita], [Descripcion]) VALUES
('1', N'Separada'),
('2', N'Atendido'),
('4', N'Pagada'),
('9', N'Vencida (No pagada)');

---------------------------------------------------------------------------------
INSERT INTO [dbo].[MotivosMovimientoHistoria] ([IdMotivo], [Descripcion]) VALUES
('1', N'Atencion consultorios CE'),
('2', N'Atencion hospitalizacion'),
('3', N'Atencion emergencia'),
('4', N'Investigacion'),
('5', N'Docencia'),
('6', N'Tramites administrativos'),
('7', N'Transferencia entre servicios'),
('8', N'Interconsulta'),
('9', N'Devolucion al archivo'),
('10', N'Otros');

--------------------------------CAJA-------------------------------------------------
INSERT INTO [dbo].[CajaTiposComprobante] ([IdTipoComprobante], [Descripcion]) VALUES
('1', N'Recibo'),
('2', N'Factura'),
('3', N'Boleta NO USAR'),
('4', N'Boleta');

---------------------------------------------------------------------------------
SET IDENTITY_INSERT CajaCaja ON;
INSERT INTO [dbo].[CajaCaja] ([IdCaja], [Codigo], [Descripcion], [loginPC], [ImpresoraDefault], [Impresora2], [idTipoComprobante], [SerieImpresoraDefault], [SerieImpresora2]) VALUES
('2', N'0001', N'CAJA 0002 CE', NULL, N'caja002ce', N'Microsoft Print to PDF', '4', NULL, NULL),
('3', N'0002', N'PENDIENTE', NULL, N'Kyocera TASKalfa 6003i', N'Kyocera TASKalfa 6003i', '4', NULL, NULL),
('4', N'0003', N'PENDIENTE', NULL, NULL, NULL, '4', NULL, NULL),
('9', N'0006', N'PENDIENTE', NULL, NULL, NULL, '4', NULL, NULL),
('10', N'0007', N'CAJA PRUEBA NO TOCAR', NULL, N'desarrollo.oficio', NULL, '4', NULL, NULL),
('11', N'0008', N'CAJA SIS NO TOCAR', NULL, NULL, NULL, '4', NULL, NULL),
('14', N'0011', N'CAJA 0001 EMER', NULL, N'caja001emer', NULL, '4', NULL, NULL),
('17', N'0014', N'CAJA 0003 FARM ANTIGUO', NULL, N'caja.farm.antiguo', NULL, '4', NULL, NULL);
SET IDENTITY_INSERT CajaCaja OFF;

---------------------------------------------------------------------------------
INSERT INTO [dbo].[CajaTurno] ([IdTurno], [Descripcion]) VALUES
('1', N'General'),
('2', N'MAÑANA'),
('3', N'TARDE 1'),
('4', N'TARDE 2'),
('5', N'NOCHE');
---------------------------------------------------------------------------------

INSERT INTO [SISJAEN].[dbo].[fact_identity_docs] ([id], [name], [length], [exact_length], [active], [type], [sigh_doc_id]) VALUES
(N'0', N'OTROS', '15', '0', '1', N'text', NULL),
(N'6', N'RUC', '11', '1', '1', N'number', NULL),
(N'1', N'DNI', '8', '1', '1', N'number', '1'),
(N'4', N'C.E.', '12', '0', '1', N'text', '2'),
(N'7', N'PASAPORTE', '12', '0', '1', N'text', '3');
---------------------------------------------------------------------------------

INSERT INTO [dbo].[CajaNroDocumento] ([IdCaja], [IdTipoComprobante], [NroSerie], [NroDocumento], [NroDocumentoInicial], [NroDocumentoFinal], [SeImprime], [FacturaSinIGV]) VALUES
('2', '2', N'F002', N'000071', N'000000', N'9999999', NULL, '0'),
('2', '4', N'B002', N'029884', N'000000', N'9999999', NULL, '0'),
('3', '1', N'000', N'000000', N'000000', N'9999999', NULL, '0'),
('3', '2', N'000', N'000000', N'000000', N'9999999', NULL, '0'),
('3', '3', N'000', N'000000', N'000000', N'9999999', NULL, '0'),
('3', '4', N'B001', N'078075', N'000000', N'9999999', NULL, '0'),
('4', '1', N'000', N'000000', N'000000', N'9999999', NULL, '0'),
('4', '2', N'000', N'000000', N'000000', N'9999999', NULL, '0'),
('4', '3', N'000', N'000000', N'000000', N'9999999', NULL, '0'),
('4', '4', N'000', N'000000', N'000000', N'9999999', NULL, '0'),
('9', '1', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('9', '2', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('9', '3', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('9', '4', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('10', '1', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('10', '2', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('10', '3', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('10', '4', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('11', '1', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('11', '2', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('11', '3', N'000', N'0000000', N'0000000', N'9999999', NULL, '0'),
('11', '4', N'111', N'272029', N'000000', N'9999999', NULL, '0'),
('14', '2', N'F001', N'000370', N'000000', N'9999999', NULL, '0'),
('14', '4', N'B001', N'044101', N'000000', N'9999999', NULL, '0'),
('17', '2', N'F003', N'000178', N'000000', N'9999999', NULL, '0'),
('17', '4', N'B003', N'064916', N'000000', N'9999999', NULL, '0');