<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- INFO -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle>
                                INFORMACION GENERAL
                            </v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                    <!-- medico_id -->
                                    <v-col cols="12" sm="6">
                                        <v-autocomplete dense
                                            :items="meta.medicos"
                                            item-value="IdEmpleado"
                                            item-text="Empleado"
                                            label="Profesional de la Salud"
                                            v-model="form.IdEmpleado"
                                            hide-details="auto"
                                            :error="form.errors.has('IdEmpleado')"
                                            :error-messages="form.errors.get('IdEmpleado')"
                                        ></v-autocomplete>
                                    </v-col>

                                    <!-- IdServicioEnvio -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.servicios"
                                            label="Enviar a Servicio"
                                            v-model="form.IdServicioEnvio"
                                            hide-details="auto"
                                            :error="form.errors.has('IdServicioEnvio')"
                                            :error-messages="form.errors.get('IdServicioEnvio')"
                                        ></v-select>
                                    </v-col>

                                    <!-- IdOrigenAtencion -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.origenes"
                                            label="Origen"
                                            v-model="form.IdOrigenAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdOrigenAtencion')"
                                            :error-messages="form.errors.get('IdOrigenAtencion')"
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

                                    <!-- IdMotivoAtencion -->
                                    <v-col cols="12">
                                        <v-autocomplete dense
                                            :items="meta.motivosAtencion"
                                            label="Motivo Atencion"
                                            v-model="form.IdMotivoAtencion"
                                            hide-details="auto"
                                            :error="form.errors.has('IdMotivoAtencion')"
                                            :error-messages="form.errors.get('IdMotivoAtencion')"
                                        ></v-autocomplete>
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

                                    <!-- SinHistoria -->
                                    <v-col cols="12" sm="6">
                                        <v-checkbox dense
                                            label="Sin Historia"
                                            v-model="form.SinHistoria"
                                            hide-details="auto"
                                            :error="form.errors.has('SinHistoria')"
                                            :error-messages="form.errors.get('SinHistoria')"
                                            :append-icon="form.SinHistoria? '': 'mdi-magnify'"
                                            @click:append="openBuscarPaciente"
                                            @change="changePacienteNuevo"
                                        ></v-checkbox>
                                    </v-col>

                                    <v-col cols="12" class="pt-0" v-if="!this.form.SinHistoria">
                                        <v-card outlined :loading="loadingPaciente">
                                            <v-card-text>
                                                <v-row no-gutters>
                                                    <v-col cols="12">
                                                        <b>
                                                            Paciente: {{paciente.ApellidosNombres}} <br>
                                                        </b>
                                                    </v-col>
                                                    <v-col cols="12" sm="6">
                                                        Documento: {{paciente.NroDocumento}} <br>
                                                        Historia: {{paciente.NroHistoriaClinica}} <br>
                                                        Edad: {{paciente.EdadText}} <br>
                                                        Sexo: {{paciente.Sexo}} <br>
                                                    </v-col>
                                                    <v-col cols="12" sm="6">
                                                        Etnia: {{paciente.Etnia}} <br>
                                                        Idioma: {{paciente.Idioma}} <br>
                                                        EstadoCivil: {{paciente.EstadoCivil}} <br>
                                                        Ocupacion: {{paciente.Ocupacion}} <br>
                                                    </v-col>
                                                </v-row>
                                            </v-card-text>
                                        </v-card>
                                        <div class="v-messages theme--light error--text" role="alert" v-if="form.errors.has('IdPaciente')">
                                            <div class="v-messages__wrapper">
                                                <div class="v-messages__message">{{ form.errors.get('IdPaciente') }}</div>
                                            </div>
                                        </div>
                                    </v-col>

                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <v-col cols="12">
                        <v-card outlined>
                            <v-tabs v-model="tab" background-color="info" dark>
                                <v-tab href="#tab-triaje">
                                    Triaje
                                </v-tab>
                                <v-tab href="#tab-anamnesis">
                                    Anamnesis
                                </v-tab>
                            </v-tabs>

                            <v-tabs-items v-model="tab">
                                <v-tab-item value="tab-triaje">
                                    <v-card flat>
                                        <v-card-text>
                                            <v-row>
                                                <!-- Presion -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Presion"
                                                        v-model="form.Presion"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Presion')"
                                                        :error-messages="form.errors.get('Presion')"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Temp -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Temperatura"
                                                        v-model="form.Temp"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Temp')"
                                                        :error-messages="form.errors.get('Temp')"
                                                        suffix="°C"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Peso -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Peso"
                                                        v-model="form.Peso"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Peso')"
                                                        :error-messages="form.errors.get('Peso')"
                                                        suffix="Kg"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Talla -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Talla"
                                                        v-model="form.Talla"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Talla')"
                                                        :error-messages="form.errors.get('Talla')"
                                                        suffix="cm"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Pulso -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Pulso"
                                                        v-model="form.Pulso"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Pulso')"
                                                        :error-messages="form.errors.get('Pulso')"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Sato2 -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="SATO2"
                                                        v-model="form.Sato2"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Sato2')"
                                                        :error-messages="form.errors.get('Sato2')"
                                                        suffix="%"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Fc -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="FR"
                                                        v-model="form.Fc"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Fc')"
                                                        :error-messages="form.errors.get('Fc')"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- Fr -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="FR"
                                                        v-model="form.Fr"
                                                        hide-details="auto"
                                                        :error="form.errors.has('Fr')"
                                                        :error-messages="form.errors.get('Fr')"
                                                    ></v-text-field>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
                                </v-tab-item>
                                <v-tab-item value="tab-anamnesis">

                                </v-tab-item>
                            </v-tabs-items>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>

        <BuscarPaciente eager
            ref="BuscarPaciente"
            @click:select="handleSelectPaciente"
        />
    </v-dialog>
