<?php

use App\Classes\MPDFClass;
use App\Classes\WKHtmlToPDF;
use App\Exports\CommonExport;
use App\Helpers\Needle;
use App\Helpers\PeriodoHelper;
use App\Models\Auditoria;
use App\Models\Authorization\UsuarioRol;
use App\SIGH\Models\Common\Auditoria as CommonAuditoria;
use App\SIGH\Models\Common\Medico;
use App\SIGH\Models\Common\Parametro;
use App\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Jenssegers\Agent\Agent;



if (!function_exists('CollectorRegistry')) {
    function collectorRegistry(): \Prometheus\CollectorRegistry
    {
        return new \Prometheus\CollectorRegistry(new \Modules\Log\Prometheus\SQLServerAdapter());
    }
}

if (!function_exists('path')) {
    function path(...$params)
    {
        return implode(DIRECTORY_SEPARATOR, $params);
    }
}

function failedJob($job, $exception)
{
    $data = [
        'connection' => $job->getConnectionName(),
        'queue' => $job->getQueue(),
        'payload' => json_encode($job->payload()),
        'exception' => $exception
    ];

    return DB::table('failed_jobs')->insert($data);
}

function watermark($input, $output, $watermark, $alpha = 0.5, $possition = 'F')
{
    $bin = base_path('bin//helper//helper');

    $comando = "{$bin} -a=watermark -i=$input -o=$output -w=" . '"' . $watermark . '"' . " --alpha=$alpha --possition=$possition";

    exec($comando, $salida, $resultado);

    $res = $resultado === 0 && isset($salida[0]) ? json_decode($salida[0]) : null;

    return $res;
}

function zipped($input, $output, $password)
{
    // output es el filepath del archivo zip, deseo verificar que la carpeta exista
    $folder = dirname($output);

    if (!file_exists($folder)) mkdir($folder, 0777, true);

    $bin = base_path('bin/helper/helper');

    $comando = "{$bin} --action=zipped --input=$input --output=$output --password=$password";

    exec($comando, $salida, $resultado);

    $res = $resultado === 0 && isset($salida[0]) ? json_decode($salida[0]) : null;

    return $res;
}


function imgB64($path)
{

    $contents = file_get_contents($path);

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimetype = finfo_buffer($finfo, $contents);
    finfo_close($finfo);

    $contentsB64 = base64_encode($contents);

    return "data:$mimetype;base64,$contentsB64";
}

if (!function_exists('needle')) {
    function needle($resource)
    {
        return new Needle($resource);
    }
}

if (!function_exists('removeNullFromArray')) {
    function removeNullFromArray(array $array): array
    {
        return array_filter($array, function ($value) {
            return !is_null($value);
        });
    }
}

if (!function_exists('leftJoinKeysInArray')) {
    function leftJoinKeysInArray(array $needle, array $haystack): array
    {
        return array_filter($needle, function ($key) use ($haystack) {
            return !in_array($key, $haystack);
        }, ARRAY_FILTER_USE_KEY);
    }
}

if (!function_exists('paginate')) {
    function paginate($items, $perPage = 15, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator(array_values($items->forPage($page, $perPage)->toArray()), $items->count(), $perPage, $page, $options);
    }
}

if (!function_exists('mpdfclass')) {
    function mpdfclass($config = [], $style = true)
    {
        return new MPDFClass($config, $style);
    }
}

if (!function_exists('snappy')) {
    function snappy($config = [], $type = "pdf")
    {
        return new WKHtmlToPDF($config, $type);
    }
}

if (!function_exists('getDatosEncabezadoPdf')) {
    function getDatosEncabezadoPdf()
    {
        $parametros = Parametro::whereIn('IdParametro', [205, 206, 207, 339])->get();
        $cabecera = array();
        $cabecera["nombre_establecimiento"] = $parametros->where('IdParametro', 205)->first()->ValorTexto;
        $cabecera["direccion"]              = $parametros->where('IdParametro', 206)->first()->ValorTexto;
        $cabecera["telefono"]              = $parametros->where('IdParametro', 207)->first()->ValorTexto;
        $cabecera["ruc"]                    = $parametros->where('IdParametro', 339)->first()->ValorTexto;
        $cabecera["usuario"]                = optional(auth()->user())->FullName;
        return (object) $cabecera;
    }
}

