const dotenvExpand = require('dotenv-expand');
dotenvExpand(require('dotenv').config({ path: '../../.env'/*, debug: true*/}));

const mix = require('laravel-mix');
require('laravel-mix-merge-manifest');

mix.setPublicPath('../../public').mergeManifest();

mix.js(__dirname + '/Resources/assets/js/app.js', 'js/interop.js')
    .sass( __dirname + '/Resources/assets/sass/app.scss', 'css/interop.css');

if (mix.inProduction()) {
    mix.version();
}
