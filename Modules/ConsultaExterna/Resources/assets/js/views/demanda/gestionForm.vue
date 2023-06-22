<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >

        <v-card>
            <v-card-title>Demanda
                <v-spacer></v-spacer>
                    <v-btn icon @click="closeForm()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- PACIENTE -->
                    <!-- IdDocIdentidad -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="meta.documentosIdentidad"
                            :label="`Tipo Documento ${form.IdDocIdentidad}`"
                            v-model="form.IdDocIdentidad"
                            hide-details="auto"
                            :error="form.errors.has('IdDocIdentidad')"
                            :error-messages="form.errors.get('IdDocIdentidad')"
                            @change="changeDocIdentidad"
                        ></v-select>
                    </v-col>

                    <!-- NroDocumento -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense type="search"
                            label="N° Documento"
                            v-model="form.NroDocumento"
                            hide-details="auto"
                            :error="form.errors.has('NroDocumento')"
                            :error-messages="form.errors.get('NroDocumento')"
                            append-icon="mdi-magnify"
                            @click:append="buscarPersonaReniec()"
                            @search="buscarPersonaReniec()"
                            :readonly="loadingBuscarPaciente"
                            :loading="loadingBuscarPaciente"
                        ></v-text-field>
                    </v-col>

                    <!-- ApellidoPaterno -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            label="A.Paterno"
                            v-model="form.ApellidoPaterno"
                            hide-details="auto"
                            :error="form.errors.has('ApellidoPaterno')"
                            :error-messages="form.errors.get('ApellidoPaterno')"
                        ></v-text-field>
                    </v-col>

                    <!-- ApellidoMaterno -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            label="A.Materno"
                            v-model="form.ApellidoMaterno"
                            hide-details="auto"
                            :error="form.errors.has('ApellidoMaterno')"
                            :error-messages="form.errors.get('ApellidoMaterno')"
                        ></v-text-field>
                    </v-col>

                    <!-- Nombres -->
                    <v-col cols="12">
                        <v-text-field dense
                            label="Nombres"
                            v-model="form.Nombres"
                            hide-details="auto"
                            :error="form.errors.has('Nombres')"
                            :error-messages="form.errors.get('Nombres')"
                        ></v-text-field>
                    </v-col>

                    <!-- Edad -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            label="Edad"
                            v-model="form.Edad"
                            hide-details="auto"
                            :error="form.errors.has('Edad')"
                            :error-messages="form.errors.get('Edad')"
                        >
                            <template slot="append-outer">
                                <select v-model="form.IdTipoEdad">
                                    <option
                                        v-for="(item, key) in meta.edades"
                                        :key="key"
                                        :value="item.value"
                                        v-html="item.text"
                                    ></option>
                                </select>
                            </template>
                        </v-text-field>
                    </v-col>

                    <!-- IdTipoSexo -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="meta.sexos"
                            label="Sexo"
                            v-model="form.IdTipoSexo"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoSexo')"
                            :error-messages="form.errors.get('IdTipoSexo')"
                        ></v-select>
                    </v-col>

                    <!-- FechaNacimiento -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            type="date"
                            label="F.Nacimiento"
                            v-model="form.FechaNacimiento"
                            hide-details="auto"
                            :error="form.errors.has('FechaNacimiento')"
                            :error-messages="form.errors.get('FechaNacimiento')"
                        ></v-text-field>
                    </v-col>
                    

                    <!-- Telefono -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            type="tel"
                            label="Telefono"
                            v-model="form.Telefono"
                            hide-details="auto"
                            :error="form.errors.has('Telefono')"
                            :error-messages="form.errors.get('Telefono')"
                        ></v-text-field>
                    </v-col>

                    <!-- AcompanianteNombre -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            label="Acompañante"
                            v-model="form.AcompanianteNombre"
                            hide-details="auto"
                            :error="form.errors.has('AcompanianteNombre')"
                            :error-messages="form.errors.get('AcompanianteNombre')"
                        ></v-text-field>
                    </v-col>

                    <!-- AcompanianteParentesco -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            label="Parentesco"
                            v-model="form.AcompanianteParentesco"
                            hide-details="auto"
                            :error="form.errors.has('AcompanianteParentesco')"
                            :error-messages="form.errors.get('AcompanianteParentesco')"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Crear</v-btn>
            </v-card-actions>


        </v-card>

    </v-dialog>
    

    
