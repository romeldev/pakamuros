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
            '@viewsModuleLaboratorio' :  path.resolve(__dirname, 'Modules/Laboratorio/Resources/assets/js/views'),
            '@moduleInventario' :  path.resolve(__dirname, 'Modules/Inventario/Resources/assets/js'),
            '@viewsModuleHosp' :  path.resolve(__dirname, 'Modules/Hospitalizacion/Resources/assets/js/views'),
            '@moduleAlmacen' :  path.resolve(__dirname, 'Modules/Almacen/Resources/assets/js'),
        }
    }
});

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css')
    .copy('resources/sass/style_pdf_print.css', 'public/css')
    .copy('resources/img', 'public/img');

if (mix.inProduction()) {
    mix.version();
}

//mix.browserSync('sgh.test');
