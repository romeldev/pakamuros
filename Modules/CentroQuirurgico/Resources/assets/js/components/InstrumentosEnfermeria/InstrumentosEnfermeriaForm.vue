<template>
    <v-dialog v-model="dialog" scrollable width="700" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined :loading="loading">
            <v-card-title class="d-flex align-center py-2">
                <div class="flex-grow-1 text-center font-weight-bold">
                    {{ title }}
                </div>
                <!-- <v-spacer></v-spacer> -->
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <Instrumentos   ref="instrumentosRef"   :key="instrumentosKey"

                        :form="form" :action="action" formKey="Instrumentos" />
                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Instrumentos')"
                            v-html="form.errors.get('Instrumentos')"></div>
                        <!-- <v-col cols="12">
                            <v-text-field v-model="form.ObservacionInstrumentalQuirurgico"
                                label="Observación Instrumental Quirúrgico" outlined dense />
                        </v-col> -->
                    </v-col>
                    <v-col cols="12">
                        <Insumos :form="form" formKey="Insumos" />
                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Insumos')"
                            v-html="form.errors.get('Insumos')"></div>
                        <!-- <v-col cols="12">
                            <v-text-field v-model="form.ObservacionInsumos" label="Observación Insumos" outlined
                                dense />
                        </v-col> -->

                    </v-col>
                    <v-col cols="12">
                        <Equipos :form="form" formKey="Equipos" />
                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Equipos')"
                            v-html="form.errors.get('Equipos')"></div>
                        <!-- <v-col cols="12">
                            <v-text-field v-model="form.ObservacionRopa" label="Observación Ropa" outlined dense />
                        </v-col> -->


                    </v-col>
                      <v-col cols="12">
                        <EquiposBiomedicos :form="form" formKey="EquiposBiomedicos" />
                        <div class="red--text text-caption ml-3" v-if="form.errors.has('EquiposBiomedicos')"
                            v-html="form.errors.get('EquiposBiomedicos')"></div>
                    </v-col>  
<!-- 
                    <v-col cols="12">
                        <v-text-field v-model="form.ObservacionGeneral" label="Observación General" outlined dense />
                    </v-col> -->
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn text class="cqx" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                    :disabled="loadingForm">Generar</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving"
                    :disabled="loadingForm">Modificar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                    :disabled="loadingForm">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import Instrumentos from './Instrumentos.vue'
import Insumos from './Insumos.vue'
import Equipos from './Equipos.vue'
import EquiposBiomedicos from './EquiposBiomedicos.vue'
import { mapState, mapGetters } from 'vuex'



export default {
    props: {
        IdAtencion: { type: Number },
        readMode: { type: Boolean, default: false },
        IdProgramacion: {
            type: Number,
            required: true
        },
    },
    components: {
        Instrumentos,
        Insumos,
        Equipos,
        EquiposBiomedicos


    },
    data() {
        return {
            title: 'REGISTRO DE MATERIAL QUIRÚRGICO',
            dialog: false,
            saving: false,
            action: null,
            loading: false,
            apiResource: '/cqx/instrumento-enfermeria',
            instrumentosKey: Date.now(), // <- clave para forzar montaje
            loadingForm: false,

            form: new Form({
                IdInstrumentoEnfermeria: null,
                IdProgramacion: null,
                Items: [],
                Equipos: [],
                Instrumentos: [],
                Insumos: [],
                EquiposBiomedicos: [],
                DetalleInstrumentos: [],
                DetalleEquipoRopa: [],
                DetalleMedic: [],
                DetalleBiomedico: [],
                ObservacionInstrumentalQuirurgico: '',
                ObservacionInsumos: '',
                ObservacionRopa: '',
                ObservacionGeneral: ''


            }),
            loadingMeta: false,
            loadedMeta: false,
            index: null,
            action: null,
            ingreso: {},

        }
    },

    computed: {
        ...mapState({
            programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            tiposRecuentoGasas: state => state.cqx.meta.tiposRecuentoGasas,
            tiposDrenaje: state => state.cqx.meta.tiposDrenaje,
          //  atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            evoluciones: (state) => state.emergencia.atencion.evoluciones || [], // <- Asegurar que existe

        }),

    },
    mounted() {
        const id = this.$route.params.id;
    },

    methods: {
        toggleRespuesta(item) {
            item.Respuesta = item.Respuesta === 'SI' ? 'NO' : 'SI';
        },
        async open({ action = 'create', item = null, index = null, ingreso }) {
            //  console.log("🔹 Datos recibidos en open:", { action, item, index, ingreso });
            console.log("hola")
            this.form.clear();
            // console.log(" this.form.clear ejecutado");

            this.form.reset();
            //  console.log(" this.form.reset ejecutado");

            this.dialog = true;
            this.action = action;
            this.ingreso = ingreso;
            //  console.log(" Variables de estado asignadas");

            if (action === 'create') {
                this.form.fill(item);
                this.form.IdProgramacion = item?.IdProgramacion || null;
                // console.log(" Datos asignados en modo CREATE:", this.form);
                // ✅ RESETEA manualmente los items de cada sección
                this.form.Instrumentos = []
                this.form.Equipos = []
                this.form.Insumos = []
                this.form.EquiposBiomedicos = []

                // 🔥 Notificar a los hijos si fuera necesario
         
            } else {

                // console.log("itemsi", item.DetalleEquipoRopa)
                this.form.fill({
                    IdInstrumentoEnfermeria: item.IdInstrumentoEnfermeria,
                    Instrumentos: item.DetalleInstrumentos || [],
                    Equipos: item.DetalleEquipoRopa || [],
                    Insumos: item.DetalleMedic || [],
                    EquiposBiomedicos: item.DetalleBiomedico || [],
                });

                this.form.IdProgramacion = item?.IdProgramacion || null; 
            }

            this.instrumentosKey = Date.now();

        },



        close() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.action = null
            this.instrumentosKey = Date.now();
            this.$emit('submited', { action: this.action});

        },

        async onSubmit() {
            try {
                this.saving = true;
                this.form.clear();
                // Asigna IdProgramacion antes de enviar la solicitud
                // this.form.IdProgramacion = this.programacion.IdProgramacion;
                this.form.IdProgramacion = this.IdProgramacion

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST');
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdInstrumentoEnfermeria}`;
                const { data } = await this.form.submit(method, url);

                if (this.action == 'create') {
                    this.$toast('success', 'Chequeo SOP registrado!');
                     this.$emit('submited', { action: this.action });


                    //  this.$emit('submited', { action: this.action, item: data.data, index: this.index });
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Chequeo SOP actualizado!');
                    this.$emit('submited', { action: this.action });
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Registro eliminado correctamente!');
                    this.$emit('submited', { action: this.action});
                }
                if (method === 'POST') {
                    this.$store.commit('cqx/atencion/SET_REPORTE_CIRUJANO', data.data);
                    // this.$toast('success', 'Reporte Cirujano guardado correctamente');
                }
                console.log("registrar")
                console.log("action",this.action)
                // this.$emit('submited', { action: this.action,item: data.data })
                this.close();
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.saving = false;
            }
        },

        async onSave() {
            //   this.form.IdProgramacion = this.programacion.IdProgramacion
            this.form.IdProgramacion = this.IdProgramacion

            try {
                this.saving = true
                const { data } = await this.form.post(`${this.apiResource}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_CIRUJANO', data.data)
                this.$toast('success', 'Reporte Cirujano guardado correctamente');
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