if (!function_exists('establecimiento')) {
    function establecimiento()
    {
        $parametros = Parametro::whereIn('IdParametro', [205, 206, 207, 208, 339])->get();
        $data['nombre'] = $parametros->where('IdParametro', 205)->first()->ValorTexto;
        $data['direccion'] = $parametros->where('IdParametro', 206)->first()->ValorTexto;
        $data['telefono'] = $parametros->where('IdParametro', 207)->first()->ValorTexto;
        $data['ruc'] = $parametros->where('IdParametro', 339)->first()->ValorTexto;
        $data['codigo'] = $parametros->where('IdParametro', 208)->first()->ValorTexto;
        return (object) $data;
    }
}

if (!function_exists('dateFormat')) {
    function dateFormat($date, $format = 'd-m-Y')
    {
        return  $date ? Carbon::parse($date)->format($format) : $date;
    }
}

// if (!function_exists('moneyFormat')) {
//     function moneyFormat($precio)
//     {
//         $precio = (float) $precio;
//         // return  $precio ? number_format($precio, 2) : $precio;
//         return  $precio ? round($precio, 2) : $precio;
//     }
// }

if (!function_exists('cajaDocNumeroFormat')) {
    function cajaDocNumeroFormat($numero)
    {
        $numero = (int) $numero;
        return  $numero ? str_pad($numero, 6, "0", STR_PAD_LEFT) : $numero;
    }
}

if (!function_exists('perdiodohelper')) {
    function perdiodohelper(array $resources)
    {
        return new PeriodoHelper($resources);;
    }
}

if (!function_exists('auditStore')) {
    /**
     * @tabla string|Illuminate\Database\Eloquent\Model
     * @param string $accion REGISTRO, ACTUALIZO, ELIMINO, CONSULTO
     */
    function auditStore($tabla, $accion = 'REGISTRO', $id = null, $detalle = '', bool $showDetails = true, $userId = null)
    {
        if ($tabla instanceof Illuminate\Database\Eloquent\Model) {
            if ($id == null) {
                $keyName = $tabla->getKeyName();
                $id = $tabla->$keyName;
            }
            $tabla = $tabla->getTable();
        }
        return Auditoria::Registrar($userId ?? auth()->id(), $tabla, $accion, $id, $detalle, $showDetails);
    }
}

if (!function_exists('auditSIGH')) {
    /**
     * @param string $Accion A: AGREGAR, M: MODIFICAR, E: ELIMINAR, C: CONSULTAR
     */
    function auditSIGH($Tabla, $Accion = 'A', $IdRegistro = null, $Obs = null, $IdEmpleado = null, $NombrePc = null, $idListItem = null)
    {
        if ($Tabla instanceof Illuminate\Database\Eloquent\Model) {
            if ($IdRegistro == null) {
                $keyName = $Tabla->getKeyName();
                $IdRegistro = $Tabla->$keyName;
            }
            $Tabla = $Tabla->getTable();
            if (strpos($Tabla, 'SIGH') !== false) {
                $Tabla = str_replace('SIGH.dbo.', '', $Tabla);
            }
        }
        return CommonAuditoria::Registrar($Tabla, $IdRegistro,  $Accion, $Obs, $idListItem, $IdEmpleado ?? auth()->id(), $NombrePc);
    }
}

if (!function_exists('dbNow')) {
    function nowDB($format = null, $conn = null)
    {
        $conn = $conn ?? 'sqlsrv_sigh';
        $datetime = \DB::connection($conn)->select('select CURRENT_TIMESTAMP as datetime')[0]->datetime;
        $now =  Carbon::parse($datetime);

        if ($format) {
            return $now->format($format);
        } else {
            return $now;
        }
    }
}

function deviceName()
{
    // return 'browser';
    // return request()->header('User-Agent');
    $agent = new Agent();
    // dd($agent->device(), $agent->platform(), $agent->browser());
    return $agent->platform() . ' - ' . request()->ip();
}

if (!function_exists('auditoria')) {
    function auditoria($Tabla, $IdRegistro, $Accion, $Observaciones = null, $IdListItem = null, $IdEmpleado = null, $NombrePc = null)
    {
        return CommonAuditoria::registrar($Tabla, $IdRegistro, $Accion, $Observaciones, $IdListItem, $IdEmpleado, $NombrePc);
    }
}

