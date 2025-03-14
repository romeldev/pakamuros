<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                {{  title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <!-- Paciente -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>DATOS DEL PACIENTE</b>
                            </v-card-subtitle>
                            <v-card-text>
                                <v-row no-gutters>
                                    <v-col cols="12">
                                        <b>{{ form.Paciente.ApellidosNombres }}</b>
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>N° Historia:</b> {{ form.Paciente.NumeroHistoria }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>N° Archivo:</b> {{ form.Paciente.NumeroArchivo }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>Sexo:</b> {{ form.Paciente.Sexo }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>F.Nacimiento:</b> {{ form.Paciente.FechaNacimiento? $moment(form.Paciente.FechaNacimiento).format('DD/MM/YYYY') : ''}}
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- FechaRegistro -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha de Registro"
                            v-model="form.FechaRegistro"
                            hide-details="auto"
                            :error="form.errors.has('FechaRegistro')"
                            :error-messages="form.errors.get('FechaRegistro')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- DiagnosticosPreSop -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>DIAGNÓSTICO PRE SOP</b>
                            </v-card-subtitle>
                            <v-card-text class="pb-2">
                                <ul class="custom-ul">
                                    <li v-for="(diagnostico, key) in form.DiagnosticosPreSop" :key="key">
                                        <b>{{ diagnostico.Codigo }}</b> - {{ diagnostico.Descripcion }}
                                    </li>
                                </ul>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- CirugiasPropuestas -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>CIRUGÍA PROPUESTA</b>
                            </v-card-subtitle>
                            <v-card-text class="pb-2">
                                <ul class="custom-ul">
                                    <li v-for="(cirugia, key) in form.CirugiasPropuestas" :key="key">
                                        <b>{{ cirugia.Codigo }}</b> - {{ cirugia.Nombre }}
                                    </li>
                                </ul>
                            </v-card-text>
                        </v-card>
                    </v-col>

                    <v-col cols="12">
                        <v-tabs
                            fixed-tabs
                            background-color="cqx"
                            dark
                            v-model="tab"
                        >
                            <v-tab>ENTRADA</v-tab>
                            <v-tab>PAUSA</v-tab>
                            <v-tab>SALIDA</v-tab>
                        </v-tabs>

                        <v-tabs-items v-model="tab" class="pa-3">
                            <v-tab-item>
                                <CirugiaSeguraEntrada :form="form"/>
                            </v-tab-item>
                            <v-tab-item>
                                <CirugiaSeguraPausa :form="form" />
                            </v-tab-item>
                            <v-tab-item>
                                <CirugiaSeguraSalida :form="form" />
                            </v-tab-item>
                        </v-tabs-items>
                    </v-col>
                
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <!-- <v-btn text class="cqx"
                    v-if="action=='create'"
                    @click="onSave()"
                    :loading="saving"
                >
                    Generar
                </v-btn> -->
                <v-btn text class="cqx"
                    v-if="action=='create'"
                    @click="onSave()"
                    :loading="saving"
                >
                    Generar
                </v-btn>
                <v-btn text class="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text class="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import CirugiaSeguraEntrada from './CirugiaSeguraEntrada.vue';
import CirugiaSeguraPausa from './CirugiaSeguraPausa.vue';
import CirugiaSeguraSalida from './CirugiaSeguraSalida.vue';
import { mapState } from 'vuex'


export default {
    components: {
        CirugiaSeguraEntrada,
        CirugiaSeguraPausa,
        CirugiaSeguraSalida,
    },
    data() {
        return {
            title: 'LISTA DE VERIFICACIÓN DE CIRUGÍA SEGURA',
            dialog: false,
            saving: false,
            action: null,
            loading: false,
            apiResource: '/cqx/reportes-cirujia-segura',

            form: new Form({
                IdReporte: null,
                IdProgramacion: null,
                FechaRegistro: null,

                DiagnosticosPreSop: [],
                CirugiasPropuestas: [],
                Paciente: {},
            
                entrada_1: null,
                entrada_2: null,
                entrada_3: null,
                entrada_4: null,
                entrada_5: null,
                entrada_6: null,
                entrada_7: null,
                entrada_8: null,

                pausa_1: null,
                pausa_2: null,
                pausa_3: null,
                pausa_4: null,
                pausa_5: null,
                pausa_6: null,
                pausa_7: null,

                salida_1: null,
                salida_2: null,
                salida_3: null,
                salida_4: null,
                salida_5: null,
                salida_6: null,

            }),

          
            meta: {
                itemsEntrada: [],
                itemsPausa: [],
                itemsSalida: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            tab: 0,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,

            programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,

            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,


        }),
    },

    methods: {
        addItem() {
            this.form.Items.push({
                IdItem: null,
                Descripcion: null,
                Respuesta: 'NO',
                Original: 0,
            })
        },

        removeItem(index){
            this.form.Items.splice(index, 1)
        },

        
        async open({action, id, atencion}) {
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(action=='create'){
                this.form.IdProgramacion = atencion.Programacion.IdProgramacion
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD\THH:mm')

                this.form.Items = this.items.map(item => {
                    return {
                        IdItem: item.value,
                        Descripcion: item.text,
                        Respuesta: 'NO',
                        Original: 1,
                    }
                })

                this.form.Paciente = JSON.parse(JSON.stringify(atencion.Paciente))
                this.form.DiagnosticosPreSop = JSON.parse(JSON.stringify(atencion.Programacion.Diagnosticos))
                this.form.CirugiasPropuestas = JSON.parse(JSON.stringify(atencion.Programacion.Procedimientos))
            }else {
                // const reporte = await this.getItem(id)
                // if(reporte) {
                //     this.form.fill(reporte)
                // }
            }
        },

        close() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.action = null
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaCirugiaSeguraForm',
                }
                const {data} = await this.form.get('/cqx/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },
        

        async getItem(id) {
            try {
                this.loading = true
                this.form.clear()
                const {data} = await axios.get(`${this.apiResource}/${id}`)
                return data.data
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al obtener datos del Chequeo Pre SOP')
                return null
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdReporte}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Chequeo SOP registrado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Chequeo SOP actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Chequeo SOP eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
            try {
                this.saving = true
                const {data} = await this.form.post(`${this.apiResource}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ENFERMERIA', data.data)
                this.$toast('success', 'Reporte anestesiólogo guardado correctamente');
            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style scoped>
    .custom-ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .custom-checkbox >>> label {
        margin-bottom: 0 !important;
    }

    .custom-radio >>> label {
        margin-bottom: 0 !important;
    }

    .custom-label {
        margin-left: 30px;
        margin-top: 8px;
        font-size: 16px;
        display: block;
    }
</style>