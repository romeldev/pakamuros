<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="900"
    >
        <v-card>
            <v-card-title class="px-0">
                <v-row no-gutters>
                    <v-col cols="12" class="px-3 d-flex">
                        <v-icon left v-if="icon">{{icon}}</v-icon>
                        {{ title }}
                        <v-spacer></v-spacer>
                        <v-btn @click="closeForm()" icon>
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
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
                    </v-col>
                </v-row>
            </v-card-title>

            <v-card-text class="px-0">
                <v-row no-gutters>
                    <v-col cols="12">
                        
                        <v-tabs-items v-model="tab">
                            <v-tab-item>
                                <v-row class="pt-3">
                                    <v-col cols="12">
                                        <BuscarPaciente />

                                        <v-checkbox
                                            v-model="form.PacienteNuevo"
                                            label="Paciente Nuevo"
                                            hide-details="auto"
                                            :error="this.form.errors.has('PacienteNuevo')"
                                            :error-messages="this.form.errors.get('PacienteNuevo')"
                                        ></v-checkbox>

                                    </v-col>
                                    <v-col cols="12">
                                        <IngresoPaciente
                                            :form="form"
                                            :documento-tipos="meta.documento_tipos"
                                            :historia-tipos="meta.historia_tipos"
                                            :sexo-tipos="meta.sexo_tipos"
                                            :etnias="meta.etnias"
                                            :idiomas="meta.idiomas"
                                            :estadosCiviles="meta.estados_civiles"
                                            :instruccionGrados="meta.instruccion_grados"
                                            :procedenciaTipos="meta.procedencia_tipos"
                                            :ocupaciones="meta.ocupaciones"
                                            :paises="meta.paises"
                                            :departamentos="meta.departamentos"
                                        />
                                    </v-col>
                                </v-row>
                            </v-tab-item>

                            <v-tab-item>
                                <v-tabs
                                    v-model="tab2"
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
                                            <v-col cols="6">
                                                <IngresoRegistro :form="form"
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
                                                <IngresoCausasEM :form="form"
                                                    :causas-externas-morbilidad="meta.causas_externas_morbilidad"
                                                    :servicio-tipo-id="servicioTipoId"
                                                />
                                            </v-col>
                                        </v-row>
                                    </v-tab-item>
                                </v-tabs-items>
                            </v-tab-item>
                            
                        </v-tabs-items>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn color="primary" @click="onRegister()">Registrar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import IngresoRegistro from './IngresoRegistro.vue'
import IngresoFinanciamiento from './IngresoFinanciamiento.vue'
import IngresoReferOrigen from './IngresoReferOrigen.vue'
import IngresoDiagnosticos from './IngresoDiagnosticos.vue'
import IngresoCausasEM from './IngresoCausasEM.vue'
import BuscarPaciente from './BuscarPaciente.vue'
import IngresoPaciente from './IngresoPaciente.vue'


