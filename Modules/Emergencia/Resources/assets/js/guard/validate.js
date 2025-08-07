import Vue from "vue";
import store from "../store/atencion";

const validaEsRecibido = (to, from, next) => {
    const estanciaActual = store.state.estanciaActual;
    const cuentaAnulada = store.state.atencion.IdEstadoCuenta == 9
    if (estanciaActual?.Recibido && !cuentaAnulada) {
        next();
    } else {
        const message = cuentaAnulada
            ? 'La Cuenta tiene estado "ANULADO"'
            : 'El Paciente todavía no ha sido recibido en el servicio'
        
        next({ name: "emer.atenciones" });
        setTimeout(() => {
            Vue.prototype.$toastr.Add({
                type: "info",
                msg: message,
                timeout: 4000,
                position: "toast-bottom-right",
                preventDuplicates: true,
            });
        }, 0);
    }
};

export { validaEsRecibido }
