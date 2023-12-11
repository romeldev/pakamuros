export default {
    install(Vue, options) {
        Vue.prototype.isNull = function (value) {
            return value === null || value === undefined;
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
    }
}
