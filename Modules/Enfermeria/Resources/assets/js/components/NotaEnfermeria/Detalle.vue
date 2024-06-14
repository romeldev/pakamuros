
<template>
    <v-dialog v-model="dialog" width="780" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">

                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab1">S (Subjetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab2">O (Objetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab3">A (Análisis)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab4">P (Plan)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab5">I (Intervenciones)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab6">E (Evolución)</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div id="tab1" class="tab-pane fade show active">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">S (Datos Subjetivos)</span>
                            <v-card-text>
                                <textarea rows="10"
                                    style="width: 100%; resize: vertical; background-color: white; border: 2px solid black; overflow-y: scroll;"
                                    label="Texto" v-model="form.DatosSubjetivos" hide-details="auto"
                                    :error="form.errors.has('DatosSubjetivos')"
                                    :error-messages="form.errors.get('DatosSubjetivos')">
                                </textarea>
                            </v-card-text>
                            <div class="d-flex justify-end">
                                <v-btn class="flash" color="primary"
                                    @click="addRegSanitario('subjetivos')">Guardar</v-btn>
                            </div>
                        </v-card>
                    </div>

                    <div id="tab2" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">O (Datos Objetivos)</span>
                            <v-card-text>
                                <textarea rows="10"
                                    style="width: 100%; resize: vertical; background-color: white; border: 2px solid black; overflow-y: scroll;"
                                    label="Texto" v-model="form.DatosObjetivos" hide-details="auto"
                                    :error="form.errors.has('DatosObjetivos')"
                                    :error-messages="form.errors.get('DatosObjetivos')">
                                </textarea>
                            </v-card-text>
                            <div class="d-flex justify-end">
                                <v-btn class="flash" color="primary"
                                    @click="addRegSanitario('objetivos')">Guardar</v-btn>
                            </div>
                        </v-card>
                    </div>

                    <div id="tab3" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">A (ANÁLISIS - DIAGNOSTICOS DE ENFERMERIA)</span>
                            <v-card-text>
                                <div class="d-flex align-center">
                                    <v-text-field v-model="form.DescricionDiag" label="Ingresar diagnostico"
                                        hide-details="auto" :error="form.errors.has('DescricionDiag')"
                                        :error-messages="form.errors.get('DescricionDiag')"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-btn color="primary" @click="addRegSanitario('analisis')">+ Agregar</v-btn>
                                </div>

                                <div v-for="(item, index) in DescricionDiagList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-text-field v-model="item.descripcion" label="Descripción de la evolución"
                                        hide-details="auto" :error="form.errors.has('DescricionDiag')"
                                        :error-messages="form.errors.get('DescricionDiag')"
                                        style="background-color: white; margin-right: 10px;">
                                    </v-text-field>
                                    <v-btn icon @click="editDescripcion('analisis', item)">
                                        <v-icon>mdi-pencil</v-icon>
                                    </v-btn>
                                    <v-btn icon @click="removeDescripcion('analisis', item)">
                                        <v-icon>mdi-delete</v-icon>
                                    </v-btn>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div>
                    <div id="tab4" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">P (PLAN DE CUIDADOS)</span>
                            <v-card-text>
                                <div class="d-flex align-center">
                                    <v-text-field v-model="form.DescripcionPlan" label="Ingresar Plan de cuidados"
                                        hide-details="auto" :error="form.errors.has('DescripcionPlan')"
                                        :error-messages="form.errors.get('DescripcionPlan')"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-btn color="primary" @click="addRegSanitario('plan')">+ Agregar</v-btn>
                                </div>
                                <br>
                                <div v-for="(item, index) in DescripcionPlanList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-text-field v-model="item.descripcion" label="Descripción de la evolución"
                                        hide-details="auto" style="background-color: white; margin-right: 10px;">
                                    </v-text-field>
                                    <v-btn icon @click="editDescripcion('plan', item)">
                                        <v-icon>mdi-pencil</v-icon>
                                    </v-btn>
                                    <v-btn icon @click="removeDescripcion('plan', item)">
                                        <v-icon>mdi-delete</v-icon>
                                    </v-btn>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div>
                    <div id="tab5" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">I (INTERVENCIONES)</span>
                            <v-card-text>
                                <div class="reg-sanitario-item">
                                    <v-text-field label="Fecha " type="date" :min="this.dateintervencion"
                                        v-model="form.FechaRegistroInter" @change="validofechaInter()"
                                        class="fecha-field"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-text-field label="Hora " type="time" v-model="this.horaintervencion"
                                        @change="validohora()" class="fecha-field"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-text-field v-model="form.DescripcionInterv" label="Ingresar Intervención"
                                        hide-details="auto" class="descripcion-field"
                                        :error="form.errors.has('DescripcionInterv')"
                                        :error-messages="form.errors.get('DescripcionInterv')"
                                        style="background-color: white; margin-left: 0;"></v-text-field>
                                    <v-btn color="primary" @click="addRegSanitario('intervenciones')">+ Agregar</v-btn>
                                </div>

                                <div v-for="(item, index) in DescripcionIntervList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-text-field label="Fecha " type="date" :min="minDateApertura" v-model="item.fecha"
                                        class="fecha-field"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-text-field label="Hora " type="time" v-model="form.HoraApertura"
                                        @change="validohora()" class="fecha-field"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-text-field label="Ingresar evolución de la intervenciones" hide-details="auto"
                                        :error="form.errors.has('DescripcionInterv')"
                                        :error-messages="form.errors.get('DescripcionInterv')"
                                        v-model="item.descripcion" class="descripcion-field"
                                        style="background-color: white; margin-left: 0;"></v-text-field>
                                    <v-btn icon @click="editDescripcion('intervencion', item)">
                                        <v-icon>mdi-pencil</v-icon>
                                    </v-btn>
                                    <v-btn icon @click="removeDescripcion('intervencion', item)">
                                        <v-icon>mdi-delete</v-icon>
                                    </v-btn>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div>
                    <div id="tab6" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">E (EVALUACIÓN DE LAS INTERVENCIONES EJECUTADAS)</span>
                            <v-card-text>
                                <div class="d-flex align-center  justify-space-between my-2">
                                    <v-text-field label="Fecha " type="date" v-model="form.FechaRegistroEvol"
                                        @change="validofechaEvol()"
                                        style="background-color: white; margin-right: 20px;"></v-text-field>
                                    <v-text-field label="Hora " type="time" v-model="form.HoraApertura"
                                        @change="validohora()" class="fecha-field"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-text-field v-model="form.DescripcionEvol"
                                        label="Ingresar evolución de la intervenciones" hide-details="auto"
                                        :error="form.errors.has('DescripcionEvol')"
                                        :error-messages="form.errors.get('DescripcionEvol')"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-btn color="primary" @click="addRegSanitario('evolucion')">+ Agregar</v-btn>
                                </div>

                                <div v-for="(item, index) in DescripcionEvolList" :key="index"
                                    class="d-flex align-center my-1">
                                    <v-text-field label="Fecha " type="date" v-model="item.fecha"
                                        style="background-color: white; margin-right: 20px;"></v-text-field>
                                    <v-text-field label="Hora " type="time" v-model="form.HoraApertura"
                                        @change="validohora()" class="fecha-field"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <v-text-field label="Ingresar evolución de la intervenciones" hide-details="auto"
                                        :error="form.errors.has('DescripcionEvol')"
                                        :error-messages="form.errors.get('DescripcionEvol')" v-model="item.descripcion"
                                        style="background-color: white; margin-right: 10px;"></v-text-field>
                                    <div>
                                        <v-btn icon @click="editDescripcion('evolucion', item)">
                                            <v-icon>mdi-pencil</v-icon>
                                        </v-btn>
                                        <v-btn icon @click="removeDescripcion('evaluacion', item)">
                                            <v-icon>mdi-delete</v-icon>
                                        </v-btn>
                                    </div>
                                </div>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                                    :disabled="loadingForm">
                                    <v-icon left>fa-lock</v-icon>
                                    CERRAR NOTA DE ENFERMERIA</v-btn>
                                <v-btn color="orange lighten-1" @click="cerrarnotaenfermeria()" v-if="action == 'edit'"
                                    :loading="saving" :disabled="loadingForm">
                                    <v-icon left>fa-lock</v-icon>
                                    CERRAR NOTA DE ENFERMERIA</v-btn>
                                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                                    :disabled="loadingForm">Eliminar</v-btn>
                            </v-card-actions>
                        </v-card>
                    </div>
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>
<script>

import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'APERTURA - NOTA DE ENFERMERIA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/notas-enfermeria',
            currentAction: '',
            currentItem: null,
            currentIndex: null,
            currentMessage: '',
            cont: -1,
            contanalisis: 0,
            contplan: -1,
            contintervanciones: -1,
            contevaluacion: -1,
            minDateApertura: '',
            fechaaperturaintervenciones: null,

            dateintervencion: null,
            horaintervencion: null,
            today: this.getTodayDate(),
            form: new Form({
                FechaApertura: null,
                IdResponsable: null,
                DescricionDiag: null,
                DescripcionPlan: null,
                DescripcionInterv: null,
                DescripcionEvol: null,
                DatosSubjetivos: null,
                DatosObjetivos: null,
                IdNota: null,
                FechaRegistroInter: this.getTodayDate(),
                FechaRegistroEvol: this.getTodayDate(),
                HoraApertura: this.obtenghoraactual(),
                // IdServicio: null,
            }),
            fechaInvalida: false,
            index: null,
            action: null,
            //  Descripcion: '',
            DescricionDiag: '',
            DescripcionPlan: '',
            DescripcionInterv: '',
            DescripcionEvol: '',
            FechaRegistroInter: '',
            FechaRegistroEvol: '',

            DescricionDiagList: [],
            DescripcionIntervList: [],
            // DescripcionEvol: [],
            DescripcionPlanList: [],
            DescripcionEvolList: [],

        }
    },
    computed: {
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
        }),

        edadDias() {
            let tipoEdad = this.ingreso.IdTipoEdad
            let edad = this.isNull(this.ingreso.Edad) ? 0 : parseInt(this.ingreso.Edad)
            if (isNaN(edad)) edad = 0

            if (!this.isNull(tipoEdad)) {
                if (tipoEdad == 1) { //anios
                    return edad * 365
                }
                if (tipoEdad == 2) { //mes
                    return edad * 30
                }
                if (tipoEdad == 3) { //dias
                    return edad
                }
            }
            return 0
        },

        loadingForm() {
            return (this.loadingMeta || this.loading);
        },
    },

    methods: {
        getTodayDate() {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        },
        validohora() {
            let horaval = this.form.HoraApertura; //obtengo lo que escribo de la hora
            if (horaval > this.obtenghoraactual()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.HoraApertura = this.obtenghoraactual();
            };
        },

        validofechaInter() {
            let fechaval = this.form.FechaRegistroInter; //obtengo lo que escribo de la fecha
            // let fechaApertura = item.FechaApertura; // obtengo la fecha de apertura

            if (fechaval > this.getTodayDate()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.FechaRegistroInter = this.getTodayDate();

            };
            // Verificar que la fecha ingresada no sea menor que la fecha de apertura
            // if(fechaval < fechaApertura){
            //     this.form.FechaRegistroInter = fechaApertura;
            // };
            // Comparar las fechas
        },
                    
        validofechaEvol() {
            let fechaval = this.form.FechaRegistroEvol; //obtengo lo que escribo de la fecha
            if (fechaval > this.getTodayDate()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.FechaRegistroEvol = this.getTodayDate();
            };
            // Comparar las fechas
        },

        obtenghoraactual() {
            let ahora = new Date();

            let horas = ahora.getHours();
            let minutos = ahora.getMinutes();

            if (horas < 10) {
                horas = '0' + horas;
            }
            if (minutos < 10) {
                minutos = '0' + minutos;
            }
            let horaActual = horas + ':' + minutos;
            return horaActual;
        },

        validohora() {
            let horaval = this.form.HoraApertura; //obtengo lo que escribo de la hora
            if (horaval != this.obtenghoraactual()) { //valido que no se ingrese la fecha diferente a la del sistema
                this.form.HoraApertura = this.obtenghoraactual();
            };
        },
        clearFilter() {
            this.form.reset();
            this.getData();
        },
        async cerrarnotaenfermeria() {
            console.log('Hola')
            this.$emit('click:crud', {
                action: 'cerrarnota',
                item: this.currentItem,
                index: this.currentIndex,
                mensaje: 'Desea cerrar una nota de enfermería del paciente'
            })
            this.close()

            // try {
            //     this.saving = true
            //     this.form.clear()

            //     console.log('IdNota', this.form.IdNota)
            //     let data
            //     await axios.get(`/enfermeria/notas-enfermeria/cerrar-nota/${this.form.IdNota}`)
            //     .then(response => {
            //         this.$toast('success', response.data.message)
            //         this.$emit('click:crud', {action, item, index, ingreso})
            //     })   
            //     this.close()
            // } catch (error) {
            //     this.$toast('error', error.message)
            // } finally {
            //     this.saving = false
            // }
        },
        convertirFecha(fecha) {
            const fechaObj = new Date(fecha);
            const año = fechaObj.getFullYear();
            const mes = ('0' + (fechaObj.getMonth() + 1)).slice(-2);
            const dia = ('0' + fechaObj.getDate()).slice(-2);
            return `${año}-${mes}-${dia}`;
        },
        addRegSanitario(tipo) {
            console.log('tipotipo===>', tipo)

            if (tipo == 'subjetivos') {
                this.saveSubjetivo();
            }
            if (tipo == 'objetivos') {
                this.saveobjetivos();
            }
            if (tipo == 'analisis') {
                this.saveAnalisis();
            }
            if (tipo == 'plan') {
                this.savePlan();
            }
            if (tipo == 'intervenciones') {
                this.saveIntervenciones();
            }
            if (tipo == 'evolucion') {
                this.saveEvoluciones();
            }
            // console.log(`Registro exitoso: ${type}`);
        },
        editDescripcion(tipo, item) {
            console.log('tipotipo===>', tipo)
            console.log('item===>', item)

            if (tipo == 'evolucion') {
                this.editarEvoluciones(item);
            }
            if (tipo == 'intervencion') {
                this.editarIntervenciones(item);
            }
            if (tipo == 'plan') {
                this.editarPlanes(item);
            }
            if (tipo == 'analisis') {
                this.editarAnalisis(item);
            }
        },
        removeDescripcion(tipo, item) {
            console.log('tipotipo===>', tipo)
            console.log('item===>', item)

            if (tipo == 'analisis') {
                this.removeAnalisis(item);
            }
            if (tipo == 'plan') {
                this.removePlan(item);
            }
            if (tipo == 'intervencion') {
                this.removeIntervencion(item);
            }
            if (tipo == 'evaluacion') {
                this.removeEvaluacion(item);
            }
        },
        async saveEvoluciones() {
            let detalle = this.form.DescripcionEvol;
            let fecha = this.form.FechaRegistroEvol;
            let idnota = this.form.IdNota;
            let hora = this.form.horaActual;
            if (detalle && fecha) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    'fecha': fecha,
                    'hora': hora,
                    'idnotaevaluacionn': ''
                };
                axios.get(`/enfermeria/saveupdateEnfNotasEvaluaciones/${JSON.stringify(data)}`)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.DescripcionEvolList.push({ fecha: fecha, descripcion: detalle, hora: hora });
                            this.$nextTick(() => {
                                this.form.DescripcionEvol = '';
                                this.form.FechaRegistroEvol = '';
                                this.form.horaActual = '';
                            });
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },
        async editarEvoluciones(item) {
            if (item.descripcion && item.fecha && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    fecha: item.fecha,
                    idnotaevalucion: item.idnotaevalucion
                };
                await axios.post(`/enfermeria/saveupdateEnfNotasEvaluacion`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        // if(response.data.msms == 'success'){
                        // // Actualizamos la entrada en la lista de descripciones y fechas
                        // let index = this.DescripcionEvolList.findIndex(item => item.idnota === idnota);
                        // if (index !== -1) {
                        //     this.DescripcionEvolList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota };
                        // }
                        // this.DescripcionEvol = '';
                        // this.FechaRegistroEvol = '';
                        // }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al editar detalle:', error);
                    });
            }
        },
        async editarIntervenciones(item) {
            if (item.descripcion && item.fecha && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    fecha: item.fecha,
                    idnotaintervencion: item.idnotaintervencion
                };
                await axios.post(`/enfermeria/saveupdateEnfNotasIntervenciones`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        // if(response.data.msms == 'success'){
                        // // Actualizamos la entrada en la lista de descripciones y fechas
                        // let index = this.DescripcionEvolList.findIndex(item => item.idnota === idnota);
                        // if (index !== -1) {
                        //     this.DescripcionEvolList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota };
                        // }
                        // this.DescripcionEvol = '';
                        // this.FechaRegistroEvol = '';
                        // }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al editar detalle:', error);
                    });
            }
        },
        async editarPlanes(item) {
            if (item.descripcion && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    idnotaplan: item.idnotaplan
                };
                await axios.post(`/enfermeria/saveupdateEnfNotasPlanes`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        // if(response.data.msms == 'success'){
                        // // Actualizamos la entrada en la lista de descripciones y fechas
                        // let index = this.DescripcionEvolList.findIndex(item => item.idnota === idnota);
                        // if (index !== -1) {
                        //     this.DescripcionEvolList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota };
                        // }
                        // this.DescripcionEvol = '';
                        // this.FechaRegistroEvol = '';
                        // }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al editar detalle:', error);
                    });
            }
        },
        async editarAnalisis(item) {
            if (item.descripcion && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    idnotadiagnostico: item.idnotadiagnostico
                };
                await axios.post(`/enfermeria/saveupdateEnfNotasDiagnosti`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        // if(response.data.msms == 'success'){
                        // // Actualizamos la entrada en la lista de descripciones y fechas
                        // let index = this.DescripcionEvolList.findIndex(item => item.idnota === idnota);
                        // if (index !== -1) {
                        //     this.DescripcionEvolList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota };
                        // }
                        // this.DescripcionEvol = '';
                        // this.FechaRegistroEvol = '';
                        // }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al editar detalle:', error);
                    });
            }
        },

        async removeAnalisis(item) {
            this.contanalisis = item.cont;
            console.log('Item received:', item); // Log the entire item object
            // Check if the item has a valid idnotadiagnostico property
            if (typeof item.idnotadiagnostico === 'undefined' || item.idnotadiagnostico === null) {
                // console.error('Invalid idnotadiagnostico:', item.idnotadiagnostico);
                alert('error');
                return; // Exit the function if idnotadiagnostico is not valid
            }
            let data = {
                idnotadiagnostico: item.idnotadiagnostico
            };
            console.log('Data to be sent:', data); // Log the data to be sent
            try {
                let response = await axios.post(`/enfermeria/destroyAnalisis`, data);
                console.log('Response from server:', response); // Log the server response
                let rpta = response.data;
                console.log('Response data:', rpta); // Log the response data
                console.log('Response status:', rpta.response); // Log the specific response status
                let elemenoanalisis = this.DescricionDiagList;
                item.cont > -1 && elemenoanalisis.splice(item.cont, 1); //elimina
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async removePlan(item) {
            // console.log('Item received:', item); // Log the entire item object
            // return;

            // Check if the item has a valid idnotadiagnostico property
            if (typeof item.idnotaplan === 'undefined' || item.idnotaplan === null) {
                console.error('Invalid idnotaplan:', item.idnotaplan);
                return; // Exit the function if idnotadiagnostico is not valid
            }
            let data = {
                idnotaplan: item.idnotaplan
            };
            console.log('Data to be sent:', data); // Log the data to be sent
            try {
                let response = await axios.post(`/enfermeria/destroyPlan`, data);
                console.log('Response from server:', response); // Log the server response
                let rpta = response.data;
                console.log('Response data:', rpta); // Log the response data
                console.log('Response status:', rpta.response); // Log the specific response status
                let elemenoanalisis = this.DescripcionPlanList;
                item.cont > -1 && elemenoanalisis.splice(item.cont, 1); //elimina
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async removeIntervencion(item) {
            console.log('Item received:', item); // Log the entire item object
            // Check if the item has a valid idnotadiagnostico property
            if (typeof item.idnotaintervencion === 'undefined' || item.idnotaintervencion === null) {
                console.error('Invalid idnotaintervencion:', item.idnotaintervencion);
                return; // Exit the function if idnotadiagnostico is not valid
            }
            let data = {
                idnotaintervencion: item.idnotaintervencion
            };
            console.log('Data to be sent:', data); // Log the data to be sent
            try {
                let response = await axios.post(`/enfermeria/destroyIntervencion`, data);
                console.log('Response from server:', response); // Log the server response

                let rpta = response.data;
                console.log('Response data:', rpta); // Log the response data
                console.log('Response status:', rpta.response); // Log the specific response status
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async removeEvaluacion(item) {
            console.log('Item received:', item); // Log the entire item object
            // Check if the item has a valid idnotadiagnostico property
            if (typeof item.idnotaevalucion === 'undefined' || item.idnotaevalucion === null) {
                console.error('Invalid idnotaevalucion:', item.idnotaevalucion);
                return; // Exit the function if idnotadiagnostico is not valid
            }
            let data = {
                idnotaevalucion: item.idnotaevalucion
            };
            console.log('Data to be sent:', data); // Log the data to be sent
            try {
                let response = await axios.post(`/enfermeria/destroyEvalucion`, data);
                console.log('Response from server:', response); // Log the server response

                let rpta = response.data;
                console.log('Response data:', rpta); // Log the response data
                console.log('Response status:', rpta.response); // Log the specific response status
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        
        async saveIntervenciones() {
            let detalle = this.form.DescripcionInterv;
            let fecha = this.form.FechaRegistroInter;
            let hora = this.form.horaActual;
            let idnota = this.form.IdNota;
            if (detalle && fecha) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    'fecha': fecha,
                    'hora': hora,
                    'idnotaintervencionn': ''
                };
                axios.get(`/enfermeria/saveupdateEnfNotasIntervencion/${JSON.stringify(data)}`)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.DescripcionIntervList.push({ fecha: fecha, descripcion: detalle });
                            this.$nextTick(() => {
                                this.form.DescripcionInterv = '';
                                this.form.FechaRegistroInter = '';
                                this.form.horaActual = '';
                            });
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },
        async savePlan() {
            let detalle = this.form.DescripcionPlan;
            let idnota = this.form.IdNota;
            if (detalle) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    'idnotaplann': ''
                };
                axios.get(`/enfermeria/saveupdateEnfNotasPlan/${JSON.stringify(data)}`)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.DescripcionPlanList.push({ descripcion: detalle });
                            this.$nextTick(() => {
                                this.form.DescripcionPlan = '';// Limpiar el campo DescripcionDiag en el formulario
                            });
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },
        async saveAnalisis() {
            let detalle = this.form.DescricionDiag;
            let idnota = this.form.IdNota;
            if (detalle) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    'ididnotadiagnostio': ''
                };
                axios.get(`/enfermeria/saveupdateEnfNotasDiagnosticos/${JSON.stringify(data)}`)
                    .then(response => {
                        console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                        if (response.data.msms == 'success') {
                            this.DescricionDiagList.push({ descripcion: detalle, cont: this.contanalisis++, idnotadiagnostico: response.data.id });
                            // this.DescripcionPlan = '';
                            this.$nextTick(() => {
                                this.form.DescricionDiag = ''; // Limpiar el campo DescripcionDiag en el formulario
                            });
                        }
                    })
                    .catch(error => {
                        // Manejar errores en la solicitud
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },

        async saveSubjetivo() {
            let txtDatosSubjetivos = this.form.DatosSubjetivos;
            let idnota = this.form.IdNota;
            let campo = 'DatosSubjetivos';
            axios.get(`/enfermeria/actualizar_notas_null/${idnota}/${txtDatosSubjetivos}/${campo}`)
                .then(response => {
                    console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                    // this.$toast("success", "Registro exitoso!");
                    alert('Registro actualizado exitosamente');
                })
                .catch(error => {
                    // Manejar errores en la solicitud
                    console.error('Error al eliminar detalle:', error);
                });
        },

        async saveobjetivos() {
            let txtDatosObjetivos = this.form.DatosObjetivos;
            let idnota = this.form.IdNota;
            let campo = 'DatosObjetivos';
            axios.get(`/enfermeria/actualizar_notas_null/${idnota}/${txtDatosObjetivos}/${campo}`)
                .then(response => {
                    console.log('responseresponseresponse===>', response); // Puedes imprimir la respuesta del servidor en la consola
                    alert('Registro actualizado exitosamente');
                    // EventBus.$emit('show-message', 'Registro actualizado exitosamente');
                })
                .catch(error => {
                    // Manejar errores en la solicitud
                    console.error('Error al eliminar detalle:', error);
                });
        },
  
        async open2({ action = 'create', item = null, index = null, mensaje }) {
            this.currentAction = action;
            this.currentItem = item;
            this.currentIndex = index;
            this.currentMessage = mensaje;
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            // this.ingreso = ingreso
            if (action === 'create') {
                this.form.IdAtencion = item.IdAtencion
                this.form.IdSignoVital = item.IdSignoVital
            } else {
                console.log('editoooooo==>', item)
                this.form.FechaApertura = item.FechaApertura
                this.form.DatosSubjetivos = item.DatosSubjetivos;
                this.form.DatosObjetivos = item.DatosObjetivos;
                this.form.IdNota = item.IdNota;
                // Datos de la Tabla EnfNotasEvaluaciones
                this.DescripcionEvolList = [];
                // Recorremos las evaluaciones y agregamos las descripciones al array
                item.notaEvaluacion.forEach(ev => {
                    this.cont++;
                    this.DescripcionEvolList.push({
                        cont: this.cont,
                        fecha: this.convertirFecha(ev.FechaRegistro) || '',
                        descripcion: ev.Descripcion || '',
                        idnota: ev.IdNota || '',
                        idnotaevalucion: ev.IdNotaEvalucion || '',
                        combined: `${ev.FechaRegistro || ''} - ${ev.Descripcion || ''}`
                    });
                });
                // Datos de la Tabla EnfNotasIntervenciones
                this.DescripcionIntervList = [];
                // Recorremos las evaluaciones y agregamos las descripciones al array
                item.notaIntervencion.forEach(inter => {
                    this.cont++;
                    this.DescripcionIntervList.push({
                        cont: this.cont,
                        fecha: this.convertirFecha(inter.FechaRegistro) || '',
                        descripcion: inter.Descripcion || '',
                        idnota: inter.IdNota || '',
                        idnotaintervencion: inter.IdNotaIntervencion || '',
                        combined: `${inter.FechaRegistro || ''} - ${inter.Descripcion || ''}`
                    });
                });
                // Datos de la Tabla EnfNotasPlanes
                this.DescripcionPlanList = [];
                // Recorremos las evaluaciones y agregamos las descripciones al array
                item.notaPlan.forEach(plan => {
                    this.cont++;
                    this.DescripcionPlanList.push({
                        cont: this.cont,
                        descripcion: plan.Descripcion,
                        idnota: plan.IdNota,
                        idnotaplan: plan.IdNotaPlan
                    });
                });
                // Recorremos las evaluaciones y agregamos las descripciones al array
                item.notaDiagnostico.forEach(diag => {
                    this.contanalisis++;
                    this.DescricionDiagList.push({
                        cont: this.contanalisis - 1,
                        descripcion: diag.Descripcion || '',
                        idnota: diag.IdNota || '',
                        idnotadiagnostico: diag.IdNotaDiagnostico || ''
                    });
                });
            }
            this.validofechaaperturaintervenciones();
        },

        validofechaaperturaintervenciones() {
            const dateTimeString = this.form.FechaApertura;
            // Divide la cadena en dos partes: fecha y hora
            const [date, time] = dateTimeString.split(' ');
            // Divide la hora para obtener solo horas y minutos
            const [hour, minute] = time.split(':');
            // Concatenar la hora y minuto de nuevo
            const timeWithoutSeconds = `${hour}:${minute}`;
            this.dateintervencion = date;
            this.horaintervencion = timeWithoutSeconds;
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
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdNota}`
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
    },
}

</script>

<style scoped>
.reg-sanitario-item {
    display: flex;
    align-items: center; /* Vertically align content */
    grid-template-columns: 1fr auto auto; /* Define column widths */
}
.reg-sanitario-item v-label {
    font-family: monospace; /* Fixed-width font for consistent spacing */
    display: inline-block; /* Allow hyphenation if needed */
    /* Optional: Add a hyphen after every third character */
    &::after {
      content: "-";
      margin-left: 0.3em; /* Adjust spacing as needed */
      display: none; /* Initially hidden */
    }
    /* Show hyphen only if content length is a multiple of 3 */
    &::after {
      display: inline-block;
    } &:nth-child(3n)::after {
      display: none;
    }
  }
  .contenedor-flex {
    display: flex;
    /* Opcional: agrega espacio entre elementos */
    justify-content: space-around; /* Distribuye con espacio alrededor */
    align-items: center; /* Alinea verticalmente al centro */
  }
  .fecha {
    margin-right: 83px; /* Ajusta el valor según necesites */
  }
  .descripcion {
    margin-left: 83px; /* Ajusta el valor según necesites */
  }
  .fechaEva {
    margin-right: 83px; /* Ajusta el valor según necesites */
  }
  .descripcionEva {
    margin-left: 83px; /* Ajusta el valor según necesites */
  }
  .descripcionAnalisis{
    margin-left: 8px; /* Ajusta el valor según necesites */
  }
  .fecha-field {
    width: 150px; /* Ajusta este valor según sea necesario */
    flex-shrink: 0;
}

.descripcion-field {
    flex-grow: 1;
    margin-left: 0;
    
}
.v-input__control {
    margin: 0 !important; /* Asegura que no haya márgenes adicionales */
}

.v-input__slot {
    margin: 0 !important; /* Asegura que no haya márgenes adicionales */
    padding: 0 !important; /* Asegura que no haya padding adicional */
    align-items: center; /* Centra verticalmente el contenido del input */
}

.v-text-field__details {
    display: none; /* Oculta los detalles para evitar desalineaciones */
}
.flash {
    animation: flash-animation 1s infinite;
}
@keyframes flash-animation {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0;
    }
}
</style>
