const mix = require('laravel-mix');
const path = require('path')

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */
mix.webpackConfig({
    resolve: {
        modules: [
            'node_modules'
        ],
        alias: {
            '@moduleLab': path.resolve(__dirname, 'Modules/Laboratorio/Resources/assets/js'),
            '@moduleSoporte': path.resolve(__dirname, 'Modules/Soporte/Resources/assets/js'),
            '@moduleHosp': path.resolve(__dirname, 'Modules/Hospitalizacion/Resources/assets/js'),
            '@moduleAlmacen': path.resolve(__dirname, 'Modules/Almacen/Resources/assets/js'),
            '@moduleBS': path.resolve(__dirname, 'Modules/BancoSangre/Resources/assets/js'),
            '@moduleEmer': path.resolve(__dirname, 'Modules/Emergencia/Resources/assets/js'),
            '@moduleCQX': path.resolve(__dirname, 'Modules/CentroQuirurgico/Resources/assets/js'),
            '@moduleCE': path.resolve(__dirname, 'Modules/ConsultaExterna/Resources/assets/js'),
            '@moduleHis': path.resolve(__dirname, 'Modules/His/Resources/assets/js'),
            '@common': path.resolve(__dirname, 'resources/js/components/common'),
            '@moduleRepo': path.resolve(__dirname, 'Modules/Repo/Resources/assets/js'),
            '@moduleCaja': path.resolve(__dirname, 'Modules/Caja/Resources/assets/js'),
            '@moduleFarm': path.resolve(__dirname, 'Modules/Farmacia/Resources/assets/js'),
            '@moduleEnfermeria': path.resolve(__dirname, 'Modules/Enfermeria/Resources/assets/js'),
            '@moduleObstetricia': path.resolve(__dirname, 'Modules/Obstetricia/Resources/assets/js'),
            '@moduleCommon': path.resolve(__dirname, 'Modules/Common/Resources/assets/js'),
            '@moduleSIS': path.resolve(__dirname, 'Modules/SISPRO/Resources/assets/js'),
            '@moduleReh': path.resolve(__dirname, 'Modules/Rehabilitacion/Resources/assets/js'),
            '@moduleAnatoPato': path.resolve(__dirname, 'Modules/AnatoPatologia/Resources/assets/js'),
            '@moduleTopico': path.resolve(__dirname, 'Modules/Topico/Resources/assets/js'),
            '@moduleArchivo': path.resolve(__dirname, 'Modules/ArchivoClinico/Resources/assets/js'),
            '@moduleFact': path.resolve(__dirname, 'Modules/Facturacion/Resources/assets/js'),
            '@moduleGeneral': path.resolve(__dirname, 'Modules/General/Resources/assets/js'),
            '@moduleProg':path.resolve(__dirname, 'Modules/Programacion/Resources/assets/js'),
            '@moduleRefcon':path.resolve(__dirname, 'Modules/Refcon/Resources/assets/js'),
            '@moduleOdonto':path.resolve(__dirname, 'Modules/Odonto/Resources/assets/js'),
            '@moduleEpi':path.resolve(__dirname, 'Modules/Epidemio/Resources/assets/js'),
            '@moduleHL7':path.resolve(__dirname, 'Modules/HL7/Resources/assets/js'),
            '@moduleReporte':path.resolve(__dirname, 'Modules/Reporte/Resources/assets/js'),
            '@moduleLib':path.resolve(__dirname, 'Modules/Libreria/Resources/assets/js'),
            '@moduleFirma':path.resolve(__dirname, 'Modules/Firma/Resources/assets/js'),
            '@moduleImagenologia':path.resolve(__dirname, 'Modules/Imagenologia/Resources/assets/js'),
            '@moduleProcedimiento':path.resolve(__dirname, 'Modules/Procedimiento/Resources/assets/js'),
            '@': path.resolve(__dirname, 'resources/js'),
        }
    }
});

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    .copy('resources/sass/style_pdf_print.css', 'public/css')
    .copy('resources/sass/svg_styles.css', 'public/css')
    .copy('resources/img', 'public/img')
    .copy('resources/sass/oficio.css', 'public/css/oficio.css')
    .copy('resources/sass/ticket.css', 'public/css/ticket.css')
    .copy('resources/logo', 'public/logo')
    .copy('resources/sass/oficio.css', 'public/css/oficio.css')
    .copy('resources/build', 'public/build')
    ;

    mix.version();
if (!mix.inProduction()) {
    // mix.browserSync('http://sgh.test:88/');
}

