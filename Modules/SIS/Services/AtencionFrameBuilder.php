<?php

namespace Modules\SIS\Services;

use Modules\Common\Models\Empleado;
use Modules\SISPRO\Models\Fua;
use Modules\SISPRO\Models\Maestra\CategoriaEess;

// Obligatorio: S=SI, N=NO, C=CONDICIONAL
class AtencionFrameBuilder extends AbstractFrameBuilder
{

    protected string $appVersion;
    protected string $puntoDigitacion;
    protected string $categoriaIpress;
    protected string $nivelIpress;

    public function __construct()
    {
        $this->appVersion = env('APP_VERSION', '1.0.0');
        $this->puntoDigitacion = param('SIS.PTO_DIGITACION');

        $categoria = CategoriaEess::where('Abreviatura', param('DATOS_GENERALES.CATEGORIA'))->first();

        if(!$categoria) {
            throw new \Exception("Categoria del establecimiento no configurado.");
        }

        $this->categoriaIpress = $categoria->IdCategoriaEess;
        $this->nivelIpress = $categoria->Nivel;
    }

    public function build(object $fua, bool $toString = true, object $digitador)
    {
        if (!$fua instanceof Fua) {
            throw new \InvalidArgumentException("Expected instance of " . Fua::class);
        }

        if (!$digitador instanceof Empleado) {
            throw new \InvalidArgumentException("Expected instance of " . Empleado::class);
        }

        $data = [];

        // 1. Identificador único de la atención (S)
        $data[1] = $fua->IdFua;

        // 2. RENAES de la IPRESS que realiza la atención (S)
        $data[2] = str_pad($fua->IpressRenaes, 8, '0', STR_PAD_LEFT);

        // 3. Lote del FUA de la atención (S)
        $data[3] = $fua->Lote;

        // 4. Número de formato del FUA de la atención (S)
        $data[4] = $fua->Correlativo;

        // 5. Categoría de la IPRESS que realiza la atención (S)
        $data[5] = $this->categoriaIpress;

        // 6. Nivel de la IPRESS que realiza la atención (S)
        $data[6] = $this->nivelIpress;

        // 7. Punto de digitación (N)
        $data[7] = $this->puntoDigitacion;

        // 8. Componente del asegurado (N)
        $data[8] = 1; // VERIFY ALLWAYS 1 = Subsidiado

        // 9. DISA del formato del asegurado SIS (C)
        $data[9] = $fua->AfiliacionDisa;

        // 10 Lote del formato del asegurado SIS (S)
        $data[10] = $fua->AfiliacionTipoFormato;

        // 11. Número del formato del asegurado SIS (S)
        $data[11] = $fua->AfiliacionNroFormato;

        // 12. Correlativo del integrante del asegurado y secuencia para las inscripciones (C)
        $data[12] = $fua->AfiliacionNroIntegrante;

        // 13. Tipo de tabla del contrato del asegurado SIS (S)
        $data[13] = $fua->AfiliacionCodigo;

        // 14. Identificador del contrato del asegurado SIS (S)
        $data[14] = $fua->IdSiasis;

        // 15. Plan de cobertura del asegurado (N)
        $data[15] = $fua->AfiliacionIdPlan;

        // 16. Grupo poblacional de asegurado (N)
        $data[16] = $fua->AfiliacionGrupoPob;

        // 17. Tipo de documento de identidad del asegurado (S)
        $data[17] = $fua->IdTipoDocumento;

        // 18. Número de documento de identidad del asegurado (C)
        $data[18] = $fua->NumeroDocumento;

        // 19. Apellido paterno del asegurado (N)
        $data[19] = $fua->ApellidoPaterno;

        // 20. Apellido materno del asegurado (N)
        $data[20] = $fua->ApellidoMaterno;

        // 21. Nombres del asegurado (S)
        $data[21] = $fua->Nombres;

        // 22. Fecha de nacimiento (S)
        $data[22] = $fua->FechaNacimiento->format('d/m/Y');

        // 23. Sexo del asegurado (S)
        $data[23] = $fua->IdSexo;

        // 24. Código del distrito del asegurado (S)
        $data[24] = $fua->IdDistritoDomicilio;

        // 25. Historia clínica del asegurado (S)
        $data[25] = $fua->NumeroHistoria;

        // 26. Tipo de atención (S)
        $data[26] = $fua->IdTipoAtencion;

        // 27. Condición materna del asegurado (S)
        $data[27] = $fua->IdCondicionMaterna;

        // 28. Modalidad de atención (S)
        $data[28] = $fua->IdModalidadAtencion;

        // 29. Número de autorización (C)
        $data[29] = $fua->CpAutorizacion;

        // 30. Monto autorizado por el concepto prestacional (C)
        $data[30] = $fua->CpMonto;

        // 31. Fecha y hora de la atención (S)
        $data[31] = $fua->FechaAtencion->format('d/m/Y H:i');

        // 32. Personal que atiende (S)
        $data[32] = $fua->PersonalAtiende;

        // 33. RENAES de la IPRESS de referencia (C)
        $data[33] = $fua->OrigenRefRenaes
            ? str_pad($fua->OrigenRefRenaes, '10', '0', STR_PAD_LEFT): null;

        // 34. Número de hoja de referencia (C)
        $data[34] = $fua->OrigenRefNumero;

        // 35. Prestación principal de la atención (S)
        $data[35] = $fua->CodigoPrestacion;

        // 36. Lugar de atención (S)
        $data[36] = $fua->IdLugarAtencion;

        // 37. Destino del asegurado (S)
        $data[37] = $fua->IdDestinoAsegurado;

        // 38. Fecha de ingreso a hospitalización (C)
        $data[38] = null;

        // 39. Fecha de alta de la hospitalización (C)
        $data[39] = null;

        // 40. RENAES de la IPRESS a la que se refiere/contrarefiere (C)
        $data[40] = $fua->DestinoRefRenaes
            ? str_pad($fua->DestinoRefRenaes, '10', '0', STR_PAD_LEFT): null;


        // 41. Número de hoja de referencia/contrareferencia (C)
        $data[41] = $fua->DestinoRefNumero;

        // 42. Fecha de parto o fecha probable de parto (C)
        $data[42] = $fua->FechaParto? $fua->FechaParto->format('d/m/Y') : null;

        // 43. Grupo de riesgo vacuna HVB (Hepatitis Viral B) (N)
        $data[43] = null;

        // 44. Fecha de fallecimiento del asegurado (N)
        $data[44] = $fua->FechaFallecimiento? $fua->FechaFallecimiento->format('d/m/Y') : null;

        // 45. RENAES de la IPRESS de oferta flexible que atiend (C)
        $data[45] = $fua->CodigoOfertaFlexible;

        // 46. Etnia (N)
        $data[46] = $fua->IdEtnia;

        // 47. Institución Administradora de Fondos de Aseguramiento en Salud (IAFAS) (N)
        $data[47] = null; // NOT IMPLEMENT

        // 48. Seguro de la IAFAS (N)
        $data[48] = null; // NOT IMPLEMENT

        // 49. Unidad de Prestación de Servicio (UPS) (N)
        //$data[49] = $fua->CodigoUps;
        $data[49] = null; // No obligatoriedad de enviar ups en trama

        // 50. Fecha de corte administrativo (C)
        $data[50] = $fua->FechaCorteAdmin? $fua->FechaCorteAdmin->format('d/m/Y') : null;

        // 51. UDR de código autorización de reporte vinculado (N)
        $data[51] = $fua->VincUdrAutoFormat;

        // 52. Lote de código autorización de reporte vinculado (N)
        $data[52] = $fua->VincLoteAutoFormat;

        // 53. Secuencia de código autorización de reporte vinculado (N)
        $data[53] = $fua->VincNroAutoFormat;

        // 54. DISA o RENAES del FUA vinculado (de acuerdo a la numeración) (N)
        $data[54] = $fua->VincDisaFuaFormat;

        // 55. Lote del FUA vinculado (N)
        $data[55] = $fua->VincLoteFuaFormat;

        // 56. Número de FUA vinculado (N)
        $data[56] = $fua->VincNroFuaFormat;

        // 57. Tipo de documento del responsable de la atención (S)
        $data[57] = $fua->fuaResponsable->IdTipoDocumento;

        // 58. Número de documento del responsable de la atención (S)
        $data[58] = $fua->fuaResponsable->NumeroDocumento;

        // 59. Tipo de personal de salud del responsable de la atención (S)
        $data[59] = $fua->fuaResponsable->IdTipoPersonal;

        // 60. Especialidad del responsable de la atención (N)
        $data[60] = $fua->fuaResponsable->IdEspecialidad;

        // 61. Indica si el responsable de la atención es egresado (S)
        $data[61] = $fua->fuaResponsable->EsEgresado;

        // 62. Colegiatura del responsable de la atención (N)
        $data[62] = $fua->fuaResponsable->Colegiatura;

        // 63. RNE del responsable de la atención (N)
        $data[63] = $fua->fuaResponsable->Rne;

        // 64. Tipo de documento del digitador que registra la atención (S)
        $data[64] = $digitador->TipoDocumento->CodigoSIS;

        // 65. Número de documento del digitador que registra la atención (S)
        $data[65] = $digitador->NroDocumento;

        // 66. Fecha y hora de registro de la atención (S)
        $data[66] = $fua->FechaAtencion->format('d/m/Y H:i');

        // 67. Observación consignada para la atención (N)
        $data[67] = $fua->ObservacionFormat;

        // 68. Versión del aplicativo con el que se registró la atención (N)
        $data[68] = $this->appVersion;

        // 69. Código de autorización emitido por el módulo SITEDS, asociado a este FUA (N)
        $data[69] = null;

        // 70. Fecha y hora de inicio del FUA administrativo (N)
        $data[70] = null; // NOT IMPLEMENT

        // 71. Fecha y hora de fin del FUA administrativo (N)
        $data[71] = null; // NOT IMPLEMENT

        // 72. Motivo de ingreso a la casa materna (N)
        $data[72] = null; // NOT IMPLEMENT

        // 73. Casa materna (N)
        $data[73] = null; // NOT IMPLEMENT

        return $toString ? implode('|', $data) : $data;
    }
}
