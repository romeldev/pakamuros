<?php

namespace App\Models;

use App\Models\Admision\FacturacionCuentaAtencion;
use App\Models\Admision\TipoAlta;
use App\Models\Admision\TipoEdad;
use App\SIGH\Models\Common\Receta;
use App\SIGH\Models\Common\RecetaServ;
use App\SIGH\Models\Maestra\OrigenAtencion;
use Illuminate\Database\Eloquent\Model;
use Modules\ArchivoClinico\Models\MovimientoHistoria;
use Modules\Facturacion\Models\TipoFinanciamiento;
use Modules\Hospitalizacion\Entities\AtencionEstanciaHospitalaria;
use App\SIGH\Models\Common\Cita;
use App\SIGH\Models\Common\Estancia;
use App\SIGH\Models\Facturacion\OrdenServicio;
use App\SIGH\Models\Common\Paciente as PacienteCompleto;


class Atencion extends Model
{
    public $timestamps = false;
    protected $table = 'SIGH.dbo.Atenciones';
    protected $primaryKey = 'IdAtencion';
    protected $connection = 'sqlsrv_sigh';


    protected $casts = [
        'IdServicioIngreso' => 'integer',
        'IdMedicoIngreso' => 'integer',
        'idFuenteFinanciamiento' => 'integer',
        'IdFormaPago' => 'integer',
        'IdPaciente' => 'integer',
        'IdCuentaAtencion' => 'integer',
    ];

    /**
     * Get the tipo servicio.
     */
    public function datosAdicionales()
    {
        return $this->hasOne(AtencionDatosAdicionales::class, 'idAtencion', 'IdAtencion');
    }
    /**
     * Get the servicios.
     */
    public function servicio()
    {
        return $this->hasOne(Servicio::class, 'IdServicio', 'IdServicioIngreso')->with('especialidad');
    }
    /**
     * Get the tipo servicio.
     */
    public function tipoServicio()
    {
        return $this->hasOne(TipoServicio::class, 'IdTipoServicio', 'IdTipoServicio');
    }
    /**
     * Get the medico.
     */
    public function medico()
    {
        return $this->belongsTo(Medico::class, 'IdMedicoIngreso', 'IdMedico');
    }
    /**
     * Get the tipo de financiamiento.
     */
    public function fuenteFinanciamiento()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'IdFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }
    public function formaPago()
    {
        return $this->belongsTo(TipoFinanciamiento::class, 'IdFormaPago', 'IdTipoFinanciamiento');
    }

    public function fuenteFinanciamiento_sgh()
    {
        return $this->belongsTo(FuenteFinanciamiento::class, 'idFuenteFinanciamiento', 'IdFuenteFinanciamiento');
    }
    /**
     * Get the tipo servicio.
     */
    public function sisFuaAtencion()
    {
        return $this->hasOne(SisFuaAtencion::class, 'idCuentaAtencion', 'IdAtencion');
    }

    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'IdPaciente', 'IdPaciente');
    }
     public function pacienteCompleto()
    {
        return $this->belongsTo(PacienteCompleto::class, 'IdPaciente', 'IdPaciente');
    }

    public function tipoAlta()
    {
        return $this->belongsTo(TipoAlta::class, 'IdTipoAlta', 'IdTipoAlta');
    }

    public function facturacionCuentasAtencion()
    {
        return $this->belongsTo(FacturacionCuentaAtencion::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function estancias()
    {
        return $this->hasMany(AtencionEstanciaHospitalaria::class, 'IdAtencion', 'IdAtencion');
    }

    public function tipoEdad()
    {
        return $this->belongsTo(TipoEdad::class, 'IdTipoEdad', 'IdTipoEdad');
    }

    public function origen()
    {
        return $this->belongsTo(OrigenAtencion::class, 'IdOrigenAtencion', 'IdOrigenAtencion');
    }

    public function solicitudesEspecialidades()
    {
        return $this->hasMany(AtencionSolicitudEspecialidad::class, 'IdAtencion', 'IdAtencion');
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function recetasServ()
    {
        return $this->hasMany(RecetaServ::class, 'idCuentaAtencion', 'IdCuentaAtencion');
    }

    public function ordenesLaboratorio()
    {
        return $this->hasMany(OrdenLaboratorio::class, 'id_atencion');
    }

    public function getFechaHoraIngresoAttribute()
    {
        return (dateFormat($this->FechaIngreso, 'Y-m-d') . ' ' . dateFormat($this->HoraIngreso, 'H:i:s'));
    }

    public function getEdadTextAttribute()
    {
        return $this->Edad . ' ' . needle($this->tipoEdad)->Descripcion;
    }

    public function getFuenteFinanciamientoTextAttribute()
    {
        return needle($this->fuenteFinanciamiento_sgh)->Descripcion;
    }

    public function getServicioIngresoTextAttribute()
    {
        $servicio = $this->servicio;
        return needle($servicio->especialidad)->Nombre . ' - ' . $servicio->Nombre;
    }

    public function getEstadoCuentaTextAttribute()
    {
        return needle($this->facturacionCuentasAtencion->estadosCuenta)->Descripcion;
    }

    public function servicioIngreso() //all
    {
        return $this->belongsTo(Servicio::class, 'IdServicioIngreso', 'IdServicio');
    }

    public function ultimoMovimiento(){ //all
        return $this->hasOne(MovimientoHistoria::class, 'IdPaciente', 'IdPaciente')->latest('IdMovimiento');
    }

    public function ordenesServicio() //all
    {
        return $this->hasMany(OrdenServicio::class, 'IdCuentaAtencion', 'IdCuentaAtencion');
    }

    public function cita(){
        return $this->belongsTo(Cita::class, 'IdAtencion','IdAtencion');
    }


    public function estanciaActual()
    {
        return $this->hasOne(Estancia::class, 'IdAtencion', 'IdAtencion')->latest('Secuencia');
    }

    public function getIdTipoFinanciamientoAttribute()
    {
        return $this->IdFormaPago;
    }
}
