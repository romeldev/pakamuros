export default {
    install(Vue, options) {
        Vue.prototype.isNull = function (value) {
            return value == null;
        }
        Vue.prototype.needle = function (value) {
            console.log(value);
            if (!value) return new Object();
            return value;
        }
    }
}
