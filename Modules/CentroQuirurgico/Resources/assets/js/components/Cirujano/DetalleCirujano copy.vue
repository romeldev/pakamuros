<template>
    <v-dialog v-model="dialog" width="1200" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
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
            <v-card-text>
                <v-row>

                    <v-col cols="12">
                        <v-row align="center">
                            <v-card-text class="pt-3 pa-0">

                                <v-col cols="12" sm="12">
                                    <v-tabs v-model="tab" background-color="#BFE3CE" dark class="pa-0">
                                        <!-- Tab 1:  -->
                                        <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="text-body-2 font-weight-bold"
                                                    style="color: black;">Fechas</span>
                                            </div>
                                        </v-tab>
                                        <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="text-body-2 font-weight-bold"
                                                    style="color: black;">Profesionales de la Salud</span>
                                            </div>
                                        </v-tab>
                                        <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="text-body-2 font-weight-bold"
                                                    style="color: black;">Diagnósticos/Cirugías </span>
                                            </div>
                                        </v-tab>
                                        <!-- <v-tab>
                                            <div class="d-flex align-center">
                                                <span class="grey--text">Nota de Ingreso </span>
                                            </div>
                                        </v-tab> -->
                                    </v-tabs>
                                </v-col>
                                <!-- Contenido de las pestañas -->
                                <v-tabs-items v-model="tab">
                                    <!-- Contenido Tab 2: Fecha de Anestesiologia -->
                                    <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-row>
                                                    <v-row align="center" class="pa-4 " elevation="2">
                                                        <!-- InicioAnestesia -->
                                                        <v-col cols="12" sm="6">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="Anestesia - Inicio"
                                                                v-model="form.InicioAnestesia" hide-details="auto"
                                                                :error="form.errors.has('InicioAnestesia')"
                                                                :error-messages="form.errors.get('InicioAnestesia')"
                                                                :disabled="true"></v-text-field>
                                                        </v-col>
                                                        <!-- FinAnestesia -->
                                                        <v-col cols="12" sm="6">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="Anestesia - Fin" v-model="form.FinAnestesia"
                                                                hide-details="auto"
                                                                :error="form.errors.has('FinAnestesia')"
                                                                :error-messages="form.errors.get('FinAnestesia')"
                                                                :disabled="true"></v-text-field>
                                                        </v-col>
                                                        <!-- InicioCirugia -->
                                                        <v-col cols="12" sm="6">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="Cirugía - Inicio" v-model="form.InicioCirugia"
                                                                hide-details="auto"
                                                                :error="form.errors.has('InicioCirugia')"
                                                                :error-messages="form.errors.get('InicioCirugia')"
                                                                :disabled="true"></v-text-field>
                                                        </v-col>
                                                        <!-- FinCirugia -->
                                                        <v-col cols="12" sm="6">
                                                            <v-text-field dense outlined type="datetime-local"
                                                                label="Cirugía - Fin" v-model="form.FinCirugia"
                                                                hide-details="auto"
                                                                :error="form.errors.has('FinCirugia')"
                                                                :error-messages="form.errors.get('FinCirugia')"
                                                                :disabled="true"></v-text-field>
                                                        </v-col>
                                                    </v-row>

                                                </v-row>

                                            </v-row>
                                            <!-- <v-row justify="end" class="mt-4">
                                                <div class="d-flex justify-end">
                                                    <v-btn class="flash" color="primary"
                                                        @click="addRegSanitario('fechas')">Guardar</v-btn>
                                                </div>
                                            </v-row> -->
                                        </v-card-text>
                                    </v-tab-item>
                                    <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-col cols="12 " class="pt-0">
                                                    <v-row>
                                                        <!-- Diagnosticos -->
                                                        <v-col cols="12 " sm="6">
                                                            <Cirujanos :form="form" :IdCuenta="atencion.IdCuenta"
                                                                formKey="Cirujanos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Cirujanos')"
                                                                v-html="form.errors.get('Cirujanos')"></div>
                                                        </v-col>
                                                        <!-- <v-col cols="12 " sm="6">
                                                            <Anestesiologos :form="form" :IdCuenta="atencion.IdCuenta"
                                                                formKey="Anestesiologos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Anestesiologos')"
                                                                v-html="form.errors.get('Anestesiologos')">
                                                            </div>
                                                        </v-col>  -->
                                                        <v-col cols="12" sm="6">
                                                            <Anestesiologos :form="form" :IdCuenta="atencion.IdCuenta"
                                                                :IdProgramacion="atencion.IdProgramacion"
                                                                :Anestesiologos="form.Anestesiologos"
                                                                formKey="Anestesiologos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Anestesiologos')"
                                                                v-html="form.errors.get('Anestesiologos')">
                                                            </div>
                                                        </v-col>

                                                        <!-- <v-col cols="12" sm="6">
                                                            <v-card outlined>
                                                                <v-card-title class="font-weight-bold">
                                                                    ANESTESIÓLOGOS
                                                                </v-card-title>
                                                                <v-card-text class="pa-0">
                                                                    <v-data-table :headers="headers"
                                                                        :items="form.Anestesiologos" class="elevation-1"
                                                                        dense disable-pagination disable-sort
                                                                        hide-default-footer>
                                                                        <template
                                                                            v-slot:item.ApellidosNombres="{ item }">
                                                                            {{ item.ApellidosNombres }}
                                                                        </template>
