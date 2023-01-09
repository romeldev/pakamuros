<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }} {{ form.IdTriaje? 'N°'+form.IdTriaje: '' }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="4">
                        <v-row>
                            <v-col cols="12">
                                <InfoPaciente :pre-admision="ingreso" :loading="loading" />
                            </v-col>
                            <v-col cols="12">
                                <InfoSignosVitales ref="InfoSignosVitales" :pre-admision="ingreso"/>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col  cols="12" sm="8">
                        <v-row>
                            <!-- INFO -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-text>
                                        <v-row>
                                            <!-- IdEmpleado -->
                                            <v-col cols="12" sm="6">
                                                <v-autocomplete dense
                                                    :items="medicos"
                                                    label="Profesional de la Salud"
                                                    v-model="form.IdEmpleado"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdEmpleado')"
                                                    :error-messages="form.errors.get('IdEmpleado')"
                                                    :loading="loadingMedicos"
                                                ></v-autocomplete>
                                            </v-col>

                                            <!-- TipoAtencion -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense
                                                    :items="meta.tiposAtencion"
                                                    label="Atencion"
                                                    v-model="form.TipoAtencion"
                                                    hide-details="auto"
                                                    :error="form.errors.has('TipoAtencion')"
                                                    :error-messages="form.errors.get('TipoAtencion')"
                                                    @change="changeTipoAtencion"
                                                ></v-select>
                                            </v-col>

                                            <!-- IdServicio -->
                                            <v-col cols="12" v-show="seDerivaAServicio">
                                                <v-select dense
                                                    :items="meta.servicios"
                                                    :label="`Enviar a Servicio`"
                                                    v-model="form.IdServicio"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdServicio')"
                                                    :error-messages="form.errors.get('IdServicio')"
                                                    @change="changeServicio"
                                                ></v-select>
                                            </v-col>

                                            <!-- IdCama -->
                                            <v-col cols="12" v-show="servicioRequiereCama">
                                                <v-select dense
                                                    :items="camas"
                                                    label="Cama"
                                                    v-model="form.IdCama"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdCama')"
                                                    :error-messages="form.errors.get('IdCama')"
                                                    :loading="loadingCamas"
                                                ></v-select>
                                            </v-col>

                                            <!-- IdTipoGravedad -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense
                                                    :items="meta.gravedades"
                                                    label="Gravedad"
                                                    v-model="form.IdTipoGravedad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdTipoGravedad')"
                                                    :error-messages="form.errors.get('IdTipoGravedad')"
                                                ></v-select>
                                            </v-col>

                                            <!-- IdCausaExternaMorbilidad -->
                                            <v-col cols="12" sm="6">
                                                <v-select dense
                                                    :items="meta.causasEM"
                                                    label="Causa de Morbilidad"
                                                    v-model="form.IdCausaExternaMorbilidad"
                                                    hide-details="auto"
                                                    :error="form.errors.has('IdCausaExternaMorbilidad')"
                                                    :error-messages="form.errors.get('IdCausaExternaMorbilidad')"
                                                ></v-select>
                                            </v-col>

                                            <!-- MotivoConsulta -->
                                            <v-col cols="12">
                                                <v-textarea dense rows="3" outlined
                                                    label="Motivo de Consulta"
                                                    v-model="form.MotivoConsulta"
                                                    hide-details="auto"
                                                    :error="form.errors.has('MotivoConsulta')"
                                                    :error-messages="form.errors.get('MotivoConsulta')"
                                                    background-color="amber lighten-4"
                                                ></v-textarea>
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <!-- TRIAJE y ANAMNESIS -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-tabs v-model="tab" background-color="info" dark>
                                        <v-tab href="#tab-diagnosticos">
                                            <v-icon color="error" left small v-if="hasErrorDiagnosticos">mdi-alert</v-icon>
                                            Diagnosticos
                                        </v-tab>
                                    </v-tabs>

                                    <v-tabs-items v-model="tab">
                                        <v-tab-item value="tab-diagnosticos">
                                            <Diagnosticos
                                                :form="form"
                                                :subclasificacionesDx="meta.subclasificacionesDx"
                                            />
                                        </v-tab-item>
                                    </v-tabs-items>
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>

            </v-card-text>
            <v-card-actions>
                <v-btn color="info" text
                    v-if="tieneTriaje"
                    @click="generateFicha(ingreso.IdTriaje, '76mm')"
                >
                    <v-icon left>mdi-printer</v-icon>
                    Ficha
                </v-btn>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Guardar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
        <BuscarDiagnostico ref="BuscarDiagnostico" @click:select="handleBuscarDiagnostico" />

        <Alert ref="Alert"
            @click:accept="handleAlert"
            icon="mdi-printer"
            title="Triaje"
            message="¿Desea imprimer la ficha del Triaje?"
            close-on-action
        />
    </v-dialog>
</template>

<script>
import Diagnosticos from './Diagnosticos.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoSignosVitales from './InfoSignosVitales.vue'


export default {

    props: {
        IdTipoServicio: { type: Number },
    },

    components: {
        Diagnosticos,
        InfoPaciente,
        InfoSignosVitales,
    },

    data() {
        return {
            icon: 'mdi-stethoscope',
            title: 'TRIAJE',
            dialog: false,
            saving: false,
            loading: false,
            tab: 'tab-diagnosticos',

            form: new Form({
                IdTriaje: null,
                IdIngreso: null,
                IdEmpleado: null,
                TipoAtencion: 1, //1. CONSULTA RAPIDA
                IdServicio: null, // Envio a servicio
                IdCama: null,
                IdTipoGravedad: null,
                IdCausaExternaMorbilidad: null,
                MotivoConsulta: null,
                diagnosticos: [],
            }),

            ingreso: {},

            meta: {
                causasEM: [],
                gravedades: [],
                origenes: [],
                servicios: [],
                subclasificacionesDx: [],
                tiposAtencion: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            camas: [],
            loadingCamas: false,

            index: null,
            action: null,

            medicos: [],
            loadingMedicos: false,
        }
    },

    mounted() {
        // this.openForm('create')
    },

    computed: {


        loadingForm() {
            return ( this.loadingMeta || this.loading);
        },

        seDerivaAServicio() {
            return this.form.TipoAtencion == 2
        },

        hasErrorDiagnosticos() {
            const errors = this.form.errors.errors
            const fields = ['diagnosticos']
            const hasError =  Object.keys(errors).some(e => fields.includes(e))
            if(hasError) return true
            return Object.keys(errors).filter( error => error.includes('diagnosticos.')).length > 0
        },

        servicioRequiereCama() {
            if(!this.form.IdServicio) return false
            const servicio = this.meta.servicios.find(x => x.value== this.form.IdServicio)
            if(!servicio) return false
            return servicio.EsObservacionEmergencia
        },

        tieneTriaje() {
            return this.form.diagnosticos.length>0
        }
    },

    methods: {
        handleAlert({payload}) {
            // console.log('handleAlert', payload)
            this.generateFicha(payload.IdTriaje, '76mm')
        },

        generateFicha(IdTriaje, format="pdf") {
            const url = `/emergencia/triajes/${IdTriaje}/ficha?format=${format}`
            window.open(url,'_blank');
        },

        async changeServicioTriaje () {
            this.form.IdEmpleado = null
            await this.getMedicosPorServicio(this.form.IdServicioTriaje)

            //settear medico autenticado
            const IdEmpleadoMedico = this.$store.getters.GET_USER_ID
            const foundEmpleadoMedico = this.medicos.find(x => x.value==IdEmpleadoMedico)
            if( foundEmpleadoMedico) {
                this.form.IdEmpleado = IdEmpleadoMedico
            }
        },

        openConsultaFiliacion() {
            this.$refs.ConsultaFiliacion.openForm()
        },

        changeTipoAtencion() {
            this.form.IdServicio = null
            this.changeServicio()
        },

        changeServicio() {
            this.form.IdCama = null
            this.camas = []
            if(this.servicioRequiereCama){
                this.getCamasPorServicio()
            }
        },

        openBuscarDiagnostico() {
            this.$refs.BuscarDiagnostico.openForm()
        },

        handleBuscarDiagnostico(data){
            console.log('handleBuscarDiagnostico', data)
            this.form.IdDiagnosticoIngreso = data.IdDiagnostico
            this.form.DiagnosticoIngreso = data.CodigoCIE10+' - '+data.Descripcion
            this.$refs.BuscarDiagnostico.closeForm()
        },

        async openForm({action='create', item=null, index=null, ingreso}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            this.ingreso = JSON.parse(JSON.stringify(ingreso))

            this.$nextTick(() => {
                this.$refs.InfoSignosVitales.getData(this.ingreso.IdSigno)
            })

            await this.getMedicosPorServicio(ingreso.IdServicioTriaje)

            if(action!='create'){
                this.loading = true
                const {data} = await this.form.get(`/emergencia/triajes/${ingreso.IdTriaje}`)
                this.loading = false
                this.form.fill(data.data)

                if(this.servicioRequiereCama){
                    this.getCamasPorServicio()
                }

            }else {
                this.form.IdIngreso = ingreso.IdIngreso
            }

            this.autoSelectMedico()
        },

        autoSelectMedico() {
            // seleccionar medico en automatico
            const IdEmpleadoMedico = this.$store.getters.GET_USER_ID
            const foundEmpleadoMedico = this.medicos.find(x => x.value==IdEmpleadoMedico)
            if( foundEmpleadoMedico) {
                this.form.IdEmpleado = IdEmpleadoMedico
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/triajes`: `/emergencia/triajes/${this.form.IdTriaje}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Triaje Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                    // this.$refs.Alert.open({ payload: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Triaje Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                    this.$refs.Alert.open({ payload: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Triaje Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                this.medicosIngreso = []

                const params = {
                    service: 'getMetaTriajeForm',
                    IdTipoServicio: this.IdTipoServicio,
                    IdServicioIngreso: this.IdServicioIngreso,
                    IdClasificacionDx: 2,
                }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data

                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async getCamasPorServicio() {
            try {
                this.loadingCamas = true
                const data = await this.$store.dispatch('repo/main/camasPorServicio', {
                    IdServicio: this.form.IdServicio
                })

                this.camas = data.map( x => {
                    const disabled = x.IdPaciente==this.form.IdPaciente? false: (x.IdEstadoCama!=1)
                    const paciente = disabled? [x.ApellidoPaterno, x.ApellidoMaterno, x.PrimerNombre].join(" "): ""
                    return {
                        ...x,
                        value: x.IdCama,
                        text: x.Codigo+( paciente? ' - '+paciente: ''),
                        // disabled: disabled
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingCamas = false
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get('/emergencia/triajes', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getMedicosPorServicio(IdServicio) {
            try {
                this.loadingMedicos = true
                this.medicos = []
                const items = await this.$store.dispatch('repo/main/medicosPorServicio', {IdServicio})
                this.medicos = items.map( x => {
                    return {
                        value: x.IdEmpleado,
                        text: x.Empleado
                    }
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al cargar los medicos del servicio')
            } finally {
                this.loadingMedicos = false
            }
        },

        // deprecated
        async getValoresNormales() {
            try {
                this.loadingValoresNormales = true
                const params = {
                    IdTipoSexo: this.form.IdTipoSexo,
                    IdTipoEdad: this.form.IdTipoEdad,
                    Edad: this.form.Edad,
                }
                const {data} = await axios.get('/emergencia/triajes/valores/normales', {params})
                this.valoresNormales = data.data
                this.valoresNormalesAll = data.data2
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo obtener los valores normales')
            } finally {
                this.loadingValoresNormales = false
            }
        },
    }
}
</script>

<style>

</style>
