<?php

namespace App\SIGH\SIGHCommon;

use App\Models\ModelSIGH;

class OrdenServicio extends ModelSIGH {

    protected $table = 'FactOrdenServicio';

    protected $primaryKey = 'IdOrden';

    protected $fillable = [
        'IdPuntoCarga',
        'IdPaciente',
        'IdCuentaAtencion',
        'IdServicioPaciente',
        'idTipoFinanciamiento',
        'idFuenteFinanciamiento',
        'FechaCreacion',
        'IdUsuario',
        'FechaDespacho',
        'IdUsuarioDespacho',
        'IdEstadoFacturacion',
        'FechaHoraRealizaCpt',
    ];

    protected $casts = [
        'FechaCreacion' => 'datetime',
        'FechaDespacho' => 'datetime',
        'FechaHoraRealizaCpt' => 'datetime',
    ];

    public function pago()
    {
        return $this->hasOne(OrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    public function despachos()
    {
        return $this->hasMany(FacturacionServicioDespacho::class, 'idOrden', 'IdOrden');
        // ->where('IdProducto', '4598') // para emergencia
    }

    public function factFinanciamientos()
    {
        return $this->hasMany(FacturacionServicioFinanciamiento::class, 'idOrden', 'IdOrden');
        // idOrden
        // idProducto
        // IdTipoFinanciamiento
    }

    // TODO: deprecated
    public function factOrdenServicioPago()
    {
        return $this->hasOne(FactOrdenServicioPago::class, 'idOrden', 'IdOrden');
    }

    // TODO: deprecated
    public function facturacionServicioDespachos()
    {
        return $this->hasMany(FacturacionServicioDespacho::class, 'idOrden', 'IdOrden');
        // ->where('IdProducto', '4598') // para emergencia
    }

    public function facturacionServicioFinanciamiento()
    {
        return $this->hasMany(FacturacionServicioFinanciamiento::class, ['idOrden', 'IdTipoFinanciamiento'], ['IdOrden','idTipoFinanciamiento'] );
        // idOrden
        // idProducto
        // IdTipoFinanciamiento
    }


    public function InsertarPrioridad($idPrioridad)
    {
        // NOTE: No existe procedimiento en version jaen
        //     On Error GoTo ManejadorDeError
        //     Dim oCommand As New ADODB.Command
        //     Dim oParameter As ADODB.Parameter
            
        //     'InsertarSeguro = False
        //     With oCommand
        //     .CommandType = adCmdStoredProc
        //     Set .ActiveConnection = mo_Conexion
        //     .CommandText = "FactOrdenServicioAgregarPrioridad"
        //     Set oParameter = .CreateParameter("@IdOrden", adInteger, adParamOutput, 0)
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdPuntoCarga", adInteger, adParamInput, 0, IIf(oTabla.IdPuntoCarga = 0, Null, oTabla.IdPuntoCarga))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdPaciente", adInteger, adParamInput, 0, IIf(oTabla.IdPaciente = 0, Null, oTabla.IdPaciente))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, IIf(oTabla.IdCuentaAtencion = 0, Null, oTabla.IdCuentaAtencion))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdServicioPaciente", adInteger, adParamInput, 0, IIf(oTabla.IdServicioPaciente = 0, Null, oTabla.IdServicioPaciente))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@idTipoFinanciamiento", adInteger, adParamInput, 0, IIf(oTabla.idTipoFinanciamiento = 0, Null, oTabla.idTipoFinanciamiento))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@idFuenteFinanciamiento", adInteger, adParamInput, 0, IIf(oTabla.idFuenteFinanciamiento = 0, Null, oTabla.idFuenteFinanciamiento))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@FechaCreacion", adDBTimeStamp, adParamInput, 0, IIf(oTabla.FechaCreacion = 0, Null, oTabla.FechaCreacion))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdUsuario", adInteger, adParamInput, 0, IIf(oTabla.IdUsuario = 0, Null, oTabla.IdUsuario))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@FechaDespacho", adDBTimeStamp, adParamInput, 0, IIf(oTabla.FechaDespacho = 0, Null, oTabla.FechaDespacho))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdUsuarioDespacho", adInteger, adParamInput, 0, IIf(oTabla.IdUsuarioDespacho = 0, Null, oTabla.IdUsuarioDespacho))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdEstadoFacturacion", adInteger, adParamInput, 0, IIf(oTabla.IdEstadoFacturacion = 0, Null, oTabla.IdEstadoFacturacion))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@FechaHoraRealizaCpt", adDBTimeStamp, adParamInput, 0, IIf(oTabla.FechaHoraRealizaCpt = 0, Null, oTabla.FechaHoraRealizaCpt))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdUsuarioAuditoria", adInteger, adParamInput, 0, oTabla.IdUsuarioAuditoria)
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@idPrioridad", adInteger, adParamInput, 0, idPrioridad)
        //     .Parameters.Append oParameter
        //     .Execute
            
        //     oTabla.IdOrden = .Parameters("@IdOrden")
        //     InsertarPrioridad = .Parameters("@IdOrden")
        //     End With
        //     'InsertarCE = True
        //     ms_MensajeError = ""
            
        //     Exit Function
        //     ManejadorDeError:
        //     ms_MensajeError = Err.Number & " " + Err.Description
        //     Exit Function
    }


    public function InsertarPrioridadParticular($idPrioridad)
    {
        // NOTE: No existe procedimiento en version jaen
        //     On Error GoTo ManejadorDeError
        //     Dim oCommand As New ADODB.Command
        //     Dim oParameter As ADODB.Parameter
            
        //     'If oTabla.IdCuentaAtencion > 0 Then
        //     '   oTabla.IdServicioPaciente = DevuelveServicioDondeSeEncuentraElPacienteSegunFechaHora(oTabla.IdCuentaAtencion, oTabla.FechaCreacion, Format(Now, sighentidades.DevuelveHoraSoloFormato_HM))
        //     'End If

        //     InsertarPrioridadParticular = False
        //     With oCommand
        //     .CommandType = adCmdStoredProc
        //     Set .ActiveConnection = mo_Conexion
        //     .CommandText = "GenerarEnfermeriaParticular"
        //     Set oParameter = .CreateParameter("@IdOrden", adInteger, adParamOutput, 0)
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdPuntoCarga", adInteger, adParamInput, 0, IIf(oTabla.IdPuntoCarga = 0, Null, oTabla.IdPuntoCarga))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdPaciente", adInteger, adParamInput, 0, IIf(oTabla.IdPaciente = 0, Null, oTabla.IdPaciente))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdCuentaAtencion", adInteger, adParamInput, 0, IIf(oTabla.IdCuentaAtencion = 0, Null, oTabla.IdCuentaAtencion))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdServicioPaciente", adInteger, adParamInput, 0, IIf(oTabla.IdServicioPaciente = 0, Null, oTabla.IdServicioPaciente))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@idTipoFinanciamiento", adInteger, adParamInput, 0, IIf(oTabla.idTipoFinanciamiento = 0, Null, oTabla.idTipoFinanciamiento))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@idFuenteFinanciamiento", adInteger, adParamInput, 0, IIf(oTabla.idFuenteFinanciamiento = 0, Null, oTabla.idFuenteFinanciamiento))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@FechaCreacion", adDBTimeStamp, adParamInput, 0, IIf(oTabla.FechaCreacion = 0, Null, oTabla.FechaCreacion))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdUsuario", adInteger, adParamInput, 0, IIf(oTabla.IdUsuario = 0, Null, oTabla.IdUsuario))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@FechaDespacho", adDBTimeStamp, adParamInput, 0, IIf(oTabla.FechaDespacho = 0, Null, oTabla.FechaDespacho))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdUsuarioDespacho", adInteger, adParamInput, 0, IIf(oTabla.IdUsuarioDespacho = 0, Null, oTabla.IdUsuarioDespacho))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdEstadoFacturacion", adInteger, adParamInput, 0, IIf(oTabla.IdEstadoFacturacion = 0, Null, oTabla.IdEstadoFacturacion))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@FechaHoraRealizaCpt", adDBTimeStamp, adParamInput, 0, IIf(oTabla.FechaHoraRealizaCpt = 0, Null, oTabla.FechaHoraRealizaCpt))
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@IdUsuarioAuditoria", adInteger, adParamInput, 0, oTabla.IdUsuarioAuditoria)
        //     .Parameters.Append oParameter
        //         Set oParameter = .CreateParameter("@IdOrdenPago", adInteger, adParamOutput, 0)
        //     .Parameters.Append oParameter
        //     Set oParameter = .CreateParameter("@idPrioridad", adInteger, adParamInput, 0, idPrioridad)
        //     .Parameters.Append oParameter
        //     .Execute
        //     oTabla.IdOrden = .Parameters("@IdOrden")
        //     'BorrarFactOrdenServicioEmergencia = .Parameters("@IdOrdenPago")
        //     End With
            
        //     InsertarPrioridadParticular = True
        //     ms_MensajeError = ""
            
        //     Exit Function
        //     ManejadorDeError:
        //     ms_MensajeError = Err.Number & " " + Err.Description
        //     Exit Function
    }

}