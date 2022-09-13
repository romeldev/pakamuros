<template>
    <v-row>
        <v-col cols="6">
            <IngresoAtencion :form="form"
                :servicio-tipos="meta.servicio_tipos"
                :origen-tipos="meta.origen_tipos"
                :gravedad-opciones="meta.gravedad_opciones"
            />
        </v-col>
        <v-col cols="6">
            <v-row>
                <v-col cols="12">
                    <IngresoFinanciamiento
                        :form="form"
                        :fuentes-financiamiento="meta.fuentes_financiamiento"
                    />
                </v-col>
                <v-col cols="12">
                    <IngresoReferOrigen
                        :form="form"
                        :referencia-tipos="meta.referencia_tipos"
                        :referencia-servicios="meta.referencia_servicios"
                    />
                </v-col>
            </v-row>
        </v-col>

        <v-col cols="12">
            <IngresoDiagnosticos :form="form"/>
        </v-col>

        <v-col cols="12">
            <IngresoCausasExtMorbilidad :form="form"/>
        </v-col>

        <v-col cols="12">
            footer
        </v-col>
    </v-row>
</template>

<script>
import IngresoAtencion from './IngresoAtencion.vue'
import IngresoFinanciamiento from './IngresoFinanciamiento.vue'
import IngresoReferOrigen from './IngresoReferOrigen.vue'
import IngresoDiagnosticos from './IngresoDiagnosticos.vue'
import IngresoCausasExtMorbilidad from './IngresoCausasExtMorbilidad.vue'

export default {

    components: {
        IngresoAtencion,
        IngresoFinanciamiento,
        IngresoReferOrigen,
        IngresoDiagnosticos,
        IngresoCausasExtMorbilidad,
    },

    data() {
        return {
            loadingMeta: false,

            form: new Form({
                tipo_servicio: '2',
                origen: null,
                ingreso_servicio_nombre: null,
                ingreso_servicio_id: null,
                ingreso_fecha: null,
                ingreso_hora: null,
                gravedad: "1",
                ingreso_medico_nombre: null,
                ingreso_medico_id: null,
                edad: null,
                edad_medida: null,
                recien_nacido: false,
                como_llego: 'Caminando',
                tipo_atencion: 'Emergencia',
                estado: 'Despierto',

                // financiamiento
                fuente_financiamiento: null,
                producto_plan: null,
                codigo_prestacion_sis: null,
                numero_afiliacion_sis: null,

                // Referencia Origen
                tipo_referencia: null,
                numero_referencia: null,
                establecimiento_referencia_id: null,
                establecimiento_referencia_nombre: null,
                servicio_referencia: null,
                medico_referencia: null,

                // Diagnosticos
                diagnosticos: [],

                // footer
                acompanante_nombre: null,
                acompanante_dni: null,
                numero_cuenta: null,
                numero_orden_pago: null,
                numero_emergencia: null,

                // Causas externas de morvilidad
                causa_externa_morbilidad: null,
                lugar_evento: null,
                tipo_evento: null,
                seguridad: null,
                relacion_agresor_victima: null,
                clase_accidente: null,
                tipo_vehiculo: null,
                tipo_transporte: null,
                ubicacion_lesionado: null,
                posicion_lesionado_alab: null,
                grupo_ocupacional_alab: null,
                tipo_agente_agan: null,
            }),

            meta: {
                servicio_tipos: [],
                origen_tipos: [],
                fuentes_financiamiento: [],
                products_planes: [],
                gravedad_opciones: [],
                referencia_tipos: [],
                referencia_servicios: [],
                causas_externas_morbilidad: [],
            }
        }
    },

    mounted() {
        this.getMeta()
    },

    methods: {
        async getMeta() {
            try {
                this.loadingMeta = true
                const {data} = await axios.get('/emergencia/common?service=getMetaAdmisionRegistro')
                this.meta = data
            } catch (error) {
                console.warn(error.message)
            } finally {
                this.loadingMeta = false
            }
        }
    }
}
</script>

<style>

</style>