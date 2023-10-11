export default {
    install(Vue, options) {
        Vue.prototype.isNull = function (value) {
            // return value == null;
            if(value==0 || value){
                return false
            }else {
                return true
            }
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
