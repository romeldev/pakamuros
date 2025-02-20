<template>
    <v-dialog v-model="dialog" width="1200" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}

                <span class="ml-3">
                    CUENTA: {{ form.Cuenta }}
                </span>

                <span class="error--text text-caption ml-3 font-weight-bold"
                    v-if="form.errors.has('IdAtencion')"
                >
                    {{ form.errors.get('IdAtencion') }}
                </span>
                <v-chip
                    v-if="this.form.errors.has('message')"
                    class="ma-2"
                    color="orange"
                    text-color="white"
                    small
                >
                    {{ this.form.errors.get('message')}}
                </v-chip>
                
                   
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- <v-col cols="12" md="4"> -->
                    <v-col cols="12">
                        <v-row>
                            <v-col cols="12" sm="3" md="2">
                                <v-text-field dense outlined
                                    label="Cita Minsa"
                                    hide-details="auto"
                                    v-model="form.IdCitaMinsa"
                                    readonly
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" sm="6" md="7">
                                <v-select dense outlined
                                    :items="meta.servicios"
                                    label="Servicio"
                                    v-model="form.IdServicio"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoPrestacion')"
                                    :error-messages="form.errors.get('CodigoPrestacion')"
                                    :loading="loadingCodigosPrestacionales"
                                    :readonly="readonly"
                                ></v-select>
                            </v-col>

                            <v-col cols="12" sm="3" md="3">
                                <v-select dense outlined
                                    :items="meta.hisEstados"
                                    label="ESTADO"
                                    v-model="form.IdEstado"
                                    hide-details="auto"
                                    :error="form.errors.has('IdEstado')"
                                    :error-messages="form.errors.get('IdEstado')"
                                    :readonly="readonly"
                                >
                                    <template #prepend v-if="form.IdFua && form.IdEstado==5">
                                        <!--v-icon @click="openFuaObservaciones()" :color="form.Observaciones.length? 'warning': null">mdi-alert</v-icon-->
                                    </template>

                                    <template v-slot:selection="{ item  }">
                                        <v-chip :color="item.color" small dark>
                                            {{ item.text }}
                                        </v-chip>
                                    </template>
                                </v-select>
                            </v-col>
                        </v-row>
                    </v-col>
                    <!-- tabs -->
                    <v-col cols="12">
                        <v-tabs
                            v-model="tab"
                            background-color="blue-grey"
                            dark
                        >
                            <v-tab>
                                <v-icon left color="error" v-if="errorAtencion">mdi-file-document-remove</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                CABECERA
                            </v-tab>
                            <v-tab>
                                <v-icon left color="error" v-if="hasErrorDetalles('Diagnosticos')">mdi-alert-circle</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                ACTIVIDADES
                            </v-tab>
                            <v-tab>
                                <v-icon left color="error" v-if="hasErrorDetalles('ExamenFisico')">mdi-alert-circle</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                EXÁMEN FÍSICO
                            </v-tab>
                            <!--v-tab>
                                <v-icon left color="error" v-if="errorObservacion">mdi-file-document-remove</v-icon>
                                <v-icon left v-else>mdi-file-outline</v-icon>
                                OBSERVACIÓN
                            </v-tab-->
                        </v-tabs>

                        <v-tabs-items v-model="tab">
                            <v-tab-item>
                                <HisCabecera ref="HisCabecera"
                                    :form="form"
                                    :meta="meta"
                                    :readonly="readonly"
                                />
                            </v-tab-item>

                            <v-tab-item>
                                <HisActividades
                                    :items="form.Actividades"
                                    :form="form"
                                    form-key="Diagnosticos"
                                    :action="action"
                                    :readonly="readonly"
                                />
                            </v-tab-item>

                            <v-tab-item>
                                <HisExamenFisico
                                    :form="form"
                                    form-key="Diagnosticos"
                                    :readonly="readonly"
                                />
                            </v-tab-item>

                            <!--v-tab-item>
                                <HisObservacion
                                    :form="form"
                                    :readonly="readonly"
                                />
                            </v-tab-item-->
                        </v-tabs-items>

                    </v-col>
                    
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'delete'"
                    :disabled="loading"
                >Eliminar</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'edit'"
                    :disabled="loading"
                >Actualizar</v-btn>

                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'create'"
                    :disabled="loading"
                >Guardar</v-btn>

                <v-btn color="error"
                    @click="deleteSend()"
                    :loading="saving"
                    v-if="action === 'delete-send'"
                    :disabled="loading"
                >Eliminar envío a HISMINSA</v-btn>

                <!--v-btn color="primary"
                    @click="deleteSend()"
                    :loading="saving"
                    v-if="action === 'update-send'"
                    :disabled="loading"
                >Modificar envío a HISMINSA</v-btn-->
    
                <!--v-chip label dark
                    color="#00609A"
                    v-if="action === 'preview'"
                >
                    Solo vista previa
                </v-chip-->
            </v-card-actions>
        </v-card>

    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