function userId()
{
    return auth()->id();
}

function parametroClass()
{
    return Parametro::class;
}

function parametro($IdParametro, $attribute = 'ValorTexto')
{
    $parametro = Parametro::find($IdParametro);

    if ($attribute) {
        return $parametro ? $parametro->$attribute : null;
    }
    return $parametro;
}

if (!function_exists('commonExport')) {
    function commonExport()
    {
        return new CommonExport();
    }
}

if (!function_exists('formatMoney')) {
    function formatMoney($value)
    {
        $value = $value ? number_format($value, 2, '.', '') : $value;
        return (float)$value;
    }
}

if (!function_exists('formatMoneyToLetter')) {
    function formatMoneyToLetter($value)
    {
        //$value = formatMoney($value);
        //remove decimal
        $value = explode('.', $value);
        $decimal = $value[1] ?? 0;
        $value = (int)$value[0];
        $decimal = $decimal;
        $f = new NumberFormatter("es", NumberFormatter::SPELLOUT);
        //completed with 2 digits
        $decimal = str_pad($decimal, 2, '0', STR_PAD_LEFT);
        //upper case all letters
        return strtoupper($f->format($value)) . " CON $decimal/100";
        // return strtoupper("--". " CON $decimal/100");
    }
}

if (!function_exists('sunatMoney')) {
    function sunatMoney($value)
    {
        /*$value = explode('.', $value);
        $decimal = $value[1] ?? 0;
        $value = $value[0];*/
        //dd($value);
        return number_format(round($value, 1, PHP_ROUND_HALF_UP), 2);
    }
}

if (!function_exists('decimalToFractions')) {
    function decimalToFractions($n, $tolerance = 1.e-6)
    {
        $h1 = 1;
        $h2 = 0;
        $k1 = 0;
        $k2 = 1;
        $b = 1 / $n;
        do {
            $b = 1 / $b;
            $a = floor($b);
            $aux = $h1;
            $h1 = $a * $h1 + $h2;
            $h2 = $aux;
            $aux = $k1;
            $k1 = $a * $k1 + $k2;
            $k2 = $aux;
            $b = $b - $a;
        } while (abs($n - $h1 / $k1) > $n * $tolerance);

        return "$h1/$k1";
    }
}


if (!function_exists('htmlStyle')) {
    function htmlStyle($array = [])
    {
        $styles = "";
        foreach ($array as $key => $value) {
            $styles .= "$key: $value; ";
        }

        return trim($styles);
    }
}

if (!function_exists('likeCondition')) {
    function likeCondition($text, $condition)
    {
        $patron = str_replace('%', '.*?', $condition);
        $expresion_regular = "/^$patron$/i";
        return preg_match($expresion_regular, $text);
    }
}

if (!function_exists('getUserAgent')) {
    function getUserAgent()
    {
        if (auth()->check()) {
            return auth()->id() . '|' . removeAccents(auth()->user()->FullName);
        }
        return request()->header('X-User-Agent') ?? (request()->header('x-user-agent') ?? request()->header('User-Agent'));
    }
}

if (!function_exists('removeAccents')) {
    function removeAccents(String $string)
    {
        return iconv('UTF-8', 'ASCII//TRANSLIT', $string);
    }
}

function strLimit($text, $limit = null, $completeWith = '')
{
    if ($limit) {
        return strlen($text) > $limit ? mb_substr($text, 0, $limit) . $completeWith : $text;
    }
}


function Year($string)
{
    return Carbon::parse($string)->format('Y');
}

function Len($string)
{
    return strlen($string);
}

function Asc($string)
{
    return ord($string);
}

function param($key, $default=null)
{
    $value = Modules\Common\Models\Parametro::findKey($key);
    return trim($value) === '' ? $default : $value;
}

function logoApp()
{
    $pathApp = Modules\Common\Models\Parametro::findKey('IMAGEN.APP');
    $urlLogo = Storage::disk('public')->exists($pathLogoApp) ? Storage::disk('public')->url($pathLogoApp) : null;
    return $urlLogo;
}

