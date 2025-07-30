<template>
    <v-dialog v-model="dialog" width="1000" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <!-- {{ Atencion.IdAtencion }} -->

                <v-spacer></v-spacer>
                <v-btn @click="close()" dark fab x-small color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-tabs v-model="tab" class="pa-0 custom-tabs" background-color="#f0e47a">
                            <v-tab class="custom-tab" active-class="active-tab">
                                <span class="text-body-2 font-weight-bold">Fechas</span>
                            </v-tab>
                            <v-tab class="custom-tab" active-class="active-tab">
                                <span class="text-body-2 font-weight-bold">Profesionales de la Salud</span>
                            </v-tab>
                            <v-tab class="custom-tab" active-class="active-tab">
                                <span class="text-body-2 font-weight-bold">Diagnósticos/Cirugías</span>
                            </v-tab>
                        </v-tabs>

                        <v-tabs-items v-model="tab">
                            <!-- Tab 1: Fechas -->
                            <v-tab-item>
                                <v-card-text>
                                    <v-row dense class="pa-4">
                                        <v-col cols="12" sm="6" >
                                            <v-text-field dense outlined type="datetime-local"
                                                label="Anestesia - Inicio" v-model="form.InicioAnestesia"
                                                @change="enableInicioCirugia"
                                                :error="form.errors.has('InicioAnestesia')"
                                                :error-messages="form.errors.get('InicioAnestesia')" :readonly="readonly"  />
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <v-text-field dense outlined type="datetime-local" label="Cirugía - Inicio"
                                                v-model="form.InicioCirugia" :error="form.errors.has('InicioCirugia')"
                                                :error-messages="form.errors.get('InicioCirugia')" :readonly="readonly" />
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <v-text-field dense outlined type="datetime-local" label="Cirugía - Fin"
                                                v-model="form.FinCirugia" :error="form.errors.has('FinCirugia')"
                                                :error-messages="form.errors.get('FinCirugia')" :readonly="readonly" />
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <v-text-field dense outlined type="datetime-local" label="Anestesia - Fin"
                                                v-model="form.FinAnestesia" :error="form.errors.has('FinAnestesia')"
                                                :error-messages="form.errors.get('FinAnestesia')"  :readonly="readonly"/>
                                        </v-col>
                                        <v-col cols="12" class="text-right mt-4" v-if="!readMode">
                                            <v-btn class="flash" color="primary"
                                                @click="addRegSanitario('fechas')">Guardar</v-btn>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-tab-item>

                            <!-- Tab 2: Profesionales -->
                            <v-tab-item>
                                <v-card-text>
                                    <v-row dense>
                                        <v-col cols="12" sm="6">
                                            <Cirujanos :form="form" :IdCuenta="atencion.IdCuenta"
                                                :IdProgramacion="atencion.IdProgramacion" :Cirujanos="form.Cirujanos"
                                                formKey="Cirujanos" />
                                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Cirujanos')"
                                                v-html="form.errors.get('Cirujanos')"></div>
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <Anestesiologos :form="form" :IdCuenta="atencion.IdCuenta"
                                                formKey="Anestesiologos" :readonly="readonly" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('Anestesiologos')"
                                                v-html="form.errors.get('Anestesiologos')"  ></div>
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <Enfermeras :form="form" :IdCuenta="atencion.IdCuenta"
                                                :IdProgramacion="atencion.IdProgramacion" :Enfermeras="form.Enfermeras"
                                                formKey="Enfermeras" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('Enfermeras')"
                                                v-html="form.errors.get('Enfermeras')"></div>
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <Tecnicos :form="form" :IdCuenta="atencion.IdCuenta"
                                                :IdProgramacion="atencion.IdProgramacion" :Tecnicos="form.Tecnicos"
                                                formKey="Tecnicos" />
                                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Tecnicos')"
                                                v-html="form.errors.get('Tecnicos')"></div>
                                        </v-col>
                                        <v-col cols="12" class="text-right mt-4" v-if="!readMode" >
                                            <v-btn class="flash" color="primary"  
                                                @click="addRegSanitario('profesionales')">Guardar</v-btn>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-tab-item>

                            <!-- Tab 3: Diagnósticos y Cirugías -->
                            <v-tab-item>
                                <v-card-text>
                                    <v-row dense>
                                        <v-col cols="12" sm="12">
                                            <v-alert color="#BFE3CE" variant="tonal" icon="mdi-doctor">
                                                DIAGNÓSTICOS Y PROCEDIMIENTOS REGISTRADOS POR CIRUJANO
                                            </v-alert>
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <DiagnosticosC :form="form" :IdCuenta="atencion.IdCuenta"
                                                :IdProgramacion="atencion.IdProgramacion"
                                                :DiagnosticosCirujanos="form.DiagnosticosCirujanos"
                                                formKey="DiagnosticosC" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('DiagnosticosC')"
                                                v-html="form.errors.get('DiagnosticosC')"></div>
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <ProcedimientosC :form="form" :IdCuenta="atencion.IdCuenta"
                                                :IdProgramacion="atencion.IdProgramacion"
                                                :ProcedimientosCirujanos="form.ProcedimientosCirujanos"
                                                formKey="ProcedimientosC" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('ProcedimientosC')"
                                                v-html="form.errors.get('ProcedimientosC')"></div>
                                        </v-col>
                                        <v-col cols="12" sm="12">
                                            <v-alert color="#f0e47a" variant="tonal" icon="mdi-doctor">
                                                DIAGNÓSTICOS Y PROCEDIMIENTOS REGISTRADOS POR ANESTESIÓLOGO
                                            </v-alert>
                                        </v-col>
                                        <v-col cols="12">
                                            <Diagnosticos :form="form" formKey="Diagnosticos" :readonly="readonly" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('Diagnosticos')"
                                                v-html="form.errors.get('Diagnosticos')"  ></div>
                                        </v-col>
                                        <v-col cols="12">
                                            <Procedimientos :form="form" formKey="Procedimientos" :readonly="readonly" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('Procedimientos')"
                                                v-html="form.errors.get('Procedimientos')" ></div>
                                        </v-col>
                                        <v-col cols="12">
                                            <v-select dense outlined :items="tiposAnestesia" label="Anestesia aplicada" hide-details="auto"
                                                v-model="form.IdTipoAnestesiaAplicada"
                                                :error="form.errors.has('IdTipoAnestesiaAplicada')"
                                                :error-messages="form.errors.get('IdTipoAnestesiaAplicada')" 
                                                 class="custom-textarea" :readonly="readonly" />
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <v-textarea dense outlined rows="2" label="Inducción" hide-details="auto"
                                                v-model="form.Induccion" :error="form.errors.has('Induccion')"
                                                :error-messages="form.errors.get('Induccion')"
                                                class="custom-textarea" :readonly="readonly" />
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <v-textarea dense outlined rows="2" label="Mantenimiento" hide-details="auto"
                                                v-model="form.Mantenimiento" :error="form.errors.has('Mantenimiento')"
                                                :error-messages="form.errors.get('Mantenimiento')"
                                                class="custom-textarea"  :readonly="readonly"/>
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <v-textarea dense outlined rows="2" label="Indicaciones" hide-details="auto"
                                                v-model="form.Indicaciones" :error="form.errors.has('Indicaciones')"
                                                :error-messages="form.errors.get('Indicaciones')"
                                                class="custom-textarea" :readonly="readonly" />
                                        </v-col>
                                        <v-col cols="12" sm="6">
                                            <v-textarea dense outlined rows="2" label="Recuperación post anestésica" hide-details="auto"
                                                v-model="form.RecuperacionPostAnestesica"
                                                :error="form.errors.has('RecuperacionPostAnestesica')"
                                                :error-messages="form.errors.get('RecuperacionPostAnestesica')" 
                                                class="custom-textarea" :readonly="readonly"/>
                                        </v-col>
                                        <v-col cols="12" sm="12">
                                            <v-textarea dense outlined rows="2" label="Condiciones al abandonar SOP" hide-details="auto"
                                                v-model="form.CondicionAbandonarSop"
                                                :error="form.errors.has('CondicionAbandonarSop')"
                                                :error-messages="form.errors.get('CondicionAbandonarSop')"
                                                class="custom-textarea" :readonly="readonly" />
                                        </v-col>
                                        <v-col cols="12" sm="12"  v-if="!readMode">
                                            <Estancia :IdAtencion="atencion.IdAtencion" ref="Estancia" />
                                        </v-col>
                                        <v-col cols="12" class="text-right mt-4" v-if="!readMode">
                                            <v-btn class="flash" color="primary"
                                                @click="addRegSanitario('datos')" >Guardar</v-btn> </v-col>

                                    </v-row>
                                </v-card-text>
                            </v-tab-item>
                        </v-tabs-items>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                    :disabled="loadingForm">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import { mapState } from 'vuex'
