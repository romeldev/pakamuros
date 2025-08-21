import { map, template } from "lodash"
import Vue, { computed } from "vue"
import { mapState } from "vuex"
const mixin = {

    computed: {

        ...mapState({
            atencionCe: state => state.externa.atencion.atencion,
<<<<<<< HEAD
=======
            atencionTopico: state => state.topico.atencion.atencion,
            atencionReh: state => state.rehabilitacion.atencion.atencion,
>>>>>>> 3a8a8e732b26ebfd8e2b5cba08d57a4586eae2ab
            consultaCe: (state) => state.externa.atencion.consulta,
            triajeCe: (state) => state.externa.atencion.atencion.Triaje,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta == '1',


            atencionEm: state => state.emergencia.atencion.atencion || {},
            altaEm: state => state.emergencia.atencion.alta,
            evolucionesEm: state => state.emergencia.atencion.evoluciones || [],

            atencionTopico: state => state.topico.atencion.atencion,
            atencionProc: state => state.procedimiento.orden.atencion,
            ordenProc: state => state.procedimiento.orden.orden,

        }),

        ateCeEditable() {
            return this.validarAteCeEditable(this.atencionCe)
        },

        ateTopicoEditable() {
            return this.validarAteCeEditable(this.atencionTopico)
        },

        ateProcEditable() {
            return this.validarAteProcEditable(this.ordenProc)
        },
        ateRehEditable() {

            const atencion = this.atencionReh

            // Validar si la fecha de atencion es la fecha actual
            const esDiaAtencion = this.atencionFechaExacta ? this.$moment().format('YYYY-MM-DD') == this.$moment(atencion.FechaHoraIngreso).format('YYYY-MM-DD') : true

            // Validar si el usuario es el medico de la atencion
            const esMedicoAtencion = this.$user().IdMedico == atencion.IdMedicoIngreso

            // Validar que el fua sea editable (Abierto y Observado)
            const fuaEditable = atencion.IdFua ? [1, 5].includes(atencion.IdEstadoFua) : true

            // Validar que la atencion no tenga egreso
            const atencionSinEgreso = !atencion.Egreso?.FechaHoraEgreso

            return esDiaAtencion && esMedicoAtencion && fuaEditable && atencionSinEgreso
        },

        pacienteEsGestante() {
            return this.triajeCe.CondicionMaterna == 1
        },

        ateEmTieneAlta() {
            return !!this.altaEm?.Fecha
        },

        evoEmEditable() {

            const ultimaEvolucion = this.evolucionesEm[0] || null
            const IdUltimaEvolucion = ultimaEvolucion?.IdEvolucion ?? null


            const IdEvolucion = this.$route.params.IdEvolucion ?? null
            const evolucion = IdEvolucion ? this.evolucionesEm.find(x => x.IdEvolucion == IdEvolucion) : null
            const IdMedicoEvolucion = evolucion?.IdMedico ?? null

            const IdMedicoUsuario = this.$user().IdMedico

            const TieneAlta = this.ateEmTieneAlta

            const params = {
                TieneAlta,
                IdEvolucion,
                IdMedicoEvolucion,
                IdMedicoUsuario,
                IdUltimaEvolucion,
            }
            //console.log('evoEditable', params)

            if (TieneAlta) {
                return false
            } else {
                return IdEvolucion == IdUltimaEvolucion && IdMedicoEvolucion == IdMedicoUsuario
            }
        }
    },

    methods: {

        validarAteCeEditable(atencionState){

            const atencion = atencionState

            // Validar si la fecha de atencion es la fecha actual
            const esDiaAtencion = this.atencionFechaExacta ? this.$moment().format('YYYY-MM-DD') == this.$moment(atencion.FechaHoraIngreso).format('YYYY-MM-DD') : true

            // Validar si el usuario es el medico de la atencion
            const esMedicoAtencion = this.$user().IdMedico == atencion.IdMedicoIngreso

            // Validar que el fua sea editable (Abierto y Observado)
            const fuaEditable = atencion.IdFua ? [1, 5].includes(atencion.IdEstadoFua) : true

            // Validar que la atencion no tenga egreso
            const atencionSinEgreso = !atencion.Egreso?.FechaHoraEgreso            

            return esDiaAtencion && esMedicoAtencion && fuaEditable && atencionSinEgreso            

        },

        validarAteProcEditable(ordenState){

            const orden = ordenState

            // Validar si la fecha de atencion es la fecha actual
            const esDiaAtencion = this.atencionFechaExacta ? this.$moment().format('YYYY-MM-DD') == this.$moment(orden.FechaRegistro).format('YYYY-MM-DD') : true

            // Validar si el usuario es el medico de la atencion
            const esMedicoAtencion = this.$user().IdMedico == orden.IdMedicoAtiende

             // Validar que el fua sea editable (Abierto y Observado)
            const fuaEditable = orden.IdTipoServicio == 1 ? (orden.Atencion.IdFua ? [1, 5].includes(orden.Atencion.IdEstadoFua) : true ) : true

            // Validar que la atencion no tenga egreso
            const atencionSinEgreso = !orden?.Egreso.TieneEgreso
            
            return esDiaAtencion && esMedicoAtencion && fuaEditable && atencionSinEgreso            

        },


        $showDoc(id) {
            window.open(`/firma/docs/${id}`, '_blank')
        },


        $hasRol(value) {
            //verficar si value es un numero entero
            if (Number.isInteger(value)) {
                return this.$store.getters['GET_ROLES'].map(x => x.IdRol).includes(value)
            } else {
                return this.$store.getters['GET_ROLES'].map(x => x.Nombre).includes(value)
            }
        },

        $canItem(clave, accion) {
            const permisos = this.$store.getters['GET_ITEMS']
            var success = false;


            for (var i = 0; i < permisos.length; i++) {
                const permiso = permisos[i]
                // console.log({
                //     clave: clave,
                //     accion: accion,
                //     activado: permiso[accion]
                // })

                if (permiso.ClaveItem === clave && (accion && permiso[accion] == true)) {
                    success = true;
                    break;
                }
            }
            return success;
        },

        $beforeDate(value) {
            let fechaAnterior = this.$moment()
            let fechaLimite = this.$moment(value)
            let diff = fechaLimite.diff(fechaAnterior, 'minutes')
            // console.log('diff', diff)
            return diff >= 0
        },


        $user() {
            return this.$store.getters['GET_USER']
        },

        $saludar(value) {
            console.log('hola ' + value)
        },

        $datediff(fecha1, fecha2 = null, format = 'days') {
            if (fecha2 == null) {
                fecha2 = this.$moment()
            }
            return this.$moment(fecha2).diff(fecha1, format)
        },

        $isIcon(value) {
            let parts = value.split('-');
            if (parts.length && parts[0] == 'mdi') {
                return true;
            } else {
                return false;
            }
        },

        $isImgIcon(value) {
            let parts = value.split('-');
            if (parts.length && parts[0] == 'img') {
                return true;
            } else {
                return false;
            }
        },

        $imgIcon(value) {
            let parts = value.split('-');
            if (parts.length > 1) parts.shift();
            return `/img/icon/${parts.join('-')}.png`
        },

        $gifIcon(value) {
            let parts = value.split('-');
            if (parts.length > 1) parts.shift();
            return `/img/icon/${parts.join('-')}.gif`
        },

        async $play(value = 'default') {
            return new Promise((resolve, reject) => {
                var audio = new Audio(`/media/sounds/${value}.mp3`)

                audio.addEventListener('ended', () => {
                    resolve();
                });
                audio.play().catch(error => {
                    reject(error);
                });
            });
        },


        loadQueryFilter(filters, overwrite = false) {
            let query = { ...this.$route.query }.formatQuery();
            if (overwrite) {
                filters = { ...filters, ...query };
            } else {
                /**CHECK IF IS INSTANCE OF FORM */
                if (filters.hasOwnProperty('originalData')) {
                    filters.fillMatch(query);
                } else {
                    filters.fillMatch(query);
                }
            }
            return filters;
        },

        saveQueryFilter(filters) {
            let beforeQuery = { ...this.$route.query }.toQuery();
            let newQuery = filters.toQuery();
            if (!beforeQuery.matchQuery(newQuery)) {
                this.$router.replace({
                    name: this.$route.name,
                    query: newQuery.toObject()
                })
            }
        },

        async $fetchCommon(url, _service, params = {}) {
            let service = _service;
            let _params = Object.assign({}, params);
            if (typeof _service === 'object') {
                service = _service.service;
                // _params = _service.params;
                Object.assign(_params, _service.params);
            }
            return new Promise((resolve, reject) => {
                axios.get(url, { params: { service: service, ..._params } })
                    .then((response) => {
                        resolve(response);
                    })
                    .catch((error) => {
                        fallback(error);
                        reject(error);
                    });
            });
        },


    }
}

Vue.mixin(mixin)