function logoHospital($type = 'value')
{
    $value = Modules\Common\Models\Parametro::findKey('IMAGEN.HOSPITAL');

    if ($type == 'value') {
        return $value;
    }

    if (Storage::disk('public')->exists($value) == false) {
        return null;
    }

    if ($type == 'path') {
        return Storage::disk('public')->path($value);
    }

    if ($type == 'url') {
        return Storage::disk('public')->url($value);
    }

    if ($type == 'base64') {
        $ext = explode('.', $value)[1];
        $content64 = base64_encode(Storage::disk('public')->get($value));
        return "data:image/{$ext};base64,{$content64}";
    }
}

function logoRegion($type = 'value')
{
    $value = Modules\Common\Models\Parametro::findKey('IMAGEN.REGION');

    if ($type == 'value') {
        return $value;
    }

    if (Storage::disk('public')->exists($value) == false) {
        return null;
    }

    if ($type == 'path') {
        return Storage::disk('public')->path($value);
    }

    if ($type == 'url') {
        return Storage::disk('public')->url($value);
    }

    if ($type == 'base64') {
        $ext = explode('.', $value)[1];
        $content64 = base64_encode(Storage::disk('public')->get($value));
        return "data:image/{$ext};base64,{$content64}";
    }
}


function urlIp($value)
{
    // obtener el hosname
    $hosname = parse_url($value, PHP_URL_HOST);
    // obtener la ip del host
    $ip = gethostbyname($hosname);
    // remplazar el host por la ip
    return str_replace($hosname, $ip, $value);
}

function fill($value, $char = '0', $length = 6)
{
    if (trim($value) === '') return $value;


    $value = str_pad($value, $length, "0", STR_PAD_LEFT);

    return substr($value, -$length);


    return substr($value, 0, $length);
}

if (!function_exists('make_watermark')) {
    /**
     * Generate watermark image path from string
     *
     * @param  string $text
     * @param  bool $regenerate
     * @param  int $repeat number of times to repeat the text
     * @return string  $path
     */
    function make_watermark($text, $regenerate = false, int $repeat = 1)
    {
        $dir = storage_path('app/public/watermark');
        if (!file_exists($dir)) mkdir($dir, 0777, true);
        $uuid = str_replace(' ', '', $text) . '.png';
        $path = $dir . '/' . $uuid;
        if (file_exists($path) && !$regenerate) {
            return public_path("storage/watermark/" . $uuid);
        }
        // Crea una nueva imagen en blanco
        $im = imagecreate(1000, 1500);

        // Establece el color de fondo
        $fondo = imagecolorallocate($im, 255, 255, 255);

        // Establece el color del texto
        $text_color = imagecolorallocate($im, 0, 0, 0);

        //repetor una misma palabra tres veces por fila y 40 por columna
        $text = str_repeat($text . "   ", 5 * $repeat);

        foreach (range(1, 100) as $value) {
            // Escribe el texto en la imagen
            imagestring($im, 20, 10, $value * 55, $text, $text_color);
        }

        // Guarda la imagen en el servidor
        imagepng($im, $path);

        // Libera la memoria utilizada por la imagen
        imagedestroy($im);

        return public_path("storage/watermark/" . $uuid);
    }
}

if (!function_exists('getUserAuth')) {
    function getUserAuth()
    {
        $user = auth()->user() ?? User::whereNotNull('session_id')->firstWhere('session_id', request()->session);
        return $user;
    }
}

