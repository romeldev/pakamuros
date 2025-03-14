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
                    <!-- Items -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-text class="pa-0">
                                <v-data-table dense
                                    :headers="headers"
                                    :items="form.Items"
                                    hide-default-footer
                                    disable-filtering
                                    disable-sort
                                    disable-pagination
                                    mobile-breakpoint="0"
                                >
                                    <template v-slot:[`item.Descripcion`]="{ item, index }" >
                                        <input
                                            v-model="item.Descripcion"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Items.${index}.Descripcion`)
                                            }"
                                            :title="form.errors.get(`Items.${index}.Descripcion`)"
                                            :disabled="item.Original==1"
                                        >
                                        
                                    </template>
                                    <template v-slot:[`item.Respuesta`]="{ item }" >
                                        <v-switch dense inset
                                            true-value="SI"
                                            false-value="NO"
                                            v-model="item.Respuesta"
                                            hide-details="auto"
                                            style="margin-top: 0"
                                        ></v-switch>
                                    </template>
                                    <template v-slot:[`item.Delete`]="{ item, index }" >
                                        <v-icon v-if="item.Original==1">mdi-apps</v-icon>
                                        <v-btn icon small @click="removeItem(index)" color="error" v-else tabindex="-1">
                                            <v-icon>mdi-close</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-card-text>
                            <v-card-actions>
                                <v-btn class="cqx" x-small @click="addItem()">Nuevo</v-btn>
                            </v-card-actions>
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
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
import { mapState } from 'vuex'

export default {
    data() {
        return {
            title: 'CHEQUEO PRE SOP',
            dialog: false,
            saving: false,
            action: null,
            loading: false,
            apiResource: '/cqx/reportes-chequeos-pre-sop',

            form: new Form({
                IdReporte: null,
                IdProgramacion: null,
                FechaRegistro: null,
                DiagnosticosPreSop: [],
                CirugiasPropuestas: [],
                Paciente: {},
                Items: [],
            }),

            headers: [
                { text: '', value: 'Delete', width: '50'},
                { text: 'ITEMS', value: 'Descripcion' },
                { text: 'SI/NO', value: 'Respuesta', width: '80' },
            ],

            items: [
                { value: 1, text: 'HISTORIA CLÍNICA COMPLETA' },
                { value: 2, text: 'SOLICITUD DE SOP' },
                { value: 3, text: 'CONSENTIMIENTO INFORMADO DE CIRUGÍA' },
                { value: 4, text: 'CONSENTIMIENTO INFORMADO DE ANESTESISTA' },
                { value: 5, text: 'RETIRO DE PROTESIS' },
                { value: 6, text: 'RETIRO DE JOYAS' },
                { value: 7, text: 'SONDA NASOGÁSTRICA' },
                { value: 8, text: 'SONDA FOLEY' },
                { value: 9, text: 'VÍA PERIFERICA PERMEABLE' },
                { value: 10, text: 'RIESGO QUIRÚRGICO' },
                { value: 11, text: 'PREPARACIÓN GASTROINTESTINAL' },
                { value: 12, text: 'DEPÓSITO DE SANGRE' },
                { value: 13, text: 'RECETAS DE MEDICAMENTOS DE CIRUGÍA COMPLETA' },
                { value: 14, text: 'RECETA DE ANESTESIA COMPLETA' },
                { value: 15, text: 'EVALUACIÓN ANESTESIOLOGICO' },
                { value: 16, text: 'EVALUACIÓN NUTRICIONAL' },
                { value: 17, text: 'PREPARACIÓN PSICOLOGICA' },
                { value: 18, text: 'PACIENTE LIMPIO Y UÑAS CORTADAS' },
                { value: 19, text: 'VENDAJE DE MIEMBROS INFERIORES' },
            ],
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
        
        // async open({action, id, atencion}) {
        //     this.dialog = true
        //     this.action = action

        //     if(action=='create'){
        //         this.form.IdProgramacion = atencion.Programacion.IdProgramacion
        //         this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD\THH:mm')

        //         this.form.Items = this.items.map(item => {
        //             return {
        //                 IdItem: item.value,
        //                 Descripcion: item.text,
        //                 Respuesta: 'NO',
        //                 Original: 1,
        //             }
        //         })

        //         this.form.Paciente = JSON.parse(JSON.stringify(atencion.Paciente))
        //         this.form.DiagnosticosPreSop = JSON.parse(JSON.stringify(atencion.Programacion.Diagnosticos))
        //         this.form.CirugiasPropuestas = JSON.parse(JSON.stringify(atencion.Programacion.Procedimientos))
        //     }else {
        //         const reporte = await this.getItem(id)
        //         if(reporte) {
        //             this.form.fill(reporte)
        //         }
        //     }
        // },
        async open({ action, id, atencion }) {
            console.log("🔹 Método open llamado con:", { action, id, atencion }); // 👀 Verifica los datos recibidos

            this.dialog = true;
            this.action = action;

            if (action === 'create') {
                console.log("📌 atencion.Programacion:", atencion.Programacion);
                console.log("📌 atencion.Paciente:", atencion.Paciente);

                this.form.IdProgramacion = atencion.Programacion.IdProgramacion;
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD\THH:mm');

                this.form.Items = this.items.map(item => {
                    return {
                        IdItem: item.value,
                        Descripcion: item.text,
                        Respuesta: 'NO',
                        Original: 1,
                    };
                });

                this.form.Paciente = JSON.parse(JSON.stringify(atencion.Paciente));
                this.form.DiagnosticosPreSop = JSON.parse(JSON.stringify(atencion.Programacion.Diagnosticos));
                this.form.CirugiasPropuestas = JSON.parse(JSON.stringify(atencion.Programacion.Procedimientos));
            } else {
                const reporte = await this.getItem(id);
                if (reporte) {
                    console.log("📌 Reporte encontrado:", reporte);
                    this.form.fill(reporte);
                }
            }
        },


        close() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.action = null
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

    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        /* text-align-last:center !important; */
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>