</template>
<script>
import { mapState } from 'vuex'

export default {
    data() {
            return {
                icon: 'mdi-chart-bell-curve',
                title: 'DEMANDA INSATISFECHA',
                saving: false,

                form: new Form({
                    // PACIENTE
                    IdDocIdentidad: 1, //DNI
                    NroDocumento: null,
                    ApellidoPaterno: null,
                    ApellidoMaterno: null,
                    Nombres: null,
                    IdTipoEdad: 1,
                    IdTipoSexo: null,
                    Edad: null,

                    FechaNacimiento: null,
                    Telefono: null,
                    AcompanianteNombre: null,
                    AcompanianteParentesco: null,

                    //SERVICIO
                    idservicio:null,
                    servicio:null,
                    idConsultorio:null,
                    consultorio:null,

                }),
                action: 'create',
                dialog:false,
                index:null,

                meta: {
                documentosIdentidad: [],
                edades: [],
                sexos: [],
                },
                loadingMeta: false,
                loadedMeta: false,
                loadingBuscarPaciente: false,

            }
        },
    computed: {
            loadingForm() {
                return ( this.loadingMeta || this.loading);
            },
        },    

    methods: {

        async openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(action!='create'){
                // this.loading = true
                // const {data} = await this.form.get(`/emergencia/ingresos/${item.IdIngreso}`)
                // this.loading = false
                // this.form.fill(data.data)
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
                this.form.FechaNacimiento = this.$moment(itemTmp.FechaNacimiento).format('YYYY-MM-DD')
            }else {
                //this.form.IdServicioTriaje = localStorage.getItem('IdServicioTriaje')? parseInt(localStorage.getItem('IdServicioTriaje')) : null
            }
        },


        closeForm(){
            this.form.clear()
            this.form.reset()            
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                /*
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/ingresos`: `/emergencia/ingresos/${this.form.IdIngreso}`
                const { data } = await this.form.submit(method, url)

                // return

                if( this.action== 'create'){
                    this.$toast('success', 'Ingreso Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                    // this.$refs.Alert.open({ payload: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Ingreso Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Ingreso Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                */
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
                    service: 'getMetaDemandaForm',
                    //IdTipoServicio: this.IdTipoServicio,
                }
                const {data} = await this.form.get('/externa/common', {params})
                this.meta = data

                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        changeDocIdentidad() {
            if(this.form.IdDocIdentidad==0) { // Sin Documento
                this.form.NroDocumento = 'NN'
                this.form.ApellidoPaterno = 'NN'
                this.form.ApellidoMaterno = 'NN'
                this.form.Nombres = 'NN'
            }else {
                this.form.NroDocumento = null
                this.form.ApellidoPaterno = null
                this.form.ApellidoMaterno = null
                this.form.Nombres = null
            }

            this.form.Edad = null
            this.form.FechaNacimiento = null
            this.form.Filiacion = {}
        },


        async buscarPersonaReniec() {
            try {
                this.loadingBuscarPaciente = true

                const params = {
                    IdDocIdentidad: this.form.IdDocIdentidad,
                    NroDocumento: this.form.NroDocumento,
                }
                // const { data } = await this.form.get('/buscar/persona-reniec', {params})
                const { data } = await this.form.get('/buscar/identidad', {params})

                const persona = data.data

                if(persona) {
                    this.form.Edad = persona.Edad
                    this.form.IdTipoEdad = persona.IdTipoEdad
                    this.form.IdTipoSexo = persona.IdTipoSexo
                    this.form.ApellidoPaterno = persona.ApellidoPaterno
                    this.form.ApellidoMaterno = persona.ApellidoMaterno
                    this.form.Nombres = [persona.PrimerNombre, persona.SegundoNombre, persona.TercerNombre].join(' ')

                    this.form.FechaNacimiento = this.$moment(persona.FechaNacimiento).format('YYYY-MM-DD')
                    //this.consultaFiliacionSis()
                }else {
                    this.$toast('warning', 'No se encontraron resultados');
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingBuscarPaciente = false
            }
        },



    }

}

</script>
<style>

</style>