<template v-slot:item.Rol="{ item }">
                                                                            {{ item.Rol }}
                                                                        </template>
</v-data-table>
</v-card-text>
</v-card>
</v-col> -->
                                                        <v-col cols="12 " sm="6">
                                                            <Enfermeras :form="form" formKey="Enfermeras" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Enfermeras')"
                                                                v-html="form.errors.get('Enfermeras')"></div>
                                                        </v-col>
                                                        <v-col cols="12 " sm="6">
                                                            <Tecnicos :form="form" formKey="Tecnicos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Tecnicos')"
                                                                v-html="form.errors.get('Tecnicos')">
                                                            </div>
                                                        </v-col>
                                                    </v-row>
                                                    <v-row justify="end" class="mt-4">
                                                        <div class="d-flex justify-end">
                                                            <v-btn class="flash" color="primary"
                                                                @click="addRegSanitario('profesionales')">Guardar</v-btn>
                                                        </div>
                                                    </v-row>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-tab-item>
                                    <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-col cols="12 " class="pt-0">
                                                    <v-row>
                                                        <v-col cols="12" sm="6">
                                                            <DiagnosticosC :form="form" :IdCuenta="atencion.IdCuenta"
                                                                :IdProgramacion="atencion.IdProgramacion"
                                                                :DiagnosticosAnestesiologos="form.DiagnosticosAnestesiologos"
                                                                formKey="DiagnosticosC" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('DiagnosticosC')"
                                                                v-html="form.errors.get('DiagnosticosC')">
                                                            </div>
                                                        </v-col>
                                                        <v-col cols="12" sm="6">
                                                            <ProcedimientosC :form="form" :IdCuenta="atencion.IdCuenta"
                                                                :IdProgramacion="atencion.IdProgramacion"
                                                                :ProcedimientosAnestesiologos="form.ProcedimientosAnestesiologos"
                                                                formKey="ProcedimientosC" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('ProcedimientosC')"
                                                                v-html="form.errors.get('ProcedimientosC')">
                                                            </div>
                                                        </v-col>
                                                        <v-col cols="12 " sm="6">
                                                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Diagnosticos')"
                                                                v-html="form.errors.get('Diagnosticos')"></div>
                                                        </v-col>
                                                        <v-col cols="12 " sm="6">
                                                            <Procedimientos :form="form" formKey="Procedimientos" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Procedimientos')"
                                                                v-html="form.errors.get('Procedimientos')">
                                                            </div>
                                                        </v-col>
                                                        <!-- Drenajes -->
                                                        <v-col cols="12" sm="6">
                                                            <Drenajes :form="form" formKey="Drenajes"
                                                                :tiposDrenaje="tiposDrenaje" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('Drenajes')"
                                                                v-html="form.errors.get('Drenajes')"></div>
                                                        </v-col>
                                                        <v-col cols="12" sm="6">
                                                            <v-sheet class="header-box header-azul d-flex py-2 ">
                                                                <span class=" font-weight-bold mr-3 ">HALLAZGOS
                                                                    QUIRÚRGICOS</span>
                                                            </v-sheet>
                                                            <v-sheet class="header-box">
                                                                <span class="header-text"> </span>
                                                            </v-sheet>
                                                            <v-textarea dense outlined rows="1"
                                                                v-model="form.HallazgosQuirurgicos" hide-details="auto"
                                                                :error="form.errors.has('HallazgosQuirurgicos')"
                                                                :error-messages="form.errors.get('HallazgosQuirurgicos')"
                                                                class="custom-textarea"
                                                                placeholder="Escriba los hallazgos quirúrgicos aquí..."></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6">
                                                            <v-sheet class="header-box header-azul d-flex py-2 ">
                                                                <span class=" font-weight-bold mr-3 ">TÉCNICA
                                                                    QUIRÚRGICA</span>
                                                            </v-sheet>
                                                            <v-sheet class="header-box">
                                                                <span class="header-text"> </span>
                                                            </v-sheet>
                                                            <v-textarea dense outlined rows="1"
                                                                v-model="form.ProcedimientoQuirurgico"
                                                                hide-details="auto"
                                                                :error="form.errors.has('ProcedimientoQuirurgico')"
                                                                :error-messages="form.errors.get('ProcedimientoQuirurgico')"
                                                                placeholder="Escriba técnicas quirúrgicas aquí..."></v-textarea>
                                                        </v-col>
                                                        <v-col cols="12" sm="6">
                                                            <span class="header-box header-azul d-flex py-2 ">RECUENTO
                                                                DE
                                                                GASAS</span>
                                                            <thead>
                                                                <tr style="background-color: #124a71; color: white;">
                                                                    <th class="header-box  pa-2">Estado</th>
                                                                    <th class="header-box  pa-2">Observaciones
                                                                    </th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td style="width: 30%;">
                                                                        <v-select dense outlined
                                                                            :items="tiposRecuentoGasas"
                                                                            v-model="form.IdTipoRecuentoGasa"
                                                                            hide-details="auto"
                                                                            :error="form.errors.has('IdTipoRecuentoGasa')"
                                                                            :error-messages="form.errors.get('IdTipoRecuentoGasa')"
                                                                            @change="form.RecuentoGasasObservacion = form.IdTipoRecuentoGasa == 2 ? form.RecuentoGasasObservacion : null">
                                                                        </v-select>
                                                                    </td>
                                                                    <td style="width: 70%;">
                                                                        <v-textarea dense outlined rows="1"
                                                                            label="Observación"
                                                                            v-model="form.RecuentoGasasObservacion"
                                                                            hide-details="auto"
                                                                            :error="form.errors.has('RecuentoGasasObservacion')"
                                                                            :error-messages="form.errors.get('RecuentoGasasObservacion')"
                                                                            :disabled="form.IdTipoRecuentoGasa != 2">
                                                                        </v-textarea>
                                                                    </td>
                                                                </tr>
                                                            </tbody>
                                                        </v-col>
                                                        <!-- Observaciones -->
                                                        <v-col cols="12">
                                                            <v-textarea dense outlined rows="2" label="Observaciones"
                                                                v-model="form.Observaciones" hide-details="auto"
                                                                :error="form.errors.has('Observaciones')"
                                                                :error-messages="form.errors.get('Observaciones')"
                                                                class="custom-textarea"></v-textarea>
                                                        </v-col>
                                                        <!-- Switch de "Tiene muestra quirúrgica" -->
                                                        <v-col cols="12">
                                                            <v-switch dense class="v-custom-switch"
                                                                label="Tiene muestra quirúrgica"
                                                                v-model="form.TieneMuestraQuirurgica"
                                                                hide-details="auto"
                                                                :error="form.errors.has('TieneMuestraQuirurgica')"
                                                                :error-messages="form.errors.get('TieneMuestraQuirurgica')"></v-switch>
                                                        </v-col>
                                                        <v-col cols="12">
                                                            <AnatomiaPatologica ref="AnatomiaPatologica"
                                                                :readonly="readonly" :Atencion="atencion"
                                                                :IdAtencion="atencion.IdAtencion"
                                                                :IdPaciente="atencion.IdPaciente"
                                                                :IdServicio="atencion.IdServicioIngreso"
                                                                :IdMedico="atencion.IdMedicoIngreso"
                                                                :Diagnosticos="diagnosticos" :readMode="readonly"
                                                                v-if="form.TieneMuestraQuirurgica" />
                                                        </v-col>

                                                    </v-row>
                                                    <!-- Aquí agregamos el botón y lo alineamos -->
                                                    <v-row justify="end" class="mt-4">
                                                        <div class="d-flex justify-end">
                                                            <v-btn class="flash" color="primary"
                                                                @click="addRegSanitario('datos')">Guardar</v-btn>
                                                        </div>
                                                    </v-row>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-tab-item>
                                    <!-- <v-tab-item>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-col cols="12 " class="pt-0">
                                                    <v-row>
                                                        <v-col cols="12 ">
                                                            <NotaIngreso :form="form" formKey="NotaIngreso" />
                                                            <div class="red--text text-caption ml-3"
                                                                v-if="form.errors.has('NotaIngreso')"
                                                                v-html="form.errors.get('NotaIngreso')"></div>
                                                        </v-col>
                                                    </v-row>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-tab-item> -->
                                </v-tabs-items>
                            </v-card-text>
                        </v-row>
                    </v-col>
                </v-row>
                <v-row>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <!-- <v-btn color="success" @click="onUpdate()" :loading="saving"
                    v-if="form.IdReporteAnestesiologo">Actualizar</v-btn>  -->
                <!-- <v-btn color="primary" dark @click="onSave()" :loading="saving"
                    v-if="!form.IdReporteAnestesiologo">Guardar</v-btn>  -->

                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                    :disabled="loadingForm">Eliminar</v-btn>
                <!-- <v-btn color="success" @click="onUpdate()" v-if="action == 'edit'" :loading="saving"
                    :disabled="loadingForm">Actualizar</v-btn> -->

            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import { mapState } from 'vuex'