</template>

<script>

import BuscarPaciente from './BuscarPaciente.vue'

export default {
    components: {
        BuscarPaciente
    },
    props: {
        IdTipoServicio: {
            type: Number,
            require: true
        },
        IdServicioIngreso: {
            type: Number,
            require: true
        },
    },

    data() {
        return {
            icon: 'mdi-stethoscope',
            title: 'TRIAJE',
            dialog: false,
            saving: false,
            loading: false,
            tab: 'tab-triaje',

            form: new Form({
                Id: null,
                //SIGNOS VITALES
                Tipo: 1, //'PREADMIN'
                Presion: null,
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,

                // DATOS ATENCION
                IdTipoServicio: this.IdTipoServicio,
                IdServicio: this.IdServicioIngreso,
                IdServicioEnvio: null,
                IdOrigenAtencion: null,
                IdTipoGravedad: null,
                IdEmpleado: null,
                IdDiagnosticoIngreso: null,
                IdMotivoAtencion: null,

                IdAtencion: null,
                IdVisita: null,

                // PACIENTE
                SinHistoria: true,
                IdPaciente: null,
                IdTipoEdad: 1,
                IdTipoSexo: null,
                Edad: null,

                ApellidoPaterno: null,
                ApellidoMaterno: null,
                PrimerNombre: null,
                SegundoNombre: null,

                // ANAMNESIS
                MotivoConsulta: null,
                TiempoEnfermedad: null,
                Relato: null,
                Antecedentes: null,
                EFGeneral: null,
                EFRrespiratorio: null,
                EFCardiovascular: null,
                EFAbdomen: null,
                EFNeurologico: null,
                EFGenitorurinario: null,
                EFLocomotor: null,
                EFOtros: null,
                Evolucion: null,
            }),

            paciente: {},

            meta: {
                origenes: [],
                edades: [],
                sexos: [],
                gravedades: [],
                servicios: [],
                medicos: [],
                motivosAtencion: [],
            },

            loadingMeta: false,
            loadedMeta: false,
            loadingPaciente: false,

            index: null,
            action: null,
        }
    },

    mounted() {
        // this.openForm('create')
    },

    methods: {
        changePacienteNuevo(value) {
            if(value==true){
                this.paciente = {}
                this.form.IdPaciente = null
            }
        },

        async openBuscarPaciente() {
            this.$refs.BuscarPaciente.openForm()
        },

        handleSelectPaciente({item}) {
            // console.log('handleSelectPaciente', item)
            this.$refs.BuscarPaciente.closeForm()
            this.form.IdPaciente = item.IdPaciente
            this.paciente = item

            if( this.action=='create'){
                this.form.Edad = item.Edad
                this.form.IdTipoEdad = item.IdTipoEdad
            }
        },

        handleChangePaciente(paciente) {
            // console.log('handleChangePaciente', paciente)
            this.form.IdPaciente = paciente.IdPaciente
        },

        changeTipoServicio() {
            this.form.IdServicio = null
            this.form.medico_id = null
            this.getServiciosPorTipoServicio()
        },

        async openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.form.fill(item)
                if(this.form.IdPaciente){

                    this.$nextTick( async () => {
                        this.loadingPaciente = true
                        this.paciente = await this.$refs.BuscarPaciente.getItem(this.form.IdPaciente)
                        this.loadingPaciente = false
                    });

                }
            }

            if(!this.loadedMeta) this.getMeta()
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.tab = 'tab-triaje'
            this.paciente = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/triajes`: `/emergencia/triajes/${this.form.Id}`
                const {data} = await this.form.submit(method, url)
                return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico Eliminado!')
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
    }
}
</script>

<style>

</style>
