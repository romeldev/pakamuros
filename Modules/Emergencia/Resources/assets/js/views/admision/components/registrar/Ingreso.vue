<template>
    <v-row>
        <v-col cols="12">
            <v-tabs
                v-model="tab"
                background-color="primary"
                dark
            >
                <v-tab key="paciente">
                    1. Datos del paciente
                </v-tab>
                <v-tab key="ingreso">
                    2. Ingreso
                </v-tab>
            </v-tabs>
            <v-tabs-items v-model="tab">
                <v-tab-item>
                    <v-row class="pt-3">
                        <v-col cols="12">
                            <BuscarPaciente />
                        </v-col>
                        <v-col cols="12">
                            <IngresoPaciente
                                :form="form"
                            />
                        </v-col>
                    </v-row>
                </v-tab-item>

                <v-tab-item>
                        <v-tabs
                            v-model="tab2"
                            background-color="success"
                            dark
                        >
                            <v-tab key="paciente">
                                2.1 Registro
                            </v-tab>
                            <v-tab key="ingreso">
                                2.2 Causas externas morbilidad
                            </v-tab>
                        </v-tabs>
                        <v-tabs-items v-model="tab2">
                            <v-tab-item>
                                <v-row class="pt-3">
                                    <!-- ingreso -->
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
                                </v-row>
                            </v-tab-item>

                            <v-tab-item>
                                <v-row class="pt-3">
                                    <v-col cols="12">
                                        <IngresoCausasExtMorbilidad :form="form"
                                            :causas-externas-morbilidad="meta.causas_externas_morbilidad"
                                        />
                                    </v-col>
                                </v-row>
                            </v-tab-item>
                        </v-tabs-items>
                </v-tab-item>
            </v-tabs-items>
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
import BuscarPaciente from './BuscarPaciente.vue'
import IngresoPaciente from './IngresoPaciente.vue'


export default {

    components: {
        BuscarPaciente,
        IngresoAtencion,
        IngresoFinanciamiento,
        IngresoReferOrigen,
        IngresoDiagnosticos,
        IngresoCausasExtMorbilidad,
        IngresoPaciente,
    },

    data() {
        return {
            tab: 0,
            tab2: 0,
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
                referencia_tipo: null,
                referencia_numero: null,
                referencia_establecimiento_codigo: null,
                referencia_establecimiento_nombre: null,
                referencia_servicio: null,
                referencia_medico_nombre: null,
                referencia_medico_codigo: null,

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

                paciente: {
                    // Datos de la Historia Clinica
                    historia: {
                        nn: false,
                        doc_tipo: null,
                        doc_numero: null,
                        tipo: null,
                        numero: null,
                        fecha_creacion: null,
                    },

                    // Datos del paciente
                    datos: {
                        apellido_paterno: null,
                        apellido_materno: null,
                        primer_nombre: null,
                        segundo_nombre: null,
                        tercer_nombre: null,
                        fecha_nacimiento: null,
                        sexo: null,
                        numero_hijo: null,
                        etnia: null,
                        idioma_materno: null,
                        observaciones: null,
    
                        estado_civil: null,
                        id_paciente: null,
                        grado_instruccion: null,
                        edad: null,
                        edad_unidad: null,
                        telefono: null,
                        procedencia: null,
                        ocupacion: null,
                        email: null,
                        nombre_padre: null,
                    },

                    // Datos de la madre o tutor
                    tutor: {
                        doc_tipo: null,
                        doc_numero: null,
                        apellido_paterno: null,
                        apellido_materno: null,
                        primer_nombre: null,
                        segundo_nombre: null,
                    },

                    // Datos de ubigeo
                    ubigeo: {
                        domicilio: {
                            documento_id: null,
                            provincia_id: null,
                            distrito_id: null,
                            centro_poblado_id: null,
                            pais_id: null,
                            direccion: null,
                        },
                        procedencia: {
                            documento_id: null,
                            provincia_id: null,
                            distrito_id: null,
                            centro_poblado_id: null,
                            pais_id: null,
                        },
                        nacimiento: {
                            documento_id: null,
                            provincia_id: null,
                            distrito_id: null,
                            centro_poblado_id: null,
                            pais_id: null,
                        },
                    }
                }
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
                
                documento_tipos: [],
                historia_tipos: [],
                sexo_tipos: [],
                etnias: [],
                idiomas: [],
                estados_civiles: [],
                instruccion_grados: [],
                procedencia_tipos: [],
                ocupaciones: [],
                edad_tipos: [],
                paises: [],
                departamentos: [],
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