function truncateText($text, $length = 100)
{
    if (strlen($text) + 3 > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}

if (!function_exists('capitalize')) {
    function capitalize($text)
    {
        if (is_null($text)) return null;
        //check if is a string
        if (!is_string($text)){
            dd($text, gettype($text));
        };
        return ucwords(mb_convert_case($text, MB_CASE_LOWER, "UTF-8"));
    }
}

function writeHtml($value)
{
    return nl2br($value ?? '');
}

function interpolar($x1, $y1, $x2, $y2, $x)
{
    return $y1 + ((($y2 - $y1) / ($x2 - $x1)) * ($x - $x1));
}


function esEntero($texto) {
    return preg_match('/^-?\d+$/', $texto) === 1;
}

function handleThrowable(\Throwable $exception){
    if ($exception instanceof \Illuminate\Validation\ValidationException) {
        return response()->json([
            'message' => 'Los datos proporcionados no son validos',
            'errors' => $exception->errors(),
        ], 422);
    }
    return response()->json(['message' => $exception->getMessage()], 500);
}

function hasRol($search){
    return UsuarioRol::where('IdEmpleado', auth()->id())
                        ->when(is_numeric($search), function ($query) use ($search) {
                            return $query->where('IdRol', $search);
                        }, function ($query) use ($search) {
                            return $query->whereHas('rol', function ($query) use ($search) {
                                $query->where('Nombre', $search);
                            });
                        })
                        ->first();
}

function isMedico(){
    return Medico::where('IdEmpleado',auth()->id())->first();
}


function cssInline($file, $isPublicPath=true)
{
    $path = $isPublicPath ? public_path($file) : $file;
    // $path = realpath($path);
    if (file_exists($path)) {
        // $path = realpath($path);
        $content = file_get_contents($path);
        return "<style>{$content}</style>";
    }else {
        return "";
    }
}

function imgInline($file, $isPublicPath=true)
{
    $path = $isPublicPath ? public_path($file) : $file;

    if(file_exists($path)){
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        $ext = $type == 'jpg' ? 'png' : $type;
        $base64 = 'data:image/' . $ext . ';base64,' . base64_encode($data);
        return $base64;
    }else {
        return "";
    }
}

function eliminarNulos($data) {
    if (is_array($data)) {
        return array_filter($data, function($value) {
            return $value !== null;
        });
    } elseif (is_object($data)) {
        foreach ($data as $key => $value) {
            if ($value === null) {
                unset($data->$key);
            } elseif (is_array($value) || is_object($value)) {
                $data->$key = eliminarNulos($value);
            }
        }
        return $data;
    }
    return $data;
}

function intToRoman(int $num) {
    $nf = new NumberFormatter('@numbers=roman', NumberFormatter::DECIMAL);
    return $nf->format($num);
}

function splitTextIntoChunks($text, $maxLength = 50) {
    // Dividimos el texto en palabras usando espacios como separador.
    $words = explode(' ', $text);
    $chunks = [];
    $currentChunk = '';

    foreach ($words as $word) {
        // Si agregar esta palabra supera el límite de longitud.
        if (strlen($currentChunk . ' ' . $word) > $maxLength) {
            // Agregamos el fragmento actual al array de fragmentos.
            $chunks[] = trim($currentChunk);
            // Reiniciamos el fragmento actual con la palabra actual.
            $currentChunk = $word;
        } else {
            // Agregamos la palabra al fragmento actual.
            $currentChunk .= ($currentChunk === '' ? '' : ' ') . $word;
        }
    }

    // Asegurarse de agregar el último fragmento al array si no está vacío.
    if (!empty($currentChunk)) {
        $chunks[] = trim($currentChunk);
    }
    // if (strlen($text) == 82) {
    //     foreach ($chunks as $key => $value) {
    //         dd($value, strlen($value));
    //     }
    //     // dd($text, $chunks, strlen($text));
    // }

    return $chunks;
}

function maxTextLen(array $texts) {
    $max = 0;
    foreach ($texts as $word) {
        $max = max($max, strlen($word));
    }
    return $max;
}

function digemid_scrap($registro_sanitario)
{

    $bin = base_path('bin/digemid/digemid');
    $host = Parametro::findKey('FARMACIA.ApiScrapingDigemid');

    $comando = "{$bin} --numero=$registro_sanitario -h=$host";

    exec($comando, $salida, $resultado);

    $res = $resultado === 0 && isset($salida[0]) ? json_decode($salida[0]) : null;

    return $res;
}

if (! function_exists('memory_size')) {
    /**
     * Devuelve el tamaño estimado en memoria de una variable.
     *
     * @param mixed $var Variable a medir
     * @param int $precision Decimales
     * @return string Tamaño formateado (KB, MB, etc.)
     */
    function memory_size($var, $precision = 2)
    {
        // Tamaño en bytes usando serialize
        $bytes = strlen(serialize($var));

        // Elegir unidad
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $power = $bytes > 0 ? floor(log($bytes, 1024)) : 0;

        return number_format($bytes / pow(1024, $power), $precision) . ' ' . $units[$power];
    }
}
