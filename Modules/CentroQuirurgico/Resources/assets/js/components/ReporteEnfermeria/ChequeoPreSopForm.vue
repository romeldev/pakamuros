<template>
    <v-dialog v-model="dialog" scrollable width="700" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined :loading="loading">
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-text class="pa-0">
                                <v-data-table dense :headers="headers" :items="form.Items" hide-default-footer
                                    disable-filtering disable-sort disable-pagination mobile-breakpoint="0">
                                    <template v-slot:[`item.Descripcion`]="{ item, index }">
                                        <input v-model="item.Descripcion" :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Items.${index}.Descripcion`)
                                        }" :title="form.errors.get(`Items.${index}.Descripcion`)"
                                            :disabled="item.Original == 1">
                                    </template>
                                    <template v-slot:[`item.si`]="{ item }" >
                                        <v-checkbox dense :input-value="item.Respuesta === 'SI'"
                                            @change="item.Respuesta = 'SI'" hide-details="auto" style="margin-top: 0"
                                            :disabled="readonly">
                                        </v-checkbox>
                                    </template>
                                    <template v-slot:[`item.no`]="{ item }">
                                        <v-checkbox dense :input-value="item.Respuesta === 'NO'"
                                            @change="item.Respuesta = 'NO'" hide-details="auto" style="margin-top: 0"
                                            :disabled="readonly">
                                        </v-checkbox>
                                    </template>
                                    <template v-slot:[`item.Observacion`]="{ item, index }">
                                        <input v-model="item.Observacion" :class="{
                                            'input-cell': true,
                                            'input-invalid': form.errors.has(`Items.${index}.Observacion`)
                                        }" :title="form.errors.get(`Items.${index}.Observacion`)"
                                        :disabled="readonly">
                                    </template>
                                    <template v-slot:[`item.Delete`]="{ item, index }">
                                        <v-icon v-if="item.Original == 1">mdi-apps</v-icon>
                                        <v-btn icon small @click="removeItem(index)" color="error" v-else tabindex="-1"
                                        :disabled="readonly">
                                            <v-icon>mdi-close</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-card-text>
                            <v-card-actions v-if="action === 'create' || action === 'edit'">
                                <v-btn class="cqx" x-small @click="addItem()">Nuevo</v-btn>
                            </v-card-actions>
                            <!-- <v-card-actions>
                                <v-btn class="cqx" x-small @click="addItem()">Nuevo</v-btn>
                            </v-card-actions> -->
                        </v-card>
                    </v-col>
                </v-row>
                <v-row justify="end" class="mt-4">
                    <div class="d-flex justify-end">
                        <v-btn class="cqx" v-if="action == 'create'" @click="onSave()" :loading="saving">Guardar</v-btn>
                    </div>
                </v-row>
                <v-row justify="end" class="mt-4">
                    <div class="d-flex justify-end">
                        <v-btn class="success" v-if="action == 'edit'" @click="onSave()"
                            :loading="saving">Modificar</v-btn>
                    </div>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <!-- <v-spacer /> -->

                <!-- <v-btn text class="cqx" v-if="action == 'create'" @click="onSave()" :loading="saving">
                    Guardar
                </v-btn> -->

                <!-- <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                    :disabled="loadingForm">Guardar</v-btn> -->
                <!-- <v-btn text class="cqx" v-if="action=='create'" @click="onSubmit()" :loading="saving">
                    Generar
                </v-btn> -->
                <!-- <v-btn text class="success" v-if="action == 'edit'" @click="onSave()" :loading="saving">
                    Modificar
                </v-btn> -->

            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        IdAtencion: { type: Number },
        readMode: { type: Boolean, default: false },
        IdProgramacion: {
            type: Number,
            required: true
        },
    },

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
                Tipo: null,
                FechaRegistro: null,
                // DiagnosticosPreSop: [],
                CirugiasPropuestas: [],
                Paciente: {},
                Items: [],
            }),
            loadingMeta: false,
            loadedMeta: false,
            index: null,
            action: null,
            ingreso: {},
            headers: [
                { text: '', value: 'Delete', width: '50' },
                { text: 'ITEMS', value: 'Descripcion' },
                { text: 'SI', value: 'si', width: '80' },
                { text: 'NO', value: 'no', width: '80' },
                { text: 'OBSERVACIONES', value: 'Observacion', width: '80' },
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
                { value: 19, text: 'BRAZALETE DE IDENTIFICACIÓN CORRECTO' },
                { value: 19, text: 'ALERGIAS CONOCIDAS' },
                { value: 19, text: 'COMORBILIDADES' },
                { value: 19, text: 'CIRUGIAS PREVIAS' },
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
    mounted() {
        const id = this.$route.params.id; // Supongo que el ID del paciente viene de los parámetros de la ruta
    },
    methods: {
        toggleRespuesta(item) {
            item.Respuesta = item.Respuesta === 'SI' ? 'NO' : 'SI';
        },

        // addItem() {
        //     if (this.form.Items.length < this.items.length) {
        //         const nextItem = this.items[this.form.Items.length];
        //         this.form.Items.push({
        //             IdItem: nextItem.value,
        //             Descripcion: nextItem.text,
        //             Observacion: null,
        //             Respuesta: 'NO',
        //             Original: 0,
        //         });
        //     }
        // },
        addItem() {
            if (this.form.Items.length < this.items.length) {
                // Añadir ítems predefinidos
                const nextItem = this.items[this.form.Items.length];
                this.form.Items.push({
                    IdItem: nextItem.value,
                    Descripcion: nextItem.text,
                    Observacion: null,
                    Respuesta: 'NO',
                    Original: 0,
                });
            } else {
                // Añadir ítem personalizado en blanco
                this.form.Items.push({
                    IdItem: null, // O podrías generar un ID temporal si lo necesitas
                    Descripcion: '', // Campo libre para el usuario
                    Observacion: null,
                    Respuesta: 'NO',
                    Original: 0,
                });
            }
        },

        removeItem(index) {
            this.form.Items.splice(index, 1)
        },


        async open({ action, id, atencion }) {
            console.log("Método open llamado con:", { action, id, atencion });

            this.dialog = true
            this.action = action

            if (action == 'create') {
                // this.form.IdProgramacion = atencion.Programacion.IdProgramacion
                this.form.IdProgramacion = this.IdProgramacion
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD\THH:mm')

                this.form.Items = this.items.map(item => {
                    return {
                        IdItem: item.value,
                        Descripcion: item.text,
                        Observacion: null,     // ← AÑADE ESTA LÍNEA
                        Respuesta: 'NO',
                        Original: 1,
                    }
                })

                this.form.Paciente = JSON.parse(JSON.stringify(atencion.Paciente))
                // this.form.DiagnosticosPreSop = JSON.parse(JSON.stringify(atencion.Programacion.Diagnosticos))
               // this.form.CirugiasPropuestas = JSON.parse(JSON.stringify(atencion.Programacion.Procedimientos))
            } else {
                const reporte = await this.getItem(id)
                if (reporte) {
                    this.form.fill(reporte)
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
                const { data } = await axios.get(`${this.apiResource}/${id}`)
                return data.data
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al obtener datos del Chequeo Pre SOP')
                return null
            } finally {
                this.loading = false
            }
        },

        async onSave() {

           // console.log("action", this.action)
            this.form.IdProgramacion = this.IdProgramacion

            //     this.form.IdProgramacion = this.programacion.IdProgramacion;
            this.form.Tipo = 'chequeo-pre-sop';


            try {
                this.saving = true;
                // const { data } = await this.form.post(`${this.apiResource}`);

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReporte}`
                const { data } = await this.form.submit(method, url)
                this.$store.commit('cqx/atencion/SET_REPORTE_ENFERMERIA', data.data);
                if (this.action == 'create') {
                    this.$toast('success', 'Reporte anestesiólogo guardado correctamente')
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Reporte anestesiólogo actualizado correctamente!')
                }
                // Emitiendo el evento para que el componente padre lo reciba
                this.$emit('submited', { action: this.action, item: data.data });
                this.close();
            } catch (error) {
                console.error("❌ Error en onSave:", error);
            } finally {
                this.saving = false;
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