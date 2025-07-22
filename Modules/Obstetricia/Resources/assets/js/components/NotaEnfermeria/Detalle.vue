<template>
    <v-dialog v-model="dialog" width="1050" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}<v-chip class="ma-2" small style="background-color: #9E1B32; color: white;"
                    text-color="white">
                    NOMBRES PACIENTE: {{ atencion.paciente.ApellidosNombres }}
                </v-chip>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">

                <ul class="nav nav-tabs">
                    <li class="nav-item">
                        <a class="nav-link active" data-toggle="tab" href="#tab1">A (Anamnesis)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab2">O (Objetivo)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab3">I.D (Impresión Diagnóstica)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab4">P (Plan)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab5">I (Intervenciones)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-toggle="tab" href="#tab6">E (Evaluación)</a>
                    </li>
                </ul>
                <div class="tab-content">
                    <div id="tab1" class="tab-pane fade show active">
                        <!-- <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">Funciones Biológicas</span>
                            <v-card-text>
                                <div>
                                    <v-col cols="12" sm="8">
                                        <v-row>
                                            <v-col cols="12">
                                                <v-select dense outlined :items="meta.condicionMaterna"
                                                    label="Condición Materna" v-model="form.IdCondicionMaterna"
                                                    hide-details="auto" :error="form.errors.has('IdCondicionMaterna')"
                                                    :error-messages="form.errors.get('IdCondicionMaterna')"></v-select>
                                            </v-col>
                                            <v-col cols="12" sm="4" md="4">
                                                <v-textarea dense outlined rows="2" label="Apetito:" hide-details="auto"
                                                    clearable></v-textarea>
                                            </v-col>
                                            <v-col cols="12" sm="4" md="4">
                                                <v-textarea dense outlined rows="2" label="Sed:" hide-details="auto"
                                                    clearable></v-textarea>
                                            </v-col>
                                            <v-col cols="12" sm="4" md="4">
                                                <v-textarea dense outlined rows="2" label="Sueño:" hide-details="auto"
                                                    clearable></v-textarea>
                                            </v-col>
                                            <v-col cols="12" sm="4" md="4">
                                                <v-textarea dense outlined rows="2" label="Orina:" hide-details="auto"
                                                    clearable></v-textarea>
                                            </v-col>
                                            <v-col cols="12" sm="4" md="4">
                                                <v-textarea dense outlined rows="2" label="Deposiciones:"
                                                    hide-details="auto" clearable></v-textarea>
                                            </v-col>
                                            <v-col cols="12" sm="4" md="4">
                                                <v-textarea dense outlined rows="2" label="Peso Fetal:"
                                                    hide-details="auto" clearable></v-textarea>
                                            </v-col>
                                        </v-row>
                                    </v-col>
                                    <v-col cols="12" sm="4">
                                        <v-row>
                                            <v-col cols="12">
                                                <InfoObstetrico :loading="loading" />
                                            </v-col>
                                        </v-row>
                                    </v-col>

                                </div>
                            </v-card-text>
                            <v-divider class="ma-0 mb-2"></v-divider>
                            <v-row class="mb-2 " align="center">
                                <v-col cols="12" sm="6" md="6">
                                    <v-textarea dense outlined rows="3" label="Motivo de ingreso:" hide-details="auto"
                                        clearable></v-textarea>
                                </v-col>
                                <v-col cols="12" sm="6" md="6">
                                    <v-textarea dense outlined rows="3" label="Evolución Obstétrica:"
                                        hide-details="auto" clearable></v-textarea>
                                </v-col>
                            </v-row>
                        </v-card> -->
                        <v-card-text class="pt-3">
                            <v-row dense>
                                <!-- DATOS PACIENTE -->
                                <v-col cols="12" class="mt-2">
                                    <v-card outlined>
                                        <v-divider class="ma-0"></v-divider>
                                        <v-card-text>
                                            <v-row>
                                                <v-col cols="12" sm="7">
                                                    <v-row>
                                                        <!-- Fecha Ultima Menstruacion -->
                                                        <v-col cols="12">
                                                            <v-select dense outlined :items="meta.condicionMaterna"
                                                                label="Condición Materna"
                                                                v-model="form.IdCondicionMaterna" hide-details="auto"
                                                                :error="form.errors.has('IdCondicionMaterna')"
                                                                :error-messages="form.errors.get('IdCondicionMaterna')"></v-select>
                                                        </v-col>
                                                        <!-- Fecha Probable Parto -->
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense outlined rows="2" label="Apetito:"
                                                                v-model="form.Apetito" hide-details="auto"
                                                                clearable></v-textarea>

                                                        </v-col>
                                                        <!-- Edad Gestacional Semanas -->
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense outlined rows="2" label="Sed:"
                                                                v-model="form.Sed" hide-details="auto"
                                                                clearable></v-textarea>
                                                        </v-col>
                                                        <!-- Edad Gestancional DIas -->
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense outlined rows="2" label="Sueño:"
                                                                v-model="form.Sueño" hide-details="auto"
                                                                clearable></v-textarea>
                                                        </v-col>
                                                        <!-- Gesta -->
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense outlined rows="2" label="Orina:"
                                                                v-model="form.Orina" hide-details="auto"
                                                                clearable></v-textarea>
                                                        </v-col>

                                                        <!-- Paridad -->
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense outlined rows="2" label="Deposiciones:"
                                                                v-model="form.Deposiciones" hide-details="auto"
                                                                clearable></v-textarea>
                                                        </v-col>
                                                        <!-- FechaNacimiento -->
                                                        <v-col cols="12" sm="6">
                                                            <v-textarea dense outlined rows="2" label="Peso Fetal:"
                                                                v-model="form.PesoFetal" hide-details="auto"
                                                                clearable></v-textarea>
                                                        </v-col>
                                                    </v-row>
                                                </v-col>
                                                <v-col cols="12" sm="5">
                                                    <v-row>
                                                        <v-col cols="12">
                                                            <InfoObstetrico :loading="loading"
                                                                :idAtencion="atencion.IdAtencion" />
                                                        </v-col>
                                                    </v-row>
                                                </v-col>
                                            </v-row>
                                            <!-- <v-divider class="ma-0 mb-2"></v-divider> -->
                                            <v-row class="mb-2 " align="center">
                                                <v-col cols="12" sm="6" md="6">
                                                    <v-textarea dense outlined rows="3" label="Motivo de ingreso:"
                                                        v-model="form.MotivoIngreso" hide-details="auto"
                                                        clearable></v-textarea>
                                                </v-col>
                                                <v-col cols="12" sm="6" md="6">
                                                    <v-textarea dense outlined rows="3" label="Evolución Obstétrica:"
                                                        v-model="form.EvolucionObstetrica" hide-details="auto"
                                                        clearable></v-textarea>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
                                    <v-card-actions>
                                        <v-spacer></v-spacer>
                                        <template v-if="!readMode">
                                            <v-btn class="flash" color="primary"
                                                @click="addRegSanitario('anamnesis')">Guardar</v-btn>
                                        </template>
                                    </v-card-actions>
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </div>
                    <div id="tab2" class="tab-pane fade">
                        <Objetivos :IdNota="form.IdNota" :objetivosData="form.Objetivos" class="ma-2" />
                    </div>

                    <div id="tab3" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">A (ANÁLISIS - DIAGNOSTICOS DE OBSTETRICIA)</span>
                            <v-card-text>
                                <div>
                                    <v-row class="mb-2 " align="center">
                                        <v-col cols="11" sm="11" md="11">
                                            <v-textarea dense outlined rows="1" label="Ingresar"
                                                v-model="form.DescricionDiag" hide-details="auto"
                                                :error="form.errors.has('DescricionDiag')"
                                                :error-messages="form.errors.get('DescricionDiag')"
                                                style="background-color: white;" auto-grow :clearable="clearable"
                                                :readonly="readonly"></v-textarea>
                                        </v-col>
                                        <v-col cols="1" sm="1" md="1" class="d-flex justify-center">
                                            <v-btn style="width: 24px; height: 24px;" fab dark color="primary"
                                                hide-details="auto" v-if="validarbtnvereditar"
                                                @click="addRegSanitario('analisis')">
                                                <v-icon small>mdi-plus</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                                <div v-for="(item, index) in DescricionDiagList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-row class="mb-2 " align="center">
                                        <v-col cols="11" sm="11" md="11">
                                            <v-textarea dense outlined v-model="item.descripcion" hide-details="auto"
                                                :error="form.errors.has('DescricionDiag')"
                                                :error-messages="form.errors.get('DescricionDiag')" rows="1"
                                                style="background-color: white;" disabled></v-textarea>
                                        </v-col>
                                        <v-col cols="1" sm="1" md="1" class="d-flex justify-center">
                                            <v-btn icon style="width: 24px; height: 24px;" hide-details="auto"
                                                v-if="validarbtnvereditar" @click="removeDescripcion('analisis', item)">
                                                <v-icon color="error">mdi-delete</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div>

                    <div id="tab4" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">P (PLAN DE CUIDADOS)</span>
                            <v-card-text>
                                <div>
                                    <v-row class="mb-2 " align="center">
                                        <v-col cols="11" sm="11" md="11">
                                            <v-textarea dense outlined v-model="form.DescripcionPlan" label="Ingresar"
                                                hide-details="auto" :error="form.errors.has('DescripcionPlan')"
                                                :error-messages="form.errors.get('DescripcionPlan')" auto-grow rows="1"
                                                style="background-color: white;" :clearable="clearable"
                                                :readonly="readonly">
                                            </v-textarea>
                                        </v-col>
                                        <v-col cols="1" sm="1" md="1" class="d-flex justify-center">
                                            <v-btn style="width: 24px; height: 24px;" fab dark color="primary"
                                                hide-details="auto" v-if="validarbtnvereditar"
                                                @click="addRegSanitario('plan')">
                                                <v-icon small>mdi-plus</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                                <div v-for="(item, index) in DescripcionPlanList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-row class="mb-2 " align="center">
                                        <v-col cols="11" sm="11" md="11">
                                            <v-textarea dense outlined v-model="item.descripcion" label="Ingresar"
                                                hide-details="auto" :error="form.errors.has('DescripcionPlan')"
                                                :error-messages="form.errors.get('DescripcionPlan')" rows="1"
                                                style="background-color: white;" disabled>
                                            </v-textarea>
                                        </v-col>
                                        <v-col cols="1" sm="1" md="1" class="d-flex justify-center">
                                            <v-btn icon style="width: 24px; height: 24px;" hide-details="auto"
                                                v-if="validarbtnvereditar" @click="removeDescripcion('plan', item)">
                                                <v-icon color="error">mdi-delete</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div>
                    <div id="tab5" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">I (INTERVENCIONES)</span>
                            <v-card-text>
                                <div>
                                    <v-row class="mb-2" align="center" dense>
                                        <v-col cols="7" sm="8" md="3">
                                            <v-text-field dense hide-details outlined label="Fecha " type="date"
                                                :min="this.dateintervencion" v-model="form.FechaRegistroInter"
                                                @change="validofechaInter()" style="background-color: white;"
                                                :clearable="clearable" :readonly="readonly"></v-text-field>
                                        </v-col>
                                        <v-col cols="5" sm="4" md="2">
                                            <v-text-field dense hide-details outlined label="Hora " type="time"
                                                v-model="form.horaintervencion" style="background-color: white;"
                                                :clearable="clearable" :readonly="readonly"></v-text-field>
                                        </v-col>
                                        <v-col cols="11" sm="11" md="6">
                                            <v-textarea dense hide-details outlined v-model="form.DescripcionInterv"
                                                label="Ingresar " :error="form.errors.has('DescripcionInterv')"
                                                :error-messages="form.errors.get('DescripcionInterv')" auto-grow
                                                rows="1" style="background-color: white;" :clearable="clearable"
                                                :readonly="readonly"></v-textarea>
                                        </v-col>
                                        <v-col cols="1" sm="1" md="1" class="d-flex justify-center">
                                            <v-btn style="width: 24px; height: 24px;" fab dark color="primary"
                                                hide-details="auto" v-if="validarbtnvereditar"
                                                @click="addRegSanitario('intervenciones')">
                                                <v-icon small>mdi-plus</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                                <div v-for="(item, index) in DescripcionIntervList" :key="index"
                                    class="reg-sanitario-item">
                                    <v-row class="mb-2" align="center" dense>
                                        <v-col cols="7" sm="8" md="3">
                                            <v-text-field dense hide-details outlined label="Fecha "
                                                @change="validofechaInterEdit(index)" type="date" :min="minDateApertura"
                                                v-model="item.fecha" style="background-color: white;"
                                                disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="5" sm="4" md="2">
                                            <v-text-field dense outlined label="Hora " type="time" v-model="item.hora"
                                                hide-details="auto" @change="validarhoraEdit(index)"
                                                style="background-color: white; " disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="11" sm="11" md="6">
                                            <v-textarea dense hide-details outlined label="Ingresar"
                                                :error="form.errors.has('DescripcionInterv')"
                                                :error-messages="form.errors.get('DescripcionInterv')"
                                                v-model="item.descripcion" rows="1" auto-grow
                                                style="background-color: white; " disabled></v-textarea>
                                        </v-col>
                                        <v-col cols="1" sm="1" md="1" class="d-flex justify-center">
                                            <v-btn icon style="width: 24px; height: 24px;" hide-details="auto"
                                                v-if="validarbtnvereditar"
                                                @click="removeDescripcion('intervencion', item)">
                                                <v-icon color="error">mdi-delete</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                            </v-card-text>
                        </v-card>
                    </div>

                    <div id="tab6" class="tab-pane fade">
                        <v-card class="pa-3">
                            <v-icon class="mr-2 font-weight-bold">mdi-file-edit-outline</v-icon>
                            <span class="font-weight-bold">E (EVALUACIÓN DE LAS INTERVENCIONES EJECUTADAS)</span>
                            <v-card-text>
                                <div>
                                    <v-row class="mb-2" align="center" dense>
                                        <v-col cols="7" sm="8" md="3">
                                            <v-text-field dense hide-details outlined label="Fecha" type="date"
                                                v-model="form.FechaRegistroEvol" :min="this.dateevolucion"
                                                @change="validofechaEvolu()" style="background-color: white;"
                                                :clearable="clearable" :readonly="readonly"></v-text-field>
                                        </v-col>
                                        <v-col cols="5" sm="4" md="2">
                                            <v-text-field dense hide-details outlined label="Hora " type="time"
                                                v-model="form.horaevaluacion" @change="validarhoraEvolucion()"
                                                style="background-color: white;" :clearable="clearable"
                                                :readonly="readonly"></v-text-field>
                                        </v-col>
                                        <v-col cols="11" sm="11" md="6">
                                            <v-textarea dense hide-details outlined v-model="form.DescripcionEvol"
                                                label="Ingresar" :error="form.errors.has('DescripcionEvol')"
                                                :error-messages="form.errors.get('DescripcionEvol')" auto-grow rows="1"
                                                style="background-color: white;" :clearable="clearable"
                                                :readonly="readonly"></v-textarea>
                                        </v-col>
                                        <v-col cols="1" sm="1" md="1" class="d-flex justify-center">
                                            <v-btn style="width: 24px; height: 24px;" fab dark color="primary"
                                                hide-details="auto" v-if="validarbtnvereditar"
                                                @click="addRegSanitario('evolucion')">
                                                <v-icon small>mdi-plus</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                                <div v-for="(item, index) in DescripcionEvolList" :key="index"
                                    class="d-flex align-center my-1">
                                    <v-row class="mb-2" align="center" dense>
                                        <v-col cols="7" sm="8" md="3">
                                            <v-text-field dense hide-details outlined label="Fecha" type="date"
                                                @change="validofechaEvoEdit(index)" v-model="item.fecha"
                                                :min="minDateApertura" clearable
                                                style="background-color: white; margin-right: 10px;"
                                                disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="5" sm="4" md="2">
                                            <v-text-field dense hide-details outlined label="Hora " type="time"
                                                v-model="item.hora" @change="validarhoraEvoEdit(index)" clearable
                                                style="background-color: white; " disabled></v-text-field>
                                        </v-col>
                                        <v-col cols="11" sm="11" md="6">
                                            <v-textarea dense hide-details outlined label="Ingresar"
                                                :error="form.errors.has('DescripcionEvol')"
                                                :error-messages="form.errors.get('DescripcionEvol')"
                                                v-model="item.descripcion" rows="1" auto-grow
                                                style="background-color: white; resize: none;" disabled></v-textarea>
                                        </v-col>
                                        <v-col cols="1" sm="1" md="1" class="d-flex justify-center">
                                            <v-btn icon style="width: 24px; height: 24px;" hide-details="auto"
                                                v-if="validarbtnvereditar"
                                                @click="removeDescripcion('evaluacion', item)">
                                                <v-icon color="error">mdi-delete</v-icon></v-btn>
                                        </v-col>
                                    </v-row>
                                </div>
                            </v-card-text>
                            <v-card-actions>
                                <v-spacer></v-spacer>
                                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                                    :disabled="loadingForm">
                                    <v-icon left>fa-lock</v-icon>
                                    CERRAR NOTA DE OBSTETRICIA</v-btn>
                                <v-btn color="orange lighten-1" @click="cerrarnotaobstetricia()" v-if="action == 'edit'"
                                    :loading="saving" :disabled="loadingForm">
                                    <v-icon left>fa-lock</v-icon>
                                    CERRAR NOTA DE OBSTETRICIA</v-btn>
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
import moment from "moment";
import Objetivos from './Objetivos.vue'
import InfoObstetrico from '../DatosObstetricos/InfoObstetrico.vue'