import HisCabecera from './HisCabecera.vue'
import HisObservacion from './HisObservacion.vue'
import HisActividades from './HisActividades.vue'
import HisExamenFisico from './HisExamenFisico.vue'

export default {
    components: {
        HisCabecera,
        HisActividades,
        HisExamenFisico,
        HisObservacion,
    },

    data() {
        return {
            tab: 0,
            icon: 'mdi-table',
            title: 'HIS',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/his/atenciones-his',

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                Id: null,
                IdCitaMinsa: null,
                IdEstado: null,
                IdAtencion: null,
                IdServicio: null,
                IdMedico: null,
                IdPaciente: null,
                FechaIngreso: null,
                HoraIngreso: null,
                IdTipoServicio: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                PrimerNombre: null,
                SegundoNombre: null,
                FechaNacimiento: null,
                IdTipoDoc: null,
                NroDocumento: null,
                NroArchivo: null,
                IdDistritoProcedencia: null,
                IdCentroPobladoProcedencia: null,
                IdFinanciamiento: null,
                IdEtnia: null,
                Edad: null,
                IdEdad: null,
                IdSexo: null,
                Pc: null,
                Pab: null,
                Peso: null,
                Talla: null,
                Hb: null,
                IdTipoCondicionAlServicio: null,
                IdTipoCondicionALEstab: null,

                NumeroAfiliacion: null,
                EstadoRegistro: null,
                IdUps: null,
                IdEstablecimiento: null,
                FgDiag: null,
                Componente: null,
                FechaUltimaRegla: null,
                IdCondicionGestante: null,
                IdPais: null,
                IdEstablecimientoPaciente: null,
                IdFlag: null,
                Cuenta:null,
                Actividades: [],
                Paciente: {},
                PersonalAtiende: {
                    IdEmpleado: null,
                    Empleado: null,
                    IdSexo: null,
                    NumeroDocumento: null,
                    IdTipoDocumento: null,
                    IdPais: null,
                    IdProfesion: null,
                    IdCondicion: null,
                    FechaNacimiento: null,
                },
                PersonalRegistra: {
                    IdEmpleado: null,
                    Empleado: null,
                    IdSexo: null,
                    NumeroDocumento: null,
                    IdTipoDocumento: null,
                    IdPais: null,
                    IdProfesion: null,
                    IdCondicion: null,
                    FechaNacimiento: null,
                },
                
                Establecimiento: null,
                ItemsDelete: [],

            }),

            meta: {
                servicios: [],
                tiposDocumento: [],
                etnias: [],
                condiciones: [],
                tiposEdad: [],
                financiadores: [],
                tiposSexo: [],
                paises: [],
                condicionesEmpleado: [],
                profesiones: [],
                hisEstados: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            action: 'create',

            loadingCodigosPrestacionales: false,
            codigosPrestacionales: [],
        }
    },
    mounted(){
        this.getMeta()
    },

    computed: {

        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),

        readonly() {
            let estado = this.form.IdEstado == 3 || this.form.IdCitaMinsa
            if(this.action == 'edit'){
                return estado
            }else 
                return ['show', 'delete','delete-actividad'].includes(this.action)
        },

        allErrors() {
            return this.form.errors.all()
        },

        errorAtencion() {
            return false
        },

        errorPreventivos() {
            return false
        },

        errorObservacion() {
            return false
        },

    },

    methods: {
        hasErrorDetalles(key) {
            const regex = new RegExp(`^${key}`);
            return Object.keys(this.allErrors).some( error => regex.test(error));
        },

        openFuaObservaciones() {
            this.$refs.FuaObservaciones.open()
        },

        async open({action, item}){

            this.dialog = true
            this.form.clear()
            this.form.reset()
            this.action=action
            this.tab = 0

            if(!this.loadedMeta) await this.getMeta()
            
            if (this.$refs.HisCabecera) {
                this.$refs.HisCabecera.clearBuscadorMedico()
            } 
            
           

            if(action=='create' || action=='preview'){
                await this.buildItem(item.IdAtencion) //801148
            }else {
                await this.getItem(item.Id)
            }

        },

        close(){
            this.form.clear()
            this.form.reset()
            this.item = null
            this.index = null
            this.dialog = false
            this.codigosPrestacionales = []
        },

        async buildItem(IdAtencion){
            try {
                this.loading = true
                const params = {
                    IdAtencion: IdAtencion

                }
                const {data} = await this.form.get(`/his/build/data`, {params})
                this.fillItem(data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos de la atencion')
            } finally {
                this.loading = false
            }
        },

        async getItem(IdHis) {
            try {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${IdHis}`)
                this.fillItem(data.data)

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos de la atencion')
            } finally {
                this.loading = false
            }
        },

        fillItem(data){
            data.FechaNacimiento = this.$moment(data.FechaNacimiento).format('YYYY-MM-DD')
            data.FechaIngreso = this.$moment(data.FechaIngreso).format('YYYY-MM-DD')
            //data.FechaIngreso = this.$moment(data.FechaIngreso).format('YYYY-MM-DDTHH:mm')
            data.PersonalAtiende.FechaNacimiento = this.$moment(data.PersonalAtiende.FechaNacimiento).format('YYYY-MM-DD')
            data.PersonalRegistra.FechaNacimiento = this.$moment(data.PersonalRegistra.FechaNacimiento).format('YYYY-MM-DD')
            this.form.fill(data)
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.Id}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'His Generado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'His Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    if(data.success){
                        this.$toast('success', data.message)
                        this.$emit('submited', {action: this.action, item: this.form.data() })
                    }
                    
                }
                this.close()
            } catch (error) {

                if(this.form.errors.has('Actividades'))  this.$toast('error', 'No tiene actividades registradas');

                if(error.response && error.response.status == 422){
                    this.$toast('error', 'Existen campos obligatorios')
                    this.errorTab(error.response.data.errors)
                }else {
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },

        async deleteSend(){
            try {
                this.loading = true
                this.loadingMeta = true
                const params = {
                    Id: this.form.Id,
                    IdCitaMinsa: this.form.IdCitaMinsa,
                }
                const {data} = await axios.post(`/his/HISMINSA/delete`, params)
                if(data.codigo == '0000' && data.mensaje==''){
                    this.$toast("success", 'Envío eliminado exitosamente, cita generada:'+data.idCita);
                    this.$emit('submited', {action: 'edit', item: data.His })
                    this.close()
                }else this.$toast("info", data.mensaje);
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
                this.loading = false
            }
        },

        errorTab(validationErrors){
            for (const [field, messages] of Object.entries(validationErrors)) {
                if(field.substring(0,4) == 'Acti'){
                    this.tab = 1
                    return
                }
                if(field.substring(0,8) == 'Personal'){
                    this.tab = 0
                    return
                }
                else{
                    this.tab = 0
                    return
                }
            }
        },

        async getMeta() {
            try {
                this.loading = true
                this.loadingMeta = true
                const params = {
                    service: 'getMetaHisForm',
                }
                const {data} = await axios.get(`/his/common`, {params})
                this.meta = data
                this.meta.servicios = this.servicios
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
                this.loading = false
            }
        },
    }
}
</script>

<style scoped>
    .text-center >>> input {
        text-align: center
    }
</style>