import Cirujanos from '../ReporteCirujano/Cirujano.vue'
import Anestesiologos from '../ReporteCirujano/Anestesiologo.vue'
import Enfermeras from '../ReporteCirujano/Enfermeros.vue'
import Tecnicos from '../ReporteCirujano/TecEnfermeros.vue'
import Diagnosticos from '../ReporteCirujano/Diagnosticos.vue'
import DiagnosticosC from '../ReporteCirujano/DiagnosticosC.vue'
import Procedimientos from '../ReporteCirujano/Procedimientos.vue'
import ProcedimientosC from '../ReporteCirujano/ProcedimientosC.vue'
import Drenajes from '../ReporteCirujano/Drenajes.vue'
import AnatomiaPatologica from '@moduleAnatoPato/components/Solicitudes/Index.vue'




export default {
    props: {
        // atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        // Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
        IdProgramacion: {
            type: Number,
            required: true
        },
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
        Drenajes,
        AnatomiaPatologica


    },
    data() {
        return {
            icon: 'mdi-file-document-multiple',
            title: 'Reporte Cirugía',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/cqx/reporte-cirujano',
            IdProgramacion: null,
            // readonly: false,
            tabdos: 0,
            tabtres: 0,
            tab: 0, // Inicia en la primera pestaña
            headers: [
                { text: 'Nombre', value: 'ApellidosNombres' },
                { text: 'Rol', value: 'Rol' },
            ],




            form: new Form({
                InicioAnestesia: null,
                FinAnestesia: null,
                InicioCirugia: null,
                FinCirugia: null,


                IdReporteCirujano: null,
                IdProgramacion: null,
                IdAtencion: null,
                HallazgosQuirurgicos: null,
                ProcedimientoQuirurgico: null,
                IdTipoRecuentoGasa: null,
                RecuentoGasasObservacion: null,
                TieneMuestraQuirurgica: false,
                Observaciones: null,
                Cirujanos: [],
                Anestesiologos: [],
                Diagnosticos: [],
                DiagnosticosC: [],
                Procedimientos: [],
                ProcedimientosC: [],
                Drenajes: [],
                Enfermeras: [],
                Tecnicos: [],
                 DiagnosticosAnestesiologos: [],
                BuscarPor: 'NroCuenta',
                generating: false,
                showAnatomiaFormulario: false, // Control para mostrar el formulario


                IdDocumento: null,
                TieneFirmas: false,

            }),
            // Flags to enable fields one by one
            generating: false,

            loadingMeta: false,
            loadedMeta: false,

            index: null,
            action: null,

            ingreso: {},


        }
    },
    computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,

            //  programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,
            tiposDrenaje: state => state.cqx.meta.tiposDrenaje,


            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,
            tiposRecuentoGasas: state => state.cqx.meta.tiposRecuentoGasas,


            evoluciones: (state) => state.emergencia.atencion.evoluciones || [], // <- Asegurar que existe

            atencion: (state) => state.cqx.atencion.data,
            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }
        }),

    },
    watch: {
        'reporteCirujano': {
            deep: true,
            immediate: true,
            handler(value) {
                if (value?.IdReporteCirujano) {
                    this.form.fill(value)
                } else {
                    this.form.reset()
                    this.form.IdProgramacion = this.programacion.IdProgramacion
                }
            },
        }
    },



    methods: {
        // async obtenerUltimaFecha() {
        //     // console.log('Obteniendo última fecha...');


        //     try {
        //         const response = await axios.get('/cqx/ultima-fecha');
        //         let registro = response.data.data;
        //         if (registro) {
        //             const itemTmp = {
        //                 InicioAnestesia: this.$moment(registro.InicioAnestesia).isValid()
        //                     ? this.$moment(registro.InicioAnestesia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //                 FinAnestesia: this.$moment(registro.FinAnestesia).isValid()
        //                     ? this.$moment(registro.FinAnestesia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //                 InicioCirugia: this.$moment(registro.InicioCirugia).isValid()
        //                     ? this.$moment(registro.InicioCirugia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //                 FinCirugia: this.$moment(registro.FinCirugia).isValid()
        //                     ? this.$moment(registro.FinCirugia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //             };
        //             this.form.InicioAnestesia = itemTmp.InicioAnestesia;
        //             this.form.FinAnestesia = itemTmp.FinAnestesia;
        //             this.form.InicioCirugia = itemTmp.InicioCirugia;
        //             this.form.FinCirugia = itemTmp.FinCirugia;
        //              console.log('Fechas asignadas:', itemTmp);
        //         } else {
        //             this.$toast.error('No se encontró registro válido');
        //         }
        //     } catch (error) {
        //         this.$toast.error('Hubo un error al obtener la última fecha');
        //         console.error(error);
        //     }
        // },
        
        async obtenerUltimaFecha() {
            console.log('ID de Programación:', this.IdProgramacion);
            try {
                const response = await axios.get('/cqx/ultima-fecha', {
                    params: {
                        IdProgramacion: this.IdProgramacion, // asegúrate de que esta variable tenga valor
                    },
                });

                let registro = response.data.data;
                if (registro) {
                    const itemTmp = {
                        InicioAnestesia: this.$moment(registro.InicioAnestesia).isValid()
                            ? this.$moment(registro.InicioAnestesia).format('YYYY-MM-DDTHH:mm')
                            : null,
                        FinAnestesia: this.$moment(registro.FinAnestesia).isValid()
                            ? this.$moment(registro.FinAnestesia).format('YYYY-MM-DDTHH:mm')
                            : null,
                        InicioCirugia: this.$moment(registro.InicioCirugia).isValid()
                            ? this.$moment(registro.InicioCirugia).format('YYYY-MM-DDTHH:mm')
                            : null,
                        FinCirugia: this.$moment(registro.FinCirugia).isValid()
                            ? this.$moment(registro.FinCirugia).format('YYYY-MM-DDTHH:mm')
                            : null,
                    };

                    this.form.InicioAnestesia = itemTmp.InicioAnestesia;
                    this.form.FinAnestesia = itemTmp.FinAnestesia;
                    this.form.InicioCirugia = itemTmp.InicioCirugia;
                    this.form.FinCirugia = itemTmp.FinCirugia;

                    console.log('Fechas asignadas:', itemTmp);
                } else {
                    this.$toast.error('No se encontró registro válido');
                }
            } catch (error) {
                this.$toast.error('Hubo un error al obtener la última fecha');
                console.error(error);
            }
        },


        //         async obtenerUltimaFechaa() {
        //     console.log('Obteniendo última fecha...');

        //     // Asumiendo que tienes el IdProgramacion en alguna variable como `this.form.IdProgramacion`
        //     const idProgramacion = this.form.IdProgramacion;

        //     if (!idProgramacion) {
        //         this.$toast.error('IdProgramacion es necesario');
        //         return;
        //     }

        //     try {
        //         // Enviar IdProgramacion como parámetro en la solicitud GET
        //         const response = await axios.get('/cqx/ultima-fecha', {
        //             params: { IdProgramacion: idProgramacion }  // Pasar IdProgramacion aquí
        //         });

        //         let registro = response.data.data;
        //         if (registro) {
        //             const itemTmp = {
        //                 InicioAnestesia: this.$moment(registro.InicioAnestesia).isValid()
        //                     ? this.$moment(registro.InicioAnestesia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //                 FinAnestesia: this.$moment(registro.FinAnestesia).isValid()
        //                     ? this.$moment(registro.FinAnestesia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //                 InicioCirugia: this.$moment(registro.InicioCirugia).isValid()
        //                     ? this.$moment(registro.InicioCirugia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //                 FinCirugia: this.$moment(registro.FinCirugia).isValid()
        //                     ? this.$moment(registro.FinCirugia).format('YYYY-MM-DDTHH:mm')
        //                     : null,
        //             };
        //             this.form.InicioAnestesia = itemTmp.InicioAnestesia;
        //             this.form.FinAnestesia = itemTmp.FinAnestesia;
        //             this.form.InicioCirugia = itemTmp.InicioCirugia;
        //             this.form.FinCirugia = itemTmp.FinCirugia;

        //             console.log('Fechas asignadas:', itemTmp);
        //         } else {
        //             this.$toast.error('No se encontró registro válido');
        //         }
        //     } catch (error) {
        //         this.$toast.error('Hubo un error al obtener la última fecha');
        //         console.error(error);
        //     }
        // },

        async addRegSanitario(tipo) {

            if (tipo == 'profesionales') {
                this.saveProfesionales();
            }
            if (tipo == 'datos') {
                this.saveDatos();
            }
            if (tipo == 'fechas') {
                this.saveFechas();
            }
        },
        async saveFechas() {
            const data = {
                InicioCirugia: this.form.InicioCirugia,
                FinCirugia: this.form.FinCirugia,
                IdReporteCirujano: this.form.IdReporteCirujano
            };
            try {
                const response = await axios.post('/cqx/guardar-fechas-cirujano', data);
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
            //  console.log("IdReporteCirujano antes de enviar:", this.form.IdReporteCirujano);

            const validCirujanos = this.form.Cirujanos.filter(cirujano =>
                cirujano.IdEmpleado && cirujano.Rol
            );
            const validEnfermeras = this.form.Enfermeras.filter(enfermera =>
                enfermera.IdEmpleado && enfermera.Rol
            );
            const validTecnicos = this.form.Tecnicos.filter(tecnico =>
                tecnico.IdEmpleado && tecnico.Rol
            );
            const data = {
                Cirujanos: validCirujanos,
                Enfermeras: validEnfermeras,
                Tecnicos: validTecnicos,
                IdReporteCirujano: this.form.IdReporteCirujano
            };
            // console.log("Datos a enviar cirujano:", data);

            try {
                const response = await axios.post('/cqx/guardar-profesionalescirujanos', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form,
                    }
                });
                this.$toast('success', 'Profesionales guardados correctamente.!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('response', response); // Ver la respuesta del servidor
            } catch (error) {
                this.$toast.error('Hubo un error al guardar los profesionales.');
                console.error(error);
            }
        },
        async saveDatos() {
            const data = {
                Diagnosticos: this.form.Diagnosticos,
                Procedimientos: this.form.Procedimientos,
                Drenajes: this.form.Drenajes,
                HallazgosQuirurgicos: this.form.HallazgosQuirurgicos,
                ProcedimientoQuirurgico: this.form.ProcedimientoQuirurgico,
                IdTipoRecuentoGasa: this.form.IdTipoRecuentoGasa,
                RecuentoGasasObservacion: this.form.RecuentoGasasObservacion,
                Observaciones: this.form.Observaciones,
                TieneMuestraQuirurgica: this.form.TieneMuestraQuirurgica,
                // AnatomiaPatologica: this.form.AnatomiaPatologica,
                IdReporteCirujano: this.form.IdReporteCirujano

            };
            try {
                const response = await axios.post('/cqx/guardar-datoscirujano', data);
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form,
                    }
                });
                this.$toast('success', 'Datos guardado correctamente.!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('response', response);
            } catch (error) {
                this.$toast.error('Hubo un error al guardar las fechas');
                console.error(error);
            }
        },


        showFormulario() {
            if (this.form.TieneMuestraQuirurgica) {
                this.showAnatomiaFormulario = true;
            }
        },

        signDoc() {
            this.$refs.Firma.open(this.form.IdDocumento)
        },

        async generateDoc() {
            try {
                this.generating = true
                const { data } = await this.form.get(`${this.apiResource}/${this.form.IdReporteCirujano}/generate`)
                this.$toast('success', 'Documento generado correctamente');
                this.$store.commit('cqx/atencion/SET_DOC_REPORTE_CIRUJANO', data.data)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al generar documento');
            } finally {
                this.generating = false
            }
        },

        showDoc() {
            const url = `${this.apiResource}/${this.form.IdReporteCirujano}/documento`
            window.open(url, '_blank')
        },
        goReport() {
            const url = `${this.apiResource}/${this.form.IdReporteCirujano}/report`
            window.open(url, '_blank')
        },

        async open2({ action = 'create', item = null, index = null, mensaje }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.IdProgramacion = item.IdProgramacion
            if (action === 'edit') {
                this.obtenerUltimaFecha()
            }
            this.form.IdReporteCirujano = item.IdReporteCirujano
            const itemTmp = { ...item };
            itemTmp.InicioCirugia = this.$moment(itemTmp.InicioCirugia).isValid()
                ? this.$moment(itemTmp.InicioCirugia).format('YYYY-MM-DDTHH:mm')
                : null;

            itemTmp.FinCirugia = this.$moment(itemTmp.FinCirugia).isValid()
                ? this.$moment(itemTmp.FinCirugia).format('YYYY-MM-DDTHH:mm')
                : null;
            Object.assign(this.form, itemTmp);
            // console.log('Anestesiologos recibidos:', item.Anestesiologos)
            //  this.form.Anestesiologos = item.Anestesiologos || []
        },

        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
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

        async onUpdate() {
            try {
                this.saving = true
                const { data } = await this.form.put(`${this.apiResource}/${this.form.IdReporteCirujano}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_CIRUJANO', data.data)
                this.$toast('success', 'Reporte Cirujano actualizado correctamente');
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
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReporteCirujano}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Signos Vitales Registrados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Signos Vitales Actualizados!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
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
.v-custom-switch {
    margin-top: 0;
}

.header-box {
    background-color: #124A71;
    /* Fondo blanco */
    padding: 8px;
    border-radius: 4px;
    text-align: center;
    font-weight: bold;
    border: 1px solid #BDBDBD;
    height: 32px;
}

/* Cabecera Azul */
.header-azul {
    background-color: white;
    font-weight: 700 !important;
    color: rgba(0, 0, 0, 0.6);
    font-family: "Roboto", sans-serif;

}

.custom-textarea {
    background-color: white;
    border-radius: 4px;
    border: 1px solid #BDBDBD;


}

.custom-sheet {
    /* Degradado suave */
    box-shadow:
        0px 10px 20px rgba(0, 0, 0, 0.5),
        /* Sombra principal abajo */
        0px 4px 6px rgba(255, 255, 255, 0.1) inset,
        /* Luz interna para brillo */
        0px -3px 8px rgba(255, 255, 255, 0.2);
    /* Sombra superior para efecto elevado */
    border: 2px solid rgba(255, 255, 255, 0.3);
    /* Borde con brillo */
    border-radius: 12px;
    /* Bordes redondeados */
    transition: all 0.3s ease-in-out;
    /* Suaviza la animación */
}

/* Efecto flotante al pasar el mouse */
.custom-sheet:hover {
    transform: translateY(-7px);
    /* Se eleva un poco */
    box-shadow:
        0px 14px 25px rgba(0, 0, 0, 0.6),
        /* Sombra más intensa al elevarse */
        0px 6px 8px rgba(255, 255, 255, 0.15) inset,
        0px -3px 8px rgba(255, 255, 255, 0.3);
}

.fixed-overlay-sheet {
    background: linear-gradient(90deg, rgba(224, 235, 228, 0.8), rgba(111, 193, 141, 0.8));
    /* Verde translúcido */
    box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.6);
    /* Sombra más intensa para alto relieve */
    border-radius: 12px;
    /* Bordes redondeados */
    border: 5px solid rgba(255, 255, 255, 0.014);
    /* Borde con brillo */
    padding: 16px;
    backdrop-filter: blur(20px);
    /* Efecto de difuminado en el fondo */

    z-index: 20;
    /* Para que se superponga */
}
</style>