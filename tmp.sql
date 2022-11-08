declare @p1 int
set @p1=2
exec sp_prepexec @p1 output,N'@P1 int',N'select top 1 * from [Empleados] where [IdEmpleado] = @P1',738
select @p1
go
exec sp_unprepare 2
go
exec sp_reset_connection
go
declare @p1 int
set @p1=93
exec sp_prepexec @p1 output,NULL,N'select * from [enfermeria_catalogoVariables]'
select @p1
go
exec sp_unprepare 93
go
declare @p1 int
set @p1=94
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000)',N'select top 1 * from [Enfermeria_Visitas] where ([IdCuentaAtencion] = @P1 and [IdVisita] = @P2)',N'362248',N'1'
select @p1
go
exec sp_unprepare 94
go
declare @p1 int
set @p1=95
exec sp_prepexec @p1 output,N'@P1 int,@P2 int',N'delete from [Enfermeria_ValoresCombo] where [Enfermeria_ValoresCombo].[IdCuentaAtencion] = @P1 and [Enfermeria_ValoresCombo].[IdVisita] = @P2',362248,1
select @p1
go
exec sp_unprepare 95
go
declare @p1 int
set @p1=96
exec sp_prepexec @p1 output,N'@P1 int,@P2 int',N'delete from [Enfermeria_Variables] where [Enfermeria_Variables].[IdCuentaAtencion] = @P1 and [Enfermeria_Variables].[IdVisita] = @P2',362248,1
select @p1
go
exec sp_unprepare 96
go
declare @p1 int
set @p1=97
exec sp_prepexec @p1 output,NULL,N'select * from [enfermeria_catalogoVariables]'
select @p1
go
exec sp_unprepare 97
go
declare @p1 int
set @p1=98
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'1',N'60',362248,1
select @p1
go
exec sp_unprepare 98
go
declare @p1 int
set @p1=99
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'2',N'50',362248,1
select @p1
go
exec sp_unprepare 99
go
declare @p1 int
set @p1=100
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'3',N'12080',362248,1
select @p1
go
exec sp_unprepare 100
go
declare @p1 int
set @p1=101
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'4',N'35',362248,1
select @p1
go
exec sp_unprepare 101
go
declare @p1 int
set @p1=102
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'5',N'68',362248,1
select @p1
go
exec sp_unprepare 102
go
declare @p1 int
set @p1=103
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'6',N'99',362248,1
select @p1
go
exec sp_unprepare 103
go
declare @p1 int
set @p1=104
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'7',N'14',362248,1
select @p1
go
exec sp_unprepare 104
go
declare @p1 int
set @p1=105
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'8',NULL,362248,1
select @p1
go
exec sp_unprepare 105
go
declare @p1 int
set @p1=106
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'9',N'1',362248,1
select @p1
go
exec sp_unprepare 106
go
declare @p1 int
set @p1=107
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'10',N'1',362248,1
select @p1
go
declare @p1 int
set @p1=1692
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 int,@P3 int',N'select top 1 * from [jobs] with(rowlock,updlock,holdlock) where [queue] = @P1 and (([reserved_at] is null and [available_at] <= @P2) or ([reserved_at] <= @P3)) order by [id] asc',N'default',1667837177,1667837087
select @p1
go
exec sp_unprepare 107
go
exec sp_unprepare 1692
go
declare @p1 int
set @p1=108
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'11',N'1',362248,1
select @p1
go
exec sp_unprepare 108
go
declare @p1 int
set @p1=109
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'12',N'1',362248,1
select @p1
go
exec sp_unprepare 109
go
declare @p1 int
set @p1=110
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'13',NULL,362248,1
select @p1
go
exec sp_unprepare 110
go
declare @p1 int
set @p1=111
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'14',N'',362248,1
select @p1
go
exec sp_unprepare 111
go
declare @p1 int
set @p1=112
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'15',NULL,362248,1
select @p1
go
exec sp_unprepare 112
go
declare @p1 int
set @p1=113
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'16',N'',362248,1
select @p1
go
exec sp_unprepare 113
go
declare @p1 int
set @p1=114
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'17',NULL,362248,1
select @p1
go
exec sp_unprepare 114
go
declare @p1 int
set @p1=115
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'18',N'',362248,1
select @p1
go
exec sp_unprepare 115
go
declare @p1 int
set @p1=116
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'19',N'',362248,1
select @p1
go
exec sp_unprepare 116
go
declare @p1 int
set @p1=117
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'20',N'1',362248,1
select @p1
go
exec sp_unprepare 117
go
declare @p1 int
set @p1=118
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'21',NULL,362248,1
select @p1
go
exec sp_unprepare 118
go
declare @p1 int
set @p1=119
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'22',N'1',362248,1
select @p1
go
exec sp_unprepare 119
go
declare @p1 int
set @p1=120
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'23',N'1',362248,1
select @p1
go
exec sp_unprepare 120
go
declare @p1 int
set @p1=121
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'24',N'1',362248,1
select @p1
go
exec sp_unprepare 121
go
declare @p1 int
set @p1=122
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'25',N'1',362248,1
select @p1
go
exec sp_unprepare 122
go
declare @p1 int
set @p1=123
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'26',N'1',362248,1
select @p1
go
exec sp_unprepare 123
go
declare @p1 int
set @p1=124
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'27',NULL,362248,1
select @p1
go
exec sp_unprepare 124
go
declare @p1 int
set @p1=125
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'28',NULL,362248,1
select @p1
go
exec sp_unprepare 125
go
declare @p1 int
set @p1=126
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'29',N'1',362248,1
select @p1
go
exec sp_unprepare 126
go
declare @p1 int
set @p1=127
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'30',N'1',362248,1
select @p1
go
exec sp_unprepare 127
go
declare @p1 int
set @p1=128
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'31',NULL,362248,1
select @p1
go
exec sp_unprepare 128
go
declare @p1 int
set @p1=129
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'32',N'',362248,1
select @p1
go
exec sp_unprepare 129
go
declare @p1 int
set @p1=130
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'33',NULL,362248,1
select @p1
go
exec sp_unprepare 130
go
declare @p1 int
set @p1=131
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'34',N'1',362248,1
select @p1
go
exec sp_unprepare 131
go
declare @p1 int
set @p1=132
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'35',N'',362248,1
select @p1
go
exec sp_unprepare 132
go
declare @p1 int
set @p1=133
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'36',N'',362248,1
select @p1
go
exec sp_unprepare 133
go
declare @p1 int
set @p1=134
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 char(1),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'37',NULL,362248,1
select @p1
go
exec sp_unprepare 134
go
declare @p1 int
set @p1=135
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'38',N'',362248,1
select @p1
go
exec sp_unprepare 135
go
declare @p1 int
set @p1=136
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'39',N'1',362248,1
select @p1
go
exec sp_unprepare 136
go
declare @p1 int
set @p1=137
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 nvarchar(4000),@P3 int,@P4 int',N'insert into [Enfermeria_Variables] ([IdVariable], [VariableDato], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'40',N'',362248,1
select @p1
go
exec sp_unprepare 137
go
declare @p1 int
set @p1=138
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 int,@P3 int,@P4 int',N'insert into [Enfermeria_ValoresCombo] ([IdVariable], [IdValorCombo], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'8',1,362248,1
select @p1
go
exec sp_unprepare 138
go
declare @p1 int
set @p1=139
exec sp_prepexec @p1 output,N'@P1 nvarchar(4000),@P2 int,@P3 int,@P4 int',N'insert into [Enfermeria_ValoresCombo] ([IdVariable], [IdValorCombo], [IdCuentaAtencion], [IdVisita]) values (@P1, @P2, @P3, @P4)',N'8',2,362248,1
select @p1
go
exec sp_unprepare 139
go
declare @p1 int
set @p1=140
exec sp_prepexec @p1 output,N'@P1 int',N'select top 1 * from [Servicios] where [Servicios].[IdServicio] = @P1',129
select @p1
go
exec sp_unprepare 140
go
declare @p1 int
set @p1=141
exec sp_prepexec @p1 output,N'@P1 int',N'select top 1 * from [Empleados] where [Empleados].[IdEmpleado] = @P1',1963
select @p1
go
exec sp_unprepare 141
go
declare @p1 int
set @p1=142
exec sp_prepexec @p1 output,N'@P1 int',N'select top 1 * from [camas] where [camas].[IdCama] = @P1',0
select @p1
go
exec sp_unprepare 142
go
declare @p1 int
set @p1=143
exec sp_prepexec @p1 output,N'@P1 int,@P2 int',N'select * from [Enfermeria_Variables] where [Enfermeria_Variables].[IdCuentaAtencion] = @P1 and [Enfermeria_Variables].[IdVisita] = @P2',362248,1
select @p1
go
exec sp_unprepare 143
go
declare @p1 int
set @p1=144
exec sp_prepexec @p1 output,N'@P1 int,@P2 int',N'select * from [Enfermeria_ValoresCombo] where [Enfermeria_ValoresCombo].[IdCuentaAtencion] = @P1 and [Enfermeria_ValoresCombo].[IdVisita] = @P2',362248,1
select @p1
go
exec sp_unprepare 144
go
declare @p1 int
set @p1=145
exec sp_prepexec @p1 output,N'@P1 int',N'select top 1 * from [enfermeria_catalogoVariables] where [enfermeria_catalogoVariables].[IdVariable] = @P1',1
select @p1
go
exec sp_unprepare 145
go
declare @p1 int
set @p1=146
exec sp_prepexec @p1 output,N'@P1 int',N'select top 1 * from [enfermeria_catalogoVariables] where [enfermeria_catalogoVariables].[IdVariable] = @P1',2
select @p1
go
