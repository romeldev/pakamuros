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
                                            v-model="form.empleado_id"
                                            hide-details="auto"
                                            :error="form.errors.has('empleado_id')"
                                            :error-messages="form.errors.get('empleado_id')"
                                        ></v-autocomplete>
                                    </v-col>

                                    <!-- servicio_id_envio -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.servicios"
                                            label="Enviar a Servicio"
                                            v-model="form.servicio_id_envio"
                                            hide-details="auto"
                                            :error="form.errors.has('servicio_id_envio')"
                                            :error-messages="form.errors.get('servicio_id_envio')"
                                        ></v-select>
                                    </v-col>

                                    <!-- origen_id -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.origenes"
                                            label="Origen"
                                            v-model="form.origen_id"
                                            hide-details="auto"
                                            :error="form.errors.has('origen_id')"
                                            :error-messages="form.errors.get('origen_id')"
                                        ></v-select>
                                    </v-col>

                                    <!-- gravedad_id -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.gravedades"
                                            label="Gravedad"
                                            v-model="form.gravedad_id"
                                            hide-details="auto"
                                            :error="form.errors.has('gravedad_id')"
                                            :error-messages="form.errors.get('gravedad_id')"
                                        ></v-select>
                                    </v-col>

                                    <!-- edad -->
                                    <v-col cols="12" sm="6">
                                        <v-text-field dense
                                            label="Edad"
                                            v-model="form.edad"
                                            hide-details="auto"
                                            :error="form.errors.has('edad')"
                                            :error-messages="form.errors.get('edad')"
                                        >
                                            <template slot="append-outer">
                                                <select v-model="form.tipo_edad_id">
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

                                    <!-- sexo_id -->
                                    <v-col cols="12" sm="6">
                                        <v-select dense
                                            :items="meta.sexos"
                                            label="Sexo"
                                            v-model="form.sexo_id"
                                            hide-details="auto"
                                            :error="form.errors.has('sexo_id')"
                                            :error-messages="form.errors.get('sexo_id')"
                                        ></v-select>
                                    </v-col>

                                    <!-- paciente_nuevo -->
                                    <v-col cols="12" sm="6">
                                        <v-checkbox dense 
                                            label="Paciente Nuevo"
                                            v-model="form.paciente_nuevo"
                                            hide-details="auto"
                                            :error="form.errors.has('paciente_nuevo')"
                                            :error-messages="form.errors.get('paciente_nuevo')"
                                            :append-icon="form.paciente_nuevo? '': 'mdi-magnify'"
                                            @click:append="openBuscarPaciente"
                                            @change="changePacienteNuevo"
                                        ></v-checkbox>
                                    </v-col>

                                    <v-col cols="12" class="pt-0" v-if="!this.form.paciente_nuevo">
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
                                        <div class="v-messages theme--light error--text" role="alert" v-if="form.errors.has('paciente_id')">
                                            <div class="v-messages__wrapper">
                                                <div class="v-messages__message">{{ form.errors.get('paciente_id') }}</div>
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
                                                <!-- presion -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Presion"
                                                        v-model="form.presion"
                                                        hide-details="auto"
                                                        :error="form.errors.has('presion')"
                                                        :error-messages="form.errors.get('presion')"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- temp -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Temperatura"
                                                        v-model="form.temp"
                                                        hide-details="auto"
                                                        :error="form.errors.has('temp')"
                                                        :error-messages="form.errors.get('temp')"
                                                        suffix="°C"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- peso -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Peso"
                                                        v-model="form.peso"
                                                        hide-details="auto"
                                                        :error="form.errors.has('peso')"
                                                        :error-messages="form.errors.get('peso')"
                                                        suffix="Kg"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- talla -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Talla"
                                                        v-model="form.talla"
                                                        hide-details="auto"
                                                        :error="form.errors.has('talla')"
                                                        :error-messages="form.errors.get('talla')"
                                                        suffix="cm"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- pulso -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="Pulso"
                                                        v-model="form.pulso"
                                                        hide-details="auto"
                                                        :error="form.errors.has('pulso')"
                                                        :error-messages="form.errors.get('pulso')"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- sato2 -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="SATO2"
                                                        v-model="form.sato2"
                                                        hide-details="auto"
                                                        :error="form.errors.has('sato2')"
                                                        :error-messages="form.errors.get('sato2')"
                                                        suffix="%"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- fc -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="FR"
                                                        v-model="form.fc"
                                                        hide-details="auto"
                                                        :error="form.errors.has('fc')"
                                                        :error-messages="form.errors.get('fc')"
                                                    ></v-text-field>
                                                </v-col>
                                                <!-- fr -->
                                                <v-col cols="12" sm="6" md="4">
                                                    <v-text-field dense
                                                        label="FR"
                                                        v-model="form.fr"
                                                        hide-details="auto"
                                                        :error="form.errors.has('fr')"
                                                        :error-messages="form.errors.get('fr')"
                                                    ></v-text-field>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
                                </v-tab-item>
                                <v-tab-item value="tab-anamnesis">
                                    <v-card flat>
                                        <v-card-text>
                                            <v-card flat>
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense rows="3"
                                                                label="Motivo de Consulta"
                                                                v-model="form.anamnesis.motivo_consulta"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.motivo_consulta')"
                                                                :error-messages="form.errors.get('anamnesis.motivo_consulta')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense rows="3"
                                                                label="Tiempo de Enfermedad"
                                                                v-model="form.anamnesis.tiempo_enfermedad"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.tiempo_enfermedad')"
                                                                :error-messages="form.errors.get('anamnesis.tiempo_enfermedad')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense rows="3"
                                                                label="Relato"
                                                                v-model="form.anamnesis.relato"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.relato')"
                                                                :error-messages="form.errors.get('anamnesis.relato')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense rows="3"
                                                                label="Atencedentes"
                                                                v-model="form.anamnesis.antecedentes"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.antecedentes')"
                                                                :error-messages="form.errors.get('anamnesis.antecedentes')"
                                                            ></v-textarea>
                                                        </v-col>
                                                    </v-row>
                                                </v-card-text>
                                            </v-card>

                                            <!-- Examen Fisico -->
                                            <v-card class="mb-3" outlined>
                                                <v-card-subtitle>Examen Fisico</v-card-subtitle>
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12" lg="6">
                                                            <v-textarea dense rows="1"
                                                                label="General"
                                                                v-model="form.anamnesis.ef_general"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.ef_general')"
                                                                :error-messages="form.errors.get('anamnesis.ef_general')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" lg="6">
                                                            <v-textarea dense rows="1"
                                                                label="Respiratorio"
                                                                v-model="form.anamnesis.ef_respiratorio"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.ef_respiratorio')"
                                                                :error-messages="form.errors.get('anamnesis.ef_respiratorio')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" lg="6">
                                                            <v-textarea dense rows="1"
                                                                label="Cardiovascular"
                                                                v-model="form.anamnesis.ef_cardiovascular"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.ef_cardiovascular')"
                                                                :error-messages="form.errors.get('anamnesis.ef_cardiovascular')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" lg="6">
                                                            <v-textarea dense rows="1"
                                                                label="Abdomen"
                                                                v-model="form.anamnesis.ef_abdomen"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.ef_abdomen')"
                                                                :error-messages="form.errors.get('anamnesis.ef_abdomen')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" lg="6">
                                                            <v-textarea dense rows="1"
                                                                label="Neurologico"
                                                                v-model="form.anamnesis.ef_neurologico"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.ef_neurologico')"
                                                                :error-messages="form.errors.get('anamnesis.ef_neurologico')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" lg="6">
                                                            <v-textarea dense rows="1"
                                                                label="Genitorurinario"
                                                                v-model="form.anamnesis.ef_genitorurinario"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.ef_genitorurinario')"
                                                                :error-messages="form.errors.get('anamnesis.ef_genitorurinario')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" lg="6">
                                                            <v-textarea dense rows="1"
                                                                label="Locomotor"
                                                                v-model="form.anamnesis.ef_locomotor"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.ef_locomotor')"
                                                                :error-messages="form.errors.get('anamnesis.ef_locomotor')"
                                                            ></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" lg="6">
                                                            <v-textarea dense rows="1"
                                                                label="Otros"
                                                                v-model="form.anamnesis.ef_otros"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.ef_otros')"
                                                                :error-messages="form.errors.get('anamnesis.ef_otros')"
                                                            ></v-textarea>
                                                        </v-col>
                                                    </v-row>
                                                </v-card-text>
                                            </v-card>

                                            <!-- anamnesis.evolucion -->
                                            <v-card class="mb-0" outlined>
                                                <!-- <v-card-subtitle>anamnesis.evolucion</v-card-subtitle> -->
                                                <v-card-text>
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <v-textarea dense rows="3"
                                                                label="Evolucion"
                                                                v-model="form.anamnesis.evolucion"
                                                                hide-details="auto"
                                                                :error="form.errors.has('anamnesis.evolucion')"
                                                                :error-messages="form.errors.get('anamnesis.evolucion')"
                                                            ></v-textarea>
                                                        </v-col>
                                                    </v-row>
                                                </v-card-text>
                                            </v-card>
                                        </v-card-text>
                                    </v-card>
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
                origen_id: null,
                servicio_id_envio: null,
                paciente_nuevo: true,
                tipo_edad_id: 1,
                edad: null,
                sexo_id: null,

                id: null,
                tipo: 1, //'PREADMIN'
                tipo_servicio_id: this.IdTipoServicio,
                servicio_id: this.IdServicioIngreso,
                servicio_id_envio: null,
                empleado_id: null,
                paciente_id: null,
                atencion_id: null,
                visita_id: null,

                //SIGNOS VITALES
                presion: null,
                temp: null,
                peso: null,
                talla: null,
                pulso: null,
                sato2: null,
                fc: null,
                fr: null,

                // ANAMNESIS
                anamnesis: {
                    motivo_consulta: null,
                    tiempo_enfermedad: null,
                    relato: null,
                    antecedentes: null,
                    ef_general: null,
                    ef_respiratorio: null,
                    ef_cardiovascular: null,
                    ef_abdomen: null,
                    ef_neurologico: null,
                    ef_genitorurinario: null,
                    ef_locomotor: null,
                    ef_otros: null,
                    evolucion: null,
                }
            }),
            form: new Form({
                origen_id: null,
                servicio_id_envio: null,
                paciente_nuevo: true,
                tipo_edad_id: 1,
                edad: null,
                sexo_id: null,
                gravedad_id: null,

                id: null,
                tipo: 1, //'PREADMIN'
                tipo_servicio_id: this.IdTipoServicio,
                servicio_id: this.IdServicioIngreso,
                servicio_id_envio: null,
                empleado_id: null,
                paciente_id: null,
                atencion_id: null,
                visita_id: null,

                //SIGNOS VITALES
                presion: null,
                temp: null,
                peso: null,
                talla: null,
                pulso: null,
                sato2: null,
                fc: null,
                fr: null,

                // ANAMNESIS
                anamnesis: {
                    motivo_consulta: null,
                    tiempo_enfermedad: null,
                    relato: null,
                    antecedentes: null,
                    ef_general: null,
                    ef_respiratorio: null,
                    ef_cardiovascular: null,
                    ef_abdomen: null,
                    ef_neurologico: null,
                    ef_genitorurinario: null,
                    ef_locomotor: null,
                    ef_otros: null,
                    evolucion: null,
                }
            }),

            paciente: {},

            serviciosEnvio: [],

            servicios: [],
            medicos: [],
            tipo_servicios: [],

            meta: {
                origenes: [],
                edades: [],
                sexos: [],
                gravedades: [],
                servicios: [],
                medicos: [],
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
                this.form.paciente_id = null
            }
        },

        async openBuscarPaciente() {
            this.$refs.BuscarPaciente.openForm()
        },

        handleSelectPaciente({item}) {
            // console.log('handleSelectPaciente', item)
            this.$refs.BuscarPaciente.closeForm()
            this.form.paciente_id = item.IdPaciente
            this.paciente = item

            if( this.action=='create'){
                this.form.edad = item.Edad
                this.form.tipo_edad_id = item.IdTipoEdad
            }
        },

        handleChangePaciente(paciente) {
            // console.log('handleChangePaciente', paciente)
            this.form.paciente_id = paciente.IdPaciente
        },

        changeTipoServicio() {
            this.form.servicio_id = null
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
                if(this.form.paciente_id){
                    
                    this.$nextTick( async () => {
                        this.loadingPaciente = true
                        this.paciente = await this.$refs.BuscarPaciente.getItem(this.form.paciente_id)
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

        async getTipoServicios() {
            try {
                this.loadingTipoServicios = true
                const params = { service: 'getTipoServicios' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.tipo_servicios = data.tipo_servicios
                this.loadedTipoServicios = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingTipoServicios = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/triajes`: `/emergencia/triajes/${this.form.id}`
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