export default {
    components: {
        Objetivos,
        InfoObstetrico,

    },
    data() {
        return {
            icon: 'notranslate mdi mdi-clipboard-edit-outline theme--light',
            title: 'APERTURA - NOTA DE OBSTETRICIA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            apiResource: `/obstetricia/notas-enfermeria`,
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
            validarbtnvereditar: null,
            dateintervencion: null,
            dateevolucion: null,
            horaintervencion: null,
            horaevaluacion: null,
            readMode: false,
            today: this.getTodayDate(),
            form: new Form({
                FechaApertura: null,
                IdResponsable: null,
                DescricionDiag: null,
                DescripcionPlan: null,
                DescripcionInterv: null,
                DescripcionEvol: null,
                IdNotaDiagnostico: null,
                IdNotaPlan: null,
                IdNota: null,
                IdAtencion: null,
                FechaRegistroInter: this.getTodayDate(),
                FechaRegistroEvol: this.getTodayDate(),
                HoraApertura: this.obtenghoraactual(),
                horaintervencion: this.obtenghoraactual(),
                horaevaluacion: this.obtenghoraactual(),
                Objetivos: [],


                IdFuncionesBiologicas: null,
                IdAnamnesis: null,
                IdCondicionMaterna: null,
                Apetito: null,
                Sed: null,
                Sueño: null,
                Orina: null,
                Deposiciones: null,
                PesoFetal: null,
                MotivoIngreso: null,
                EvolucionObstetrica: null,
            }),


            meta: {
                condicionMaterna: [],
            },

            fechaInvalida: false,
            index: null,
            action: null,
            DescricionDiag: '',
            DescripcionPlan: '',
            DescripcionInterv: '',
            DescripcionEvol: '',
            FechaRegistroInter: '',
            FechaRegistroEvol: '',

            DescricionDiagList: [],
            DescripcionIntervList: [],
            DescripcionPlanList: [],
            DescripcionEvolList: [],
        }
    },
    computed: {
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
            atencion: (state) => state.obstetricia.atencion,
        }),

        edadDias() {
            let tipoEdad = this.ingreso.IdTipoEdad
            let edad = this.isNull(this.ingreso.Edad) ? 0 : parseInt(this.ingreso.Edad)
            if (isNaN(edad)) edad = 0

            if (!this.isNull(tipoEdad)) {
                if (tipoEdad == 1) {
                    return edad * 365
                }
                if (tipoEdad == 2) {
                    return edad * 30
                }
                if (tipoEdad == 3) {
                    return edad
                }
            }
            return 0
        },
        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        clearable() {
            return ['create', 'edit'].includes(this.action);
        },

        loadingForm() {
            return (this.loadingMeta || this.loading);
        },
    },
    mounted() {
        console.log('atencionnnnn', this.atencion);
    },

    methods: {
        onAnamnesisSubmited(event) {
            // Asegura que el IdNota quede actualizado en el form principal
            if (event.item && event.item.IdNota) {
                this.form.IdNota = event.item.IdNota;
            }

            // También podrías hacer otras acciones con el evento
            console.log('Anamnesis guardado con ID:', event.item.IdNota);
        },

        async obtenerNotaEnfermeria(idAtencion) {
            try {
                const response = await axios.get(`/obstetricia/fechaapertura/${idAtencion}`);
                console.log("Respuesta completa:", response);
                console.log("Datos:", response.data);
                this.form.FechaApertura = response.data.FechaApertura;
                this.form.HoraApertura = response.data.HoraApertura;
            } catch (error) {
                console.error("Hubo un error al obtener la nota de obstetricia:", error);
            }
        },
        getTodayDate() {
            const today = new Date();
            const day = String(today.getDate()).padStart(2, '0');
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const year = today.getFullYear();
            return `${year}-${month}-${day}`;
        },

        formatDate(date) {
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        },

        validofechaInterEdit(index) {
            // Referencia al elemento específico
            const item = this.DescripcionIntervList[index];

            // Usar Moment.js para manejar fechas
            if (item.hora !== "") {
                item.hora = '';
            }
            let fechaIngreso = moment(item.fecha, "YYYY-MM-DD");
            let fechaApertura = moment(this.form.FechaApertura, "YYYY-MM-DD");
            let fechaSistema = moment();

            console.log("Fecha de ingreso:", fechaIngreso.format("YYYY-MM-DD"));
            console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
            console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));
            // Comparar fechas sin preocuparse por la hora o la zona horaria
            if (!fechaIngreso.isSameOrAfter(fechaApertura, 'day')) {
                item.fecha = '';
                console.log("La fecha de ingreso no es igual a la fecha de apertura.");
                this.$toast('error', 'La fecha de ingreso debe ser igual a la fecha de apertura.');
            } else if (fechaIngreso.isAfter(fechaSistema, 'day')) {
                item.fecha = '';
                console.log("La fecha de ingreso no debe ser mayor a la fecha del sistema.");
                this.$toast('error', 'La fecha de ingreso no debe ser mayor a la fecha del sistema.');
            } else {
                console.log("Las fechas son válidas.");
            }
        },
        validofechaEvoEdit(index) {
            // Referencia al elemento específico
            const item = this.DescripcionEvolList[index];

            // Usar Moment.js para manejar fechas
            if (item.hora !== "") {
                item.hora = '';
            }
            let fechaIngreso = moment(item.fecha, "YYYY-MM-DD");
            let fechaApertura = moment(this.form.FechaApertura, "YYYY-MM-DD");
            let fechaSistema = moment();

            console.log("Fecha de ingreso:", fechaIngreso.format("YYYY-MM-DD"));
            console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
            console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));

            // Comparar fechas sin preocuparse por la hora o la zona horaria
            if (!fechaIngreso.isSameOrAfter(fechaApertura, 'day')) {
                item.fecha = '';
                console.log("La fecha de ingreso no es igual a la fecha de apertura.");
                this.$toast('error', 'La fecha de ingreso debe ser igual a la fecha de apertura.');
            } else if (fechaIngreso.isAfter(fechaSistema, 'day')) {
                item.fecha = '';
                console.log("La fecha de ingreso no debe ser mayor a la fecha del sistema.");
                this.$toast('error', 'La fecha de ingreso no debe ser mayor a la fecha del sistema.');
            } else {
                console.log("Las fechas son válidas.");
            }
        },
        validarhoraEdit(index) {
            // Referencia al elemento específico
            const item = this.DescripcionIntervList[index];

            // Construir las fechas y horas de apertura e ingreso
            let fechaApertura = moment(`${this.form.FechaApertura} ${this.form.horaapertura}`, "YYYY-MM-DD HH:mm");
            let fechaIngreso = moment(`${item.fecha} ${item.hora}`, "YYYY-MM-DD HH:mm");

            // Validación de las fechas y horas
            if (!fechaApertura.isValid() || !fechaIngreso.isValid()) {
                this.$toast('error', 'Por favor seleccione las fechas y horas correctamente.');
                item.hora = ''; // Ajustar el campo de hora del elemento actual
                return;
            }
            if (!fechaIngreso.isAfter(fechaApertura)) {
                this.$toast('error', 'La fecha y hora de ingreso debe ser posterior a la fecha y hora de apertura.');
                item.hora = ''; // Ajustar el campo de hora del elemento actual
                return;
            }
            console.log('Fecha y hora válidas');
            // Aquí puedes agregar el resto de tu lógica si las fechas y horas son válidas
        },
        validarhoraEvoEdit(index) {
            // Referencia al elemento específico
            const item = this.DescripcionEvolList[index];

            // Construir las fechas y horas de apertura e ingreso
            let fechaApertura = moment(`${this.form.FechaApertura} ${this.form.horaapertura}`, "YYYY-MM-DD HH:mm");
            let fechaIngreso = moment(`${item.fecha} ${item.hora}`, "YYYY-MM-DD HH:mm");

            // Validación de las fechas y horas
            if (!fechaApertura.isValid() || !fechaIngreso.isValid()) {
                this.$toast('error', 'Por favor seleccione las fechas y horas correctamente.');
                item.hora = ''; // Ajustar el campo de hora del elemento actual
                return;
            }
            if (!fechaIngreso.isAfter(fechaApertura)) {
                this.$toast('error', 'La fecha y hora de ingreso debe ser posterior a la fecha y hora de apertura.');
                item.hora = ''; // Ajustar el campo de hora del elemento actual
                return;
            }
            console.log('Fecha y hora válidas');
            // Aquí puedes agregar el resto de tu lógica si las fechas y horas son válidas
        },

        async validofechaInter() {
            try {
                const idNota = this.form.IdNota; // ID necesario para la solicitud
                const fechaAperturaResponse = await axios.get(`/obstetricia/fechaapertura/${idNota}`);
                const fechaApertura = fechaAperturaResponse.data.FechaApertura ? moment(fechaAperturaResponse.data.FechaApertura) : null;
                console.log("Fecha de apertura obtenida:", fechaApertura ? fechaApertura.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                console.log("Fecha de ingreso:", fechaIngreso.format("YYYY-MM-DD"));
                console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
                console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));

                const fechaIngreso = moment(this.form.FechaRegistroInter, "YYYY-MM-DD");
                console.log("Fecha de intervencion:", fechaIngreso ? fechaIngreso.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                const fechaSistema = moment();
                if (!fechaIngreso.isSameOrAfter(fechaApertura)) {
                    this.form.FechaRegistroInter = '';
                    this.$toast('error', 'La fecha de ingreso debe ser igual o mayor a la fecha de apertura.');
                }
                if (fechaIngreso.isAfter(fechaSistema)) {
                    this.form.FechaRegistroInter = '';
                    this.$toast('error', 'La fecha de ingreso no debe ser mayor a la fecha del sistema.');
                }

            } catch (error) {
                console.error("Error al obtener la fecha de apertura:", error);
            }
        },
        async validofechaEvolu() {
            try {
                const idNota = this.form.IdNota; // ID necesario para la solicitud
                const fechaAperturaResponse = await axios.get(`/obstetricia/fechaapertura/${idNota}`);
                const fechaApertura = fechaAperturaResponse.data.FechaApertura ? moment(fechaAperturaResponse.data.FechaApertura) : null;
                console.log("Fecha de apertura obtenida:", fechaApertura ? fechaApertura.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                console.log("Fecha de ingreso:", fechaIngreso.format("YYYY-MM-DD"));
                console.log("Fecha de apertura:", fechaApertura.format("YYYY-MM-DD"));
                console.log("Fecha del sistema:", fechaSistema.format("YYYY-MM-DD"));
                const fechaIngreso = moment(this.form.FechaRegistroEvol, "YYYY-MM-DD");
                console.log("Fecha de intervencion:", fechaIngreso ? fechaIngreso.format('YYYY-MM-DD HH:mm:ss') : "No disponible");
                const fechaSistema = moment();
                if (!fechaIngreso.isSameOrAfter(fechaApertura)) {
                    this.form.FechaRegistroEvol = '';
                    this.$toast('error', 'La fecha de ingreso debe ser igual o mayor a la fecha de apertura.');
                }
                if (fechaIngreso.isAfter(fechaSistema)) {
                    this.form.FechaRegistroEvol = '';
                    this.$toast('error', 'La fecha de ingreso no debe ser mayor a la fecha del sistema.');
                }

            } catch (error) {
                console.error("Error al obtener la fecha de apertura:", error);
                //this.$toast('error', 'Ocurrió un error al validar las fechas. Inténtelo nuevamente.');
            }
        },

        async validarhora() {
            try {
                const idAtencion = this.form.IdNota;
                const response = await axios.get(`/obstetricia/fechaapertura/${idAtencion}`);
                let fechaApertura = response.data.FechaApertura ? moment(response.data.FechaApertura) : null;
                let fechaIngreso = moment(`${this.form.FechaRegistroInter} ${this.form.horaintervencion}`, "YYYY-MM-DD HH:mm");
                let fechaActual = moment();
                if (!fechaApertura.isValid() || !fechaIngreso.isValid()) {
                    this.$toast('error', 'Por favor seleccione las fechas y horas correctamente.');
                    this.form.horaintervencion = '';
                    return false;
                }
                if (!fechaIngreso.isSameOrAfter(fechaApertura)) {
                    this.$toast('error', 'La fecha y hora de ingreso debe ser posterior o igual a la fecha y hora de apertura.');
                    this.form.horaintervencion = '';
                    return false;
                }
                if (fechaIngreso.isAfter(fechaActual)) {
                    this.$toast('error', 'La fecha y hora de intervención no deben ser mayores a la fecha y hora actual.');
                    this.form.horaintervencion = '';
                    return false;
                }
                console.log('Fecha y hora válidas');
                return true;
            } catch (error) {
                console.error("Error al obtener la fecha de apertura desde el backend:", error);
                this.$toast('error', 'Hubo un problema al obtener la fecha de apertura.');
                return false;
            }
        },

        async validarhoraEvolucion() {
            try {
                const idAtencion = this.form.IdNota;
                const response = await axios.get(`/obstetricia/fechaapertura/${idAtencion}`);
                let fechaApertura = response.data.FechaApertura ? moment(response.data.FechaApertura) : null;
                let fechaIngreso = moment(`${this.form.FechaRegistroEvol} ${this.form.horaevaluacion}`, "YYYY-MM-DD HH:mm");
                let fechaActual = moment();
                console.log("Fecha de Apertura (backend):", fechaApertura.format("YYYY-MM-DD HH:mm"));
                console.log("Fecha de Ingreso:", fechaIngreso.format("YYYY-MM-DD HH:mm"));
                console.log("Fecha Actual:", fechaActual.format("YYYY-MM-DD HH:mm"));
                if (!fechaApertura.isValid() || !fechaIngreso.isValid()) {
                    this.$toast('error', 'Por favor seleccione las fechas y horas correctamente.');
                    this.form.horaevaluacion = '';
                    return;
                }
                if (!fechaIngreso.isSameOrAfter(fechaApertura)) {
                    this.$toast('error', 'La fecha y hora de ingreso debe ser posterior o igual a la fecha y hora de apertura.');
                    this.form.horaevaluacion = '';
                    return;
                }
                if (fechaIngreso.isAfter(fechaActual)) {
                    this.$toast('error', 'La fecha y hora de intervención no deben ser mayores a la fecha y hora actual.');
                    this.form.horaevaluacion = '';
                    return;
                }
                console.log('Fecha y hora válidas');
                return true;
            } catch (error) {
                console.error("Error al obtener la fecha de apertura desde el backend:", error);
                this.$toast('error', 'Hubo un problema al obtener la fecha de apertura.');
                return false;
            }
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
            let horaval = this.form.HoraApertura;
            if (horaval != this.obtenghoraactual()) {
                this.form.HoraApertura = this.obtenghoraactual();
            };
        },
        validohoraInter() {
            let horavalin = this.form.horaintervencion;
            if (horavalin != this.obtenghoraactual()) {
                this.form.horaintervencion = this.obtenghoraactual();
            };
        },
        validohoraEv() {
            let horavalevo = this.form.horaevaluacion;
            if (horavalevo != this.obtenghoraactual()) {
                this.form.horaevaluacion = this.obtenghoraactual();
            };
        },
        clearFilter() {
            this.form.reset();
            this.getData();
        },
        async cerrarnotaobstetricia() {
            console.log('Holacerrar')
            console.log('DescripcionEvol:', this.form);
            // if (!this.form.DatosSubjetivos) {
            //     this.$toast('error', 'Registrar Datos Subjetivos');
            //     return;
            // }
            this.$emit('click:crud', {
                action: 'cerrarnota',
                item: this.currentItem,
                index: this.currentIndex,
                mensaje: 'Desea cerrar una nota de enfermería del paciente'
            })
            this.close()
        },
        convertirFecha(fecha) {
            const fechaObj = new Date(fecha);
            const año = fechaObj.getFullYear();
            const mes = ('0' + (fechaObj.getMonth() + 1)).slice(-2);
            const dia = ('0' + fechaObj.getDate()).slice(-2);
            return `${año}-${mes}-${dia}`;
        },
        convertirHora(fechaHoraCompleta) {

            let momento = moment(fechaHoraCompleta);
            return momento.format("HH:mm");
        },
        async addRegSanitario(tipo) {
            console.log('tipotipo===>', tipo)

            if (tipo == 'analisis') {
                this.saveAnalisis();
            }
            if (tipo == 'anamnesis') {
                this.saveAnamnesis();
            }
            if (tipo == 'plan') {
                this.savePlan();
            }
            if (tipo == 'intervenciones') {
                const isHoraValida = await this.validarhora();
                console.log("hola", isHoraValida)
                if (!isHoraValida) {
                    return;
                }
                this.saveIntervenciones();
            }
            if (tipo == 'evolucion') {
                const isHoraValida = await this.validarhoraEvolucion();
                console.log("hola", isHoraValida)
                if (!isHoraValida) {
                    return;
                }
                this.saveEvoluciones();
            }
            // console.log(`Registro exitoso: ${type}`);
        },
        editDescripcion(tipo, item) {
            console.log('tipotipoeditar===>', tipo)
            console.log('itemeditar===>', item)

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
        async saveAnamnesis() {
            // Validación obligatoria de la condición materna
            // if (!this.form.IdCondicionMaterna) {
            //     this.$toast('error', 'Debe seleccionar una condición materna antes de guardar.')
            //     return;
            // }
            const data = {
                IdAnamnesis: this.form.IdAnamnesis ?? null,
                IdCondicionMaterna: this.form.IdCondicionMaterna,
                MotivoIngreso: this.form.MotivoIngreso,
                EvolucionObstetrica: this.form.EvolucionObstetrica,
                IdFuncionesBiologicas: this.form.IdFuncionesBiologicas,
                IdAtencion: this.atencion.IdAtencion,
                Apetito: this.form.Apetito,
                Sed: this.form.Sed,
                Sueño: this.form.Sueño,
                Orina: this.form.Orina,
                Deposiciones: this.form.Deposiciones,
                PesoFetal: this.form.PesoFetal,
                IdNota: this.form.IdNota,
            };
            try {
                const response = await axios.post('/obstetricia/guardar-datosAnamnesis', data);
                // Actualiza el formulario con el IdPatologico recibido
                this.form.IdAnamnesis = response.data.IdAnamnesis;
                this.form.IdFuncionesBiologicas = response.data.IdFuncionesBiologicas;
                this.$emit('submited', {
                    action: 'edit',
                    item: {
                        ...this.form,
                    }
                });
                this.$toast('success', 'Datos guardados correctamente.');
                // this.close();
            } catch (error) {
                this.$toast.error('Hubo un error al guardar los datos');
                console.error(error);
            }
        },


        async editarIntervenciones(item) {
            // console.log('editointervenciones', item)
            if (item.descripcion && item.fecha && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    fecha: item.fecha,
                    // hora: item.horaintervencion,
                    hora: item.hora,
                    idnotaintervencion: item.idnotaintervencion

                };
                await axios.post(`/obstetricia/saveupdateEnfNotasIntervenciones`, data)
                    .then(response => {
                        console.log('responseresponseresponseeditar===>', response);
                        if (response.data.msms == 'success') {
                            this.$toast('success', 'Nota del paciente editado!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            let index = this.DescripcionIntervList.findIndex(item => item.idnota === idnota);
                            if (index !== -1) {
                                this.DescripcionIntervList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota, hora: hora };
                            }
                            this.DescripcionInterv = '';
                            this.FechaRegistroInter = '';
                            this.horaintervencion = '';
                        }
                    })
                    .catch(error => {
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
                await axios.post(`/obstetricia/saveupdateEnfNotasPlanes`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response);
                        if (response.data.msms == 'success') {
                            this.$toast('success', 'Nota del paciente editado!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            let index = this.DescripcionEvolList.findIndex(item => item.idnota === idnota);
                            if (index !== -1) {
                                this.DescripcionEvolList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota };
                            }
                            this.DescripcionEvol = '';
                        }
                    })
                    .catch(error => {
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
                await axios.post(`/obstetricia/saveupdateEnfNotasDiagnosti`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response);
                        if (response.data.msms === 'success') {
                            this.$toast('success', 'Nota del paciente editado!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            let index = this.DescricionDiagList.findIndex(diag => diag.idnotadiagnostico === item.idnotadiagnostico);
                            if (index !== -1) {
                                this.$set(this.DescricionDiagList, index, {
                                    cont: this.DescricionDiagList[index].cont,
                                    descripcion: data.descripcion,
                                    idnota: data.idnota,
                                    idnotadiagnostico: data.idnotadiagnostico
                                });
                            }
                            this.form.DescricionDiag = '';
                        }
                    })
                    .catch(error => {
                        console.error('Error al editar detalle:', error);
                    });
            }
        },

        async removeAnalisis(item) {
            if (typeof item.idnotadiagnostico === 'undefined' || item.idnotadiagnostico === null) {
                alert('error');
                return;
            }
            let data = {
                idnotadiagnostico: item.idnotadiagnostico
            };
            console.log('Data to be sent:', data);
            try {
                let response = await axios.post(`/obstetricia/destroyAnalisis`, data);
                console.log('Response from server:', response);
                let rpta = response.data;
                this.$toast('success', 'Datos Eliminados Correctamente!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('Response data:', rpta);
                console.log('Response status:', rpta.response);
                let elemenoanalisis = this.DescricionDiagList;
                let index = elemenoanalisis.findIndex(el => el.idnotadiagnostico === item.idnotadiagnostico);
                if (index !== -1) {
                    elemenoanalisis.splice(index, 1);
                }
                this.clearFields(item);
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async removePlan(item) {

            let data = {
                idnotaplan: item.idnotaplan
            };
            console.log('Data to be sent:', data);
            try {
                let response = await axios.post(`/obstetricia/destroyPlan`, data);
                console.log('Response from server:', response);
                let rpta = response.data;
                this.$toast('success', 'Datos Eliminados Correctamente!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('Response data:', rpta);
                console.log('Response status:', rpta.response);
                let elemenoanalisis = this.DescripcionPlanList;
                let index = elemenoanalisis.findIndex(el => el.idnotaplan === item.idnotaplan);
                if (index !== -1) {
                    elemenoanalisis.splice(index, 1);
                }
                this.clearFields(item);
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async removeIntervencion(item) {
            let data = {
                idnotaintervencion: item.idnotaintervencion
            };
            console.log('Data to be sent:', data);
            try {
                let response = await axios.post(`/obstetricia/destroyIntervencion`, data);
                console.log('Response from server:', response);
                let rpta = response.data;
                this.$toast('success', 'Datos Eliminados Correctamente!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('Response data:', rpta);
                console.log('Response status:', rpta.response);
                let elemenoanalisis = this.DescripcionIntervList;
                let index = elemenoanalisis.findIndex(el => el.idnotaintervencion === item.idnotaintervencion);
                if (index !== -1) {
                    elemenoanalisis.splice(index, 1);
                }
                this.clearFields(item);
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },

        clearFields(item) {
            item.idnotadiagnostico = null;
            item.idnotaplan = null;
            item.idnotaintervencion = null;
            item.idnotaevalucion = null;
            console.log('Fields have been cleared');
        },

        async removeEvaluacion(item) {
            let data = {
                idnotaevalucion: item.idnotaevalucion
            };
            console.log('Data to be sent:', data);
            try {
                let response = await axios.post(`/obstetricia/destroyEvalucion`, data);
                console.log('Response from server:', response);
                let rpta = response.data;
                this.$toast('success', 'Datos Eliminados Correctamente!')
                this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                console.log('Response data:', rpta);
                console.log('Response status:', rpta.response);
                let elemenoanalisis = this.DescripcionEvolList;
                let index = elemenoanalisis.findIndex(el => el.idnotaevalucion === item.idnotaevalucion);
                if (index !== -1) {
                    elemenoanalisis.splice(index, 1);
                }
                this.clearFields(item);
            } catch (error) {
                console.error('Error while deleting the record:', error);
            }
        },
        async editarEvoluciones(item) {
            if (item.descripcion && item.fecha && item.idnota) {
                let data = {
                    idnota: item.idnota,
                    descripcion: item.descripcion,
                    fecha: item.fecha,
                    hora: item.hora,
                    idnotaevalucion: item.idnotaevalucion
                };
                await axios.post(`/obstetricia/saveupdateEnfNotasEvaluaciones`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response);
                        if (response.data.msms == 'success') {
                            this.$toast('success', 'Nota del paciente editado!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            let index = this.DescripcionEvolList.findIndex(item => item.idnota === idnota);
                            if (index !== -1) {
                                this.DescripcionEvolList[index] = { fecha: fecha, descripcion: detalle, idnota: idnota, hora: hora };
                            }
                            this.DescripcionEvol = '';
                            this.FechaRegistroEvol = '';
                            this.horaevaluacion = '';
                        }
                    })
                    .catch(error => {
                        console.error('Error al editar detalle:', error);
                    });
            }
        },

        async saveEvoluciones() {
            let detalle = this.form.DescripcionEvol;
            let fecha = this.form.FechaRegistroEvol;
            let idnota = this.form.IdNota;
            let hora = this.form.horaevaluacion;
            if (!hora) {
                this.$toast('error', 'La hora de evolución es obligatoria');
                return;
            }
            if (detalle && fecha) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    'fecha': fecha,
                    'hora': hora,
                    'idnotaevaluacionn': ''
                };
                axios.post(`/obstetricia/saveupdateEnfNotasEvaluacion`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response);
                        if (response.data.msms == 'success') {
                            this.DescripcionEvolList.push({ fecha: fecha, descripcion: detalle, hora: hora, cont: this.contanalisis++, idnotaevalucion: response.data.id });
                            this.sortIntervenciones();
                            this.$toast('success', 'Nota del paciente agregada!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            this.$nextTick(() => {
                                this.form.DescripcionEvol = '';
                                this.form.horaevaluacion = '';
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },

        async saveIntervenciones() {
            let detalle = this.form.DescripcionInterv;
            let fecha = this.form.FechaRegistroInter;
            let hora = this.form.horaintervencion;
            let idnota = this.form.IdNota;
            if (detalle && fecha) {
                let data = {
                    'idnota': idnota,
                    'detalle': detalle,
                    'fecha': fecha,
                    'hora': hora,
                    'idnotaintervencionn': ''
                };
                axios.post(`/obstetricia/saveupdateEnfNotasIntervencion`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response);
                        if (response.data.msms == 'success') {
                            this.DescripcionIntervList.push({ fecha: fecha, descripcion: detalle, hora: hora, cont: this.contanalisis++, idnotaintervencion: response.data.id });
                            this.sortIntervenciones();
                            this.$toast('success', 'Nota del paciente agregada!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            this.$nextTick(() => {
                                this.form.DescripcionInterv = '';
                                this.form.horaintervencion = '';
                            });
                        }
                    })
                    .catch(error => {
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
                axios.post(`/obstetricia/saveupdateEnfNotasPlan`, data)
                    .then(response => {
                        console.log('responseresponseresponse===>', response);
                        if (response.data.msms == 'success') {
                            this.DescripcionPlanList.push({ descripcion: detalle, cont: this.contanalisis++, idnotaplan: response.data.id });
                            this.$toast('success', 'Nota del paciente agregada!')
                            this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                            this.$nextTick(() => {
                                this.form.DescripcionPlan = '';
                            });
                        }
                    })
                    .catch(error => {
                        console.error('Error al eliminar detalle:', error);
                    });
            }
        },

        async saveAnalisis() {
            let detalle = this.form.DescricionDiag;
            let idnota = this.form.IdNota;
            let ididnotadiagnostico = this.form.IdNotaDiagnostico;
            if (detalle) {
                let data = {
                    idnota: idnota,
                    detalle: detalle,
                    ididnotadiagnostico: ididnotadiagnostico
                };
                try {
                    let response = await axios.post(`/obstetricia/saveupdateEnfNotasDiagnosticos`, data);
                    console.log('Respuesta del servidor:', response);
                    if (response.data.msms === 'success') {
                        this.DescricionDiagList.push({
                            descripcion: detalle,
                            cont: this.contanalisis++,
                            idnotadiagnostico: response.data.id
                        });
                        this.$toast('success', 'Nota del paciente agregada!');
                        this.$emit('submited', { action: this.action, item: data, index: this.index });
                        this.$nextTick(() => {
                            this.form.DescricionDiag = '';
                        });
                    }
                } catch (error) {
                    console.error('Error al guardar análisis:', error);
                }
            }
        },



        sortIntervenciones() {
            this.DescripcionIntervList.sort((a, b) => {
                const dateA = new Date(`${a.fecha}T${a.hora}`);
                const dateB = new Date(`${b.fecha}T${b.hora}`);
                return dateB - dateA;
            });
        },
        sortEvoluciones() {
            this.DescripcionEvolList.sort((a, b) => {
                const dateA = new Date(`${a.fecha}T${a.hora}`);
                const dateB = new Date(`${b.fecha}T${b.hora}`);
                return dateB - dateA;
            });
        },
        async obtenerDatosAnamnesis(idAtencion) {
            try {
                const { data } = await axios.get(`/obstetricia/obtener-datosAnamnesis/${idAtencion}`);
                //console.log('🧪 Datos de anamnesis:', data);
                // Asignar datos al formulario si lo necesitas
                this.form.IdAnamnesis = data.IdAnamnesis;
                this.form.IdAtencion = data.IdAtencion;
                this.form.MotivoIngreso = data.MotivoIngreso;
                this.form.EvolucionObstetrica = data.EvolucionObstetrica;
                // Funciones biológicas (relación cargada)
                if (data.funciones_biologicas) {
                    this.form.Apetito = data.funciones_biologicas.Apetito;
                    this.form.Sed = data.funciones_biologicas.Sed;
                    this.form.Sueño = data.funciones_biologicas.Sueño;
                    this.form.Orina = data.funciones_biologicas.Orina;
                    this.form.Deposiciones = data.funciones_biologicas.Deposiciones;
                    this.form.PesoFetal = data.funciones_biologicas.PesoFetal;
                }
                // if (data.condicion_materna) {
                //     this.form.IdCondicionMaterna = data.condicion_materna.Descripcion;
                // }
            } catch (error) {
                console.error('❌ Error al obtener datos de anamnesis:', error);
                this.$toast?.error('Error al cargar los datos de anamnesis');
            }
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
            if (!this.loadedMeta) this.getMeta();
            if (action === 'edit') {
                this.validarbtnvereditar = true
            } else {
                this.validarbtnvereditar = false
            }
            if (item?.IdAtencion) {
                await this.obtenerDatosAnamnesis(item.IdAtencion);
            }

            //  console.log('editoooooo==>', item.IdResponsable)
            this.form.FechaApertura = item.FechaApertura
            this.form.HoraApertura = item.HoraApertura
            this.form.IdResponsable = item.IdResponsable;
            this.form.IdNota = item.IdNota;
            this.DescripcionEvolList = [];
            console.log('🧐 Datos crudos de Objetivos recibidos:', item.Objetivos); // <--- Aquí
            this.form.Objetivos = item.Objetivos || {};
            this.objetivosData = item.Objetivos || {};
            // this.form.Objetivos = item.Objetivos || {};
            // this.form.Objetivos = Array.isArray(item.Objetivos) ? item.Objetivos : [];
            // console.log('🧪 Datos de Objetivos cargados:', this.form.Objetivos);
            item.notaEvaluacion.forEach(ev => {
                this.contanalisis++;
                this.DescripcionEvolList.push({
                    cont: this.contanalisis - 1,
                    fecha: this.convertirFecha(ev.FechaRegistro) || '',
                    hora: this.convertirHora(ev.FechaRegistro) || '',
                    descripcion: ev.Descripcion || '',
                    idnota: ev.IdNota || '',
                    idnotaevalucion: ev.IdNotaEvalucion || '',
                    combined: `${ev.FechaRegistro || ''} - ${ev.Descripcion || ''}`
                });
            });
            this.DescripcionIntervList = [];
            item.notaIntervencion.forEach(inter => {
                this.contanalisis++;
                this.DescripcionIntervList.push({
                    cont: this.contanalisis - 1,
                    fecha: this.convertirFecha(inter.FechaRegistro) || '',
                    hora: this.convertirHora(inter.FechaRegistro) || '',
                    descripcion: inter.Descripcion || '',
                    idnota: inter.IdNota || '',
                    idnotaintervencion: inter.IdNotaIntervencion || '',
                    combined: `${inter.FechaRegistro || ''} - ${inter.Descripcion || ''}`
                });
            });
            this.DescripcionPlanList = [];
            item.notaPlan.forEach(plan => {
                this.contanalisis++;
                this.DescripcionPlanList.push({
                    cont: this.contanalisis - 1,
                    descripcion: plan.Descripcion || '',
                    idnota: plan.IdNota || '',
                    idnotaplan: plan.IdNotaPlan || ''
                });
            });
            this.DescricionDiagList = [];
            item.notaDiagnostico.forEach(diag => {
                this.contanalisis++;
                this.DescricionDiagList.push({
                    cont: this.contanalisis - 1,
                    descripcion: diag.Descripcion || '',
                    idnota: diag.IdNota || '',
                    idnotadiagnostico: diag.IdNotaDiagnostico || ''
                });
            });
            // this.anamnesisData = item.Anamnesis || {};
            this.objetivosData = item.Objetivos || {};
            this.form.horaintervencion = this.obtenghoraactual();
            this.form.horaevaluacion = this.obtenghoraactual();
            this.validofechaaperturaintervenciones();
            this.validofechaaperturaevolucion();
            this.sortIntervenciones();
            this.sortEvoluciones();

        },

        validofechaaperturaintervenciones() {
            const dateTimeString = this.form.FechaApertura;
            const [date, time] = dateTimeString.split(' ');
            const [hour, minute] = time.split(':');
            const timeWithoutSeconds = `${hour}:${minute}`;
            this.dateintervencion = date;
            this.horaintervencion = timeWithoutSeconds;
            console.log('fecha', dateTimeString)
        },
        validofechaaperturaevolucion() {
            const dateTimeString = this.form.FechaApertura;
            const [date, time] = dateTimeString.split(' ');
            const [hour, minute] = time.split(':');
            const timeWithoutSeconds = `${hour}:${minute}`;
            this.dateevolucion = date;
            this.horaevaluacion = timeWithoutSeconds;
            console.log('fecha', dateTimeString)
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
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaCondicionMaternaForm' }
                const { data } = await this.form.get('/obstetricia/common', { params })
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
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
    align-items: center;
    /* Vertically align content */
    grid-template-columns: 1fr auto auto;
    /* Define column widths */
}

.reg-sanitario-item v-label {
    font-family: monospace;
    /* Fixed-width font for consistent spacing */
    display: inline-block;

    &::after {
        content: "-";
        margin-left: 0.3em;
        /* Adjust spacing as needed */
        display: none;
        /* Initially hidden */
    }

    &::after {
        display: inline-block;
    }

    &:nth-child(3n)::after {
        display: none;
    }
}

.contenedor-flex {
    display: flex;
    /* Opcional: agrega espacio entre elementos */
    justify-content: space-around;
    /* Distribuye con espacio alrededor */
    align-items: center;
    /* Alinea verticalmente al centro */
}

.fecha {
    margin-right: 83px;
    /* Ajusta el valor según necesites */
}

.descripcion {
    margin-left: 83px;
    /* Ajusta el valor según necesites */
}

.fechaEva {
    margin-right: 83px;
    /* Ajusta el valor según necesites */
}

.descripcionEva {
    margin-left: 83px;
    /* Ajusta el valor según necesites */
}

.descripcionAnalisis {
    margin-left: 8px;
    /* Ajusta el valor según necesites */
}

.fecha-field {
    width: 150px;
    /* Ajusta este valor según sea necesario */
    flex-shrink: 0;


}

.descripcion-field {
    flex-grow: 1;
    margin-left: 0;

}

.v-input__control {
    margin: 0 !important;
    /* Asegura que no haya márgenes adicionales */
}

.v-input__slot {
    margin: 0 !important;
    /* Asegura que no haya márgenes adicionales */
    padding: 0 !important;
    /* Asegura que no haya padding adicional */
    align-items: center;
    /* Centra verticalmente el contenido del input */
}

.v-text-field__details {
    display: none;
    /* Oculta los detalles para evitar desalineaciones */
}

.flash {
    animation: flash-animation 1s infinite;
}

/* Estilo base para todas las pestañas */
.nav-tabs .nav-item .nav-link {
    background-color: #9E1B32;
    /* Color rosa bebé */
    color: #ffffff;
    /* Color blanco para el texto */
    border: 1px solid #ffffff;
    /* Borde blanco */
    border-bottom-color: transparent;
    /* Para evitar doble línea inferior */
    border-radius: 0;
    /* Opcional: quita bordes redondeados */
    padding: 10px 20px;
    /* Espaciado interno */
    box-shadow: 0px 3px 3px rgba(0, 0, 0, 0.1);
    /* Sombra suave */
}

/* Estilo para pestaña activa */
.nav-tabs .nav-item .nav-link.active {
    background-color: #ffffff;
    /* Color de fondo blanco */
    color: #6E7B8B;
    /* Color rosa bebé para el texto */
    border: 1px solid #ffffff;
    /* Borde blanco */
    border-bottom-color: transparent;
    /* Para evitar doble línea inferior */
    box-shadow: 0px 6px 6px rgba(0, 0, 0, 0.1);
    /* Sombra más pronunciada */
}

.custom-checkbox>>>.v-label {
    margin: 0px !important;
}

.custom-checkbox {
    margin: 0px !important;
}




@keyframes flash-animation {

    0%,
    100% {
        opacity: 1;
    }

    50% {
        opacity: 0;
    }
}
</style>
