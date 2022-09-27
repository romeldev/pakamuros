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
                                        <IngresoPaciente
                                            :form="form"
                                            :edad-tipos="meta.edad_tipos"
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
                                        <v-row class="pt-3 mx-3">
                                            <v-col cols="6">
                                                <IngresoRegistro :form="form"
                                                    :servicio-tipos="meta.servicio_tipos"
                                                    :origen-tipos="meta.origen_tipos"
                                                    :gravedad-opciones="meta.gravedad_opciones"
                                                    :edad-tipos="meta.edad_tipos"
                                                    @changeOrigen="$refs.ingresoReferOrigen.handleChangeOrigen($event)"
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
                                                            ref="ingresoReferOrigen"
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
import IngresoPaciente from './IngresoPaciente.vue'
import { parse } from 'path'

export default {

    components: {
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

                //variables de control
                miOpcion: '1', //1: sghAgregar, 2:sghModificar
                PacienteNuevo: false,
                IdCuentaAtencion: null,
                IdAtencion: null,
                IdAtencionEmergencia: null,

                DiagnosticosIngreso: [],

                //atencion datos adicionales
                NombreAcompaniante: null,

                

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
                    ComoLLego: 1, // Caminando
                    tipo_atencion: 'Emergencia',
                    EstadoLLego: 1, // Despierto

                    IdCamaIngreso: null,
                    CodigoCamaIngreso: null,


                    //variables de control de proceso
                    IdEspecialidad: null,
                    IdProductoServicio: null,
                },

                // financiamiento
                financiamiento: {
                    IdFuenteFinanciamiento: null,
                    IdFormaPago: null,
                    CodigoPrestacion: null,
                    numero_afiliacion_sis: null,


                    IdSiasis: null,
                    CodigoEstablAdscripcion: null,
                },

                // Referencia Origen
                referencia: {
                    IdTipoReferenciaOrigen: null,
                    NroReferenciaOrigen: null,
                    CodigoEstablecimientoOrigen: null,
                    NombreEstablecimientoOrigen: null,
                    IdEstablecimientoOrigen: null,
                    IdServicioReferencia: null,
                    NombreMedicoReferencia: null,
                    CodigoMedicoReferencia: null,
                },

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
                        IdIdioma: '101',
                        Observaciones: null,
                        IdEstadoCivil: null,
                        IdGradoInstruccion: null,
                        Telefono: null,
                        IdProcedencia: null,
                        IdTipoOcupacion: null,
                        Email: null,
                        NombrePadre: null,

                        Edad: null,
                        IdTipoEdad: null,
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
            },
        }
    },

    mounted() {
        this.getMeta()
    },

    methods: {



        openForm() {

        },

        closeForm() {
            this.dialog = false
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
                if(this.calEdadEnAnios() > 130 && !confirm('La edad es mayor a 130 años es correcto?') ) return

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
        },

        calEdadEnAnios() {
            let edadEnDias = this.calEdadEnDias();
            if(edadEnDias>365){
                return parseInt(edadEnDias/ 365);
            }else {
                return 0
            }
        },

        calEdadEnDias() {
            let edadEnDias = 0;
            let fechaNac = this.form.paciente.datos.FechaNacimiento
            if(fechaNac){
                let horaNac = this.form.paciente.datos.HoraNacimiento
                let fechaHoraNac = horaNac? fechaNac+' '+horaNac: fechaNac
                edadEnDias = this.$moment().diff(fechaHoraNac, 'days',false)
            }else if(this.form.paciente.datos.Edad && this.form.paciente.datos.IdTipoEdad){
                let Edad = this.form.paciente.datos.Edad
                let IdTipoEdad = this.form.paciente.datos.IdTipoEdad

                if(IdTipoEdad==1) { //años
                    edadEnDias = Edad * 365
                }else if(IdTipoEdad==2) { //meses
                    edadEnDias = Edad * 30
                }else if(IdTipoEdad==3) { //dias
                    edadEnDias = Edad
                }else if(IdTipoEdad==4) { //horas
                    edadEnDias = 1
                }
            }
            return edadEnDias;
        }
    }
}
</script>

<style>

</style>
