import Vue from "vue";
import store from "../store/atencion";

const validaEsRecibido = (to, from, next) => {
    const estanciaActual = store.state.estanciaActual;
    if (estanciaActual?.Recibido) {
        next();
    } else {
        next({ name: "emer.atenciones" });
        Vue.prototype.$toastr.Add({
            type: "info",
            msg: "El Paciente todavía no ha sido recibido en el servicio",
            timeout: 4000,
            position: "toast-bottom-right",
            preventDuplicates: true,
        });
    }
};

export { validaEsRecibido }
