window._ = require('lodash');
import providers from './providers';

/**
 * We'll load jQuery and the Bootstrap jQuery plugin which provides support
 * for JavaScript based Bootstrap features such as modals and tabs. This
 * code may be modified to fit the specific needs of your application.
 */

try {
    window.Popper = require('popper.js').default;
    window.$ = window.jQuery = require('jquery');
    window.Swal = require('sweetalert2');
    window.Moment = require('moment');
    window.Moment.locale('es');
    window.Toastify = require('toastify-js');
    window.Toastr = require('toastr');
    window.QueryString = require('query-string');
    // window.Chart = require('chart.js');
    window.Toastr.options = {
        closeButton: true,
        timeOut: 8000,
        preventDuplicates: false,
        preventOpenDuplicates: false,
        positionClass: "toast-top-left",
      };
    window.Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 2000,
        timerProgressBar: true,
        didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer)
            toast.addEventListener('mouseleave', Swal.resumeTimer)
        }
    });
    require('bootstrap');
    window.path = require('path');
    window.formattermoney = new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'PEN',

        // These options are needed to round to whole numbers if that's what you want.
        //minimumFractionDigits: 0, // (this suffices for whole numbers, but will print 2500.10 as $2,500.1)
        //maximumFractionDigits: 0, // (causes 2500.99 to be printed as $2,501)
      });
    window.providers = providers();
} catch (e) { }

/**
 * Echo exposes an expressive API for subscribing to channels and listening
 * for events that are broadcast by Laravel. Echo and event broadcasting
 * allows your team to easily build robust real-time web applications.
 */

import Echo from 'laravel-echo';

window.Pusher = require('pusher-js');

// ver si es http o https
const isSecure = window.location.protocol == 'https:'

if( process.env.MIX_DEV_WITHOUT_SOCKETS != 'true' ) {
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: process.env.MIX_PUSHER_APP_KEY,
        cluster: process.env.MIX_PUSHER_APP_CLUSTER,
        wsHost: window.location.hostname,
        wsPort: isSecure? 443: 6001,
        // wsPort: 443,
        //wssPort: 6001,
        disableStats: true,
        encrypted: false,
        enabledTransports: ['ws','wss'],
    });
}else {
    console.warn('sockets desactivados!')
}