export default {

    components: {
        BuscarPaciente,
        IngresoRegistro,
        IngresoFinanciamiento,
        IngresoReferOrigen,
        IngresoDiagnosticos,
        IngresoCausasEM,
        IngresoPaciente,
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'Agregar Admision de Emergencia',
            dialog: true,

            tab: 0,
            tab2: 0,
            loadingMeta: false,
            saving: false,
            servicioTipoId: '2',

            form: new Form({
                PacienteNuevo: false,

                registro: {
                    IdTipoServicio: '2',
                    IdOrigenAtencion: null,
                    NombreServicioIngreso: null,
                    CodigoServicioIngreso: null,
                    IdServicioIngreso: null,
                    FechaIngreso: this.$moment().format('YYYY-MM-DD'),
                    HoraIngreso: this.$moment().format('HH:mm'),
                    IdTipoGravedad: "1",
                    NombreMedicoIngreso: null,
                    CodigoMedicoIngreso: null,
                    IdMedicoIngreso: null,
                    Edad: null,
                    IdTipoEdad: null,
                    RecienNacido: false,
                    ComoLLego: 'Caminando',
                    tipo_atencion: 'Emergencia',
                    EstadoLLego: 'Despierto',

                    IdCamaIngreso: null,
                    CodigoCamaIngreso: null,
                },

                // financiamiento
                financiamiento: {
                    IdFuenteFinanciamiento: null,
                    IdFormaPago: null,
                    codigo_prestacion_sis: null,
                    numero_afiliacion_sis: null,
                },

                // Referencia Origen
                referencia: {
                    IdTipoReferencia: null,
                    NroReferencia: null,
                    CodigoEstablecimientoReferencia: null,
                    NombreEstablecimientoReferencia: null,
                    IdEstablecimientoReferencia: null,
                    IdServicioReferencia: null,
                    NombreMedicoReferencia: null,
                    CodigoMedicoReferencia: null,
                },

                // Diagnosticos
                diagnosticos: [],

                // footer
                acompanante_nombre: null,
                acompanante_dni: null,
                numero_cuenta: null,
                numero_orden_pago: null,
                numero_emergencia: null,

                // Causas externas de morvilidad
                causas: {
                    IdCausaExternaMorbilidad: null,
                    IdLugarEvento: null,
                    IdTipoEvento: null,
                    IdSeguridad: null,
                    IdRelacionAgresorVictima: null,
                    IdClaseAccidente: null,
                    IdTipoVehiculo: null,
                    IdTipoTransporte: null,
                    IdUbicacionLesionado: null,
                    IdPosicionLesionadoALAB: null,
                    IdGrupoOcupacionalALAB: null,
                    IdTipoAgenteAGAN: null,
                },

                paciente: {
                    // Datos de la Historia Clinica
                    historia: {
                        nn: false,
                        IdDocIdentidad: '1',
                        NroDocumento: null,
                        IdTipoNumeracion: '1',
                        NroHistoriaClinica: null,
                        FechaCreacion: this.$moment().format('YYYY-MM-DD'),
                    },

                    // Datos del paciente
                    datos: {
                        IdPaciente: null,
                        ApellidoPaterno: null,
                        ApellidoMaterno: null,
                        PrimerNombre: null,
                        SegundoNombre: null,
                        TercerNombre: null,
                        FechaNacimiento: null,
                        HoraNacimiento: null,
                        IdTipoSexo: null,
                        NroOrdenHijo: null,
                        IdEtnia: '80',
                        IdIdioma: null,
                        Observaciones: null,
                        IdEstadoCivil: null,
                        IdGradoInstruccion: null,
                        Edad: null,
                        IdTipoEdad: null,
                        Telefono: null,
                        IdProcedencia: null,
                        IdTipoOcupacion: null,
                        Email: null,
                        NombrePadre: null,
                    },

                    // Datos de la madre o tutor
                    tutor: {
                        TutorTipoDocumento: '1',
                        TutorDocumento: null,
                        TutorApellidoPaterno: null,
                        TutorApellidoMaterno: null,
                        TutorPrimerNombre: null,
                        TutorSegundoNombre: null,
                    },

                    // Datos de ubigeo
                    ubigeo: {
                        // domicilio
                        IdDepartamentoDomicilio: '6',
                        IdProvinciaDomicilio: null,
                        IdDistritoDomicilio: null,
                        IdCentroPobladoDomicilio: null,
                        IdPaisDomicilio: '166',
                        DireccionDomicilio: null,
                        // IdProcedencia
                        IdDepartamentoProcedencia: '6',
                        IdProvinciaProcedencia: null,
                        IdDistritoProcedencia: null,
                        IdCentroPobladoProcedencia: null,
                        IdPaisProcedencia: '166',
                        // nacimiento
                        IdDepartamentoNacimiento: '6',
                        IdProvinciaNacimiento: null,
                        IdDistritoNacimiento: null,
                        IdCentroPobladoNacimiento: null,
                        IdPaisNacimiento: '166',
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
        openForm() {

        },

        closeForm() {

        },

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
        },

        async onRegister() {
            try {
                this.saving = true
                const {data} = await this.form.post('/emergencia/admision/registrar')

            } catch (error) {

                if(error.response && error.response.status==422) {
                    const errors = error.response.data.errors
                    const messages = Object.keys(errors).map(key => errors[key])
                    const messageError = messages.join("<br>")
                    this.$toast('error', messageError)
                }

                if(!error.response && (error.reponse && error.response.status!=422) ) {
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>