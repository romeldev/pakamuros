import global from '../config/global';
export default {
    install(Vue, options) {
        Vue.prototype.isNull = function (value, strict = false) {
            return value === null || value === undefined || (strict ? value === '' : false);
        }
        Vue.prototype.isNotNull = function (value) {
            return value !== null && value !== undefined;
        }
        Vue.prototype.needle = function (value) {
            if (!value) return new Object();
            return value;
        }
        Vue.prototype.inArray = function (haystack, needle, key = 'value') {
            if (!haystack || !needle) return false;
            return haystack.some(item => item[key] == needle);
        }
        Vue.prototype.extractErrors = function (errors) {
            return (new Form({})).extractErrors(errors)
        }
        Vue.prototype.$global = global;
    }
}