import Cirujanos from '../ReporteAnestesiologo/Cirujano.vue'
import Anestesiologos from '../ReporteAnestesiologo/Anestesiologo.vue'
import Enfermeras from '../ReporteAnestesiologo/Enfermeros.vue'
import Tecnicos from '../ReporteAnestesiologo//TecEnfermeros.vue'
import Diagnosticos from '../ReporteAnestesiologo/Diagnosticos.vue'
import DiagnosticosC from '../ReporteAnestesiologo/DiagnosticosC.vue'
import Procedimientos from '../ReporteAnestesiologo/Procedimientos.vue'
import ProcedimientosC from '../ReporteAnestesiologo/ProcedimientosC.vue'
import Derivacion from '@moduleEmer/components/Estancia/Index.vue'
//import Estancia from './EstanciaForm.vue'
import Estancia from '../Estancia/Index.vue'

//import NotaIngreso from '../../views/atencion/notas.vue'


export default {
    props: {
        // atencion: { type: Object, default: () => { } },
        // IdAtencion: { type: Number },
        // Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
        // programacion: {
        //     type: Object,
        //     required: true,
        // },
        IdProgramacion: {
            type: Number,
            required: true
        },
        // programacion: {
        //     type: Object,
        //     required: true,
        // },
    },
    components: {
        Cirujanos,
        Anestesiologos,
        Enfermeras,
        Tecnicos,
        Diagnosticos,
        DiagnosticosC,
        Procedimientos,
        ProcedimientosC,
        Estancia,
        Derivacion
        //  NotaIngreso,

    },
    data() {
        return {
            icon: 'mdi-file-document-multiple',
            title: 'Reporte Anestesiólogo',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/cqx/reporte-anestesiologo',
            // readonly: false,
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña
            formProgramacion: [],

            form: new Form({
                IdReporteAnestesiologo: null,
                IdProgramacion: null,
                IdAtencion: null,
                UltimoAnestEnSala: false,
                IdUltimoAnestesiologo: null,
                IdTipoAnestesiaAplicada: null,
                OtraAnestesiaAplicada: null,
                Induccion: null,
                Mantenimiento: null,
                RecuperacionPostAnestesica: null,
                CondicionAbandonarSop: null,
                Indicaciones: null,
                IdDestinoPaciente: null,
                IdServicioDestino: null,
                OtroDestinoPaciente: null,
                idFuenteFinanciamiento: null,



                InicioAnestesia: null,
                FinAnestesia: null,
                InicioCirugia: null,
                FinCirugia: null,
                Enfermeras: [],
                Tecnicos: [],
                Cirujanos: [],
                Anestesiologos: [],
                Procedimientos: [],
                ProcedimientosC: [],
                Diagnosticos: [],
                DiagnosticosC: [],
                DiagnosticosCirujanos: [],

            }),
            // Flags to enable fields one by one
            isInicioAnestesiaEnabled: true,
            isInicioCirugiaEnabled: false,
            isFinCirugiaEnabled: false,
            isFinAnestesiaEnabled: false,
            meta: {

                tiposRespiracion: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            index: null,
            action: null,

            ingreso: {},


        }
    },
    mounted() {
  console.log('🔍 readMode recibido:', this.readMode)
},
    computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,

            //  programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,

            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,

            evoluciones: (state) => state.emergencia.atencion.evoluciones || [], // <- Asegurar que existe

            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }
        }),

    },

    methods: {
        // async obtenerUltimaFecha() {
        //     // console.log('Obteniendo última fecha...');


        //     try {
        //         const response = await axios.get('/cqx/ultima-fecha-anestesiologo');
        //         let registro = response.data.data;
        //         if (registro) {
        //             const itemTmp = {

        //                 InicioCirugia: this.$moment(registro.InicioCirugia).isValid()
        //                     ? this.$moment(registro.InicioCirugia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //                 FinCirugia: this.$moment(registro.FinCirugia).isValid()
        //                     ? this.$moment(registro.FinCirugia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //             };
        //             this.form.InicioCirugia = itemTmp.InicioCirugia;
        //             this.form.FinCirugia = itemTmp.FinCirugia;
        //             //  console.log('Fechas asignadas:', itemTmp);
        //         } else {
        //             this.$toast.error('No se encontró registro válido');
        //         }
        //     } catch (error) {
        //         this.$toast.error('Hubo un error al obtener la última fecha');
        //         console.error(error);
        //     }
        // },
        goReport(item) {
            console.log('Item recibido en goReport:', item); // Aquí inspeccionas el objeto completo

            if (!item || !item.IdReporteAnestesiologo) {
                alert('ID del reporte no disponible');
                return;
            }

            const url = `${this.apiResource}/${item.IdReporteAnestesiologo}/report`;
            window.open(url, '_blank');
        },
        navigateTo(path) {

            const programacion = this.formProgramacion;

            // Lista de campos obligatorios
            const camposObligatorios = [
                'Induccion',
                'Mantenimiento',
                'Indicaciones',
                'RecuperacionPostAnestesica',
                'CondicionAbandonarSop',
                // 'IdDestinoPaciente',
                'DiagnosticosCirujanos',
                'ProcedimientosCirujanos',
                'Cirujanos',
                'Enfermeras',
                'Tecnicos',
                'InicioAnestesia',
                'FinAnestesia',
                'InicioCirugia',
                'FinCirugia'
            ];

            const todosCompletos = camposObligatorios.every(campo => {
                const valor = programacion[campo];
                if (Array.isArray(valor)) {
                    return valor.length > 0;
                }
                return valor !== null && valor !== '' && valor !== undefined;
            });
            if (todosCompletos) {
                const currentRoute = this.$router.currentRoute;
                if (currentRoute.name !== path) {
                    this.$router.replace({ name: path });
                }
            } else {
                this.$toast('error', 'Por favor completar todos los datos para derivar');
            }
        },

        async addRegSanitario(tipo) {
            if (tipo == 'fechas') {
                this.saveFechas();
            }
            if (tipo == 'profesionales') {
                this.saveProfesionales();
            }
            if (tipo == 'datos') {
                this.saveDatos();
            }
        },
        async saveFechas() {
            const data = {
                InicioAnestesia: this.form.InicioAnestesia,
                InicioCirugia: this.form.InicioCirugia,
                FinCirugia: this.form.FinCirugia,
                FinAnestesia: this.form.FinAnestesia,
                IdReporteAnestesiologo: this.form.IdReporteAnestesiologo
            };
            try {
                const response = await axios.post('/cqx/guardar-fechas', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form,
                    }
                });
                this.$toast('success', 'Fechas Registradas!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })

                // console.log('response', response);
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },

        async saveProfesionales() {
            const validAnestesiologos = this.form.Anestesiologos.filter(anestesiologo =>
                anestesiologo.IdEmpleado && anestesiologo.Rol
            );
            if (validAnestesiologos.length === 0) {
                this.$toast.error('Debe agregar al menos un anestesiologo con IdEmpleado y Rol válidos.');
                return; // Detener la ejecución si no hay anestesiologos válidos
            }
            const data = {
                Anestesiologos: validAnestesiologos, // Solo los anestesiologos válidos
                IdReporteAnestesiologo: this.form.IdReporteAnestesiologo
            };

            try {
                const response = await axios.post('/cqx/guardar-profesionales', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form, // Actualizar el formulario con los datos nuevos
                    }
                });
                this.$toast('success', 'Anestesiologo guardado correctamente.!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                // console.log('response', response); // Ver la respuesta del servidor
            } catch (error) {
                this.$toast.error('Hubo un error al guardar los anestesiologos.');
                console.error(error);
            }
        },


        async saveDatos() {
            const data = {
                IdTipoAnestesiaAplicada: this.form.IdTipoAnestesiaAplicada,
                Procedimientos: this.form.Procedimientos,
                Diagnosticos: this.form.Diagnosticos,
                Induccion: this.form.Induccion,
                Mantenimiento: this.form.Mantenimiento,
                Indicaciones: this.form.Indicaciones,
                RecuperacionPostAnestesica: this.form.RecuperacionPostAnestesica,
                CondicionAbandonarSop: this.form.CondicionAbandonarSop,
                //   IdDestinoPaciente: this.form.IdDestinoPaciente,
                IdReporteAnestesiologo: this.form.IdReporteAnestesiologo
            };
            try {
                const response = await axios.post('/cqx/guardar-datos', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form,
                    }
                });
                this.$toast('success', 'Datos guardado correctamente.!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                this.close()
                //  console.log('response', response);
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },
        enableInicioCirugia() {
            // if (this.form.InicioAnestesia) {
            //     this.isInicioCirugiaEnabled = true;
            // }
        },
        // Enable Cirugía - Fin after Cirugía - Inicio is selected
        enableFinCirugia() {
            // if (this.form.InicioCirugia) {
            //     this.isFinCirugiaEnabled = true;
            // }
        },
        // Enable Anestesia - Fin after Cirugía - Fin is selected
        enableFinAnestesia() {
            // if (this.form.FinCirugia) {
            //     this.isFinAnestesiaEnabled = true;
            // }
        },

        async open2({ action = 'create', item = null, index = null, mensaje }) {
            // this.currentAction = action;
            // this.currentItem = item;
            // this.currentIndex = index;
            // this.currentMessage = mensaje;
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if (action === 'edit') {
                //this.obtenerUltimaFecha()
            }
            const itemTmp = { ...item };
            itemTmp.InicioAnestesia = this.$moment(itemTmp.InicioAnestesia).isValid()
                ? this.$moment(itemTmp.InicioAnestesia).format('YYYY-MM-DDTHH:mm')
                : null;

            itemTmp.FinAnestesia = this.$moment(itemTmp.FinAnestesia).isValid()
                ? this.$moment(itemTmp.FinAnestesia).format('YYYY-MM-DDTHH:mm')
                : null;
            itemTmp.InicioCirugia = this.$moment(itemTmp.InicioCirugia).isValid()
                ? this.$moment(itemTmp.InicioCirugia).format('YYYY-MM-DDTHH:mm')
                : null;

            itemTmp.FinCirugia = this.$moment(itemTmp.FinCirugia).isValid()
                ? this.$moment(itemTmp.FinCirugia).format('YYYY-MM-DDTHH:mm')
                : null;


            Object.assign(this.form, itemTmp);
            this.formProgramacion = JSON.parse(JSON.stringify(this.form))

        },
        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
            try {
                this.saving = true
                const { data } = await this.form.post(`${this.apiResource}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ANESTESIOLOGO', data.data)
                this.$toast('success', 'Reporte anestesiólogo guardado correctamente');

                //guardo en ls
                const datos = {
                    InicioAnestesia: this.form.InicioAnestesia,
                    FinAnestesia: this.form.FinAnestesia,
                    InicioCirugia: this.form.InicioCirugia,
                    FinCirugia: this.form.FinCirugia
                };
                localStorage.setItem('datosCirugia', JSON.stringify(datos));
                this.$toast('success', 'Reporte anestesiólogo Registrados!')


            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        },
        async onUpdate() {
            try {
                this.saving = true
                const { data } = await this.form.put(`${this.apiResource}/${this.form.IdReporteAnestesiologo}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ANESTESIOLOGO', data.data)
                this.$toast('success', 'Reporte anestesiólogo actualizado correctamente');
                const datos = {
                    InicioAnestesia: this.form.InicioAnestesia,
                    FinAnestesia: this.form.FinAnestesia,
                    InicioCirugia: this.form.InicioCirugia,
                    FinCirugia: this.form.FinCirugia
                };
                localStorage.setItem('datosCirugia', JSON.stringify(datos));

            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        },


        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReporteAnestesiologo}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    //  console.log("1")
                    this.$toast('success', 'Signos Vitales Registrados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    //   console.log("2")

                    this.$toast('success', 'Signos Vitales Actualizados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    //  console.log("3")
                    this.$toast('info', 'Signos Vitales Eliminados!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }

                this.$emit('submited', { item: data.data })

                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaTiposRespiracionForm',
                }
                const { data } = await this.form.get('/cqx/common', { params });
                this.meta = data
                //  this.filteredCondiciones = this.meta.CondicionLaboral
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

<style scoped>
.big-icon-button {
    width: 60px;
    height: 40px;
}

.big-icon-button .v-icon {
    font-size: 36px;
}

/* Estilo base para todas las pestañas */


.custom-tabs .v-tabs-slider {
    background-color: #f0e47a !important;
    /* Color de la línea activa */
    border-bottom-color: transparent;
}

.custom-tab {
    color: black !important;
    /* Color de texto normal */
    border-bottom-color: transparent;
}

.active-tab {
    background-color: white !important;
    /* Fondo del tab activo */
    color: black !important;
    /* Color del texto activo */
    border-bottom-color: transparent;
}

.v-tab.v-tab--active {
    color: black !important;
    background-color: white !important;
    /* opcional */
    border-bottom-color: transparent;
}
.custom-textarea {
    background-color: white;
    border-radius: 4px;
    border: 1px solid #BDBDBD;


}
</style>
