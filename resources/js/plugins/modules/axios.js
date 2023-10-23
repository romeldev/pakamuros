/**
 * We'll load the axios HTTP library which allows us to easily issue requests
 * to our Laravel back-end. This library automatically handles sending the
 * CSRF token as a header based on the value of the "XSRF" token cookie.
 */
window.axios = require('axios');
import store from '@/config/store';

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
window.axios.defaults.withCredentials = true;

let token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
    window.headers_token = {
        'X-CSRF-TOKEN': token.content,
    }
} else {
    console.error('CSRF token not found: https://laravel.com/docs/csrf#csrf-x-csrf-token');
}
console.log(store.getters["GET_USER"]);
if (store.getters["GET_USER"]){
    let userAgent = store.getters["GET_USER_ID"]+'|'+store.getters["GET_USER_FULLNAME"];
    window.axios.defaults.headers.common['X-User-Agent'] = userAgent;
}

export default axios;
