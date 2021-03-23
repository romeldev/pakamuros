export default {
    install(Vue, options) {
        Vue.prototype.verificarResultadosExamen = function (examen) {
            var _return = false;
            let _pruebas = examen.pruebas;
            _pruebas.forEach(element => {
                if (element.Resultado == "") {
                    element.Resultado = null;
                }
                if (element.Resultado != null) {
                    _return = true;
                }
            });
            return _return;
        }
    }
}
