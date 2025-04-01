<template>
    <v-card outlined>
        <!--   <v-card-title>
            {{ title }}
        </v-card-title> -->
        <v-card-title class="pa-4 rounded-lg custom-sheet" elevation="15" style="background-color: #f0e47a;">
            <v-row align="center">

                <v-col cols="11" class="text-center">
                    <span class="text-h6 font-weight-bold">REPORTE ANESTESIOLÓGICO</span>
                </v-col>
                <v-col cols="1" class="d-flex justify-end">
                    <Recetas ref="Recetas" />
                    <!-- <SignoVital ref="SignoVital" /> -->
                    <Monitoreo ref="Monitoreo" />
                </v-col>
            </v-row>
        </v-card-title>
        <v-divider class="my-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- <v-col cols="12">
                    <v-sheet class="pa-4 rounded-lg custom-sheet" elevation="15"  style="background-color: #e2cf26;">
                        <v-row align="center">
                         
                            <v-col cols="11" class="text-center">
                                <span class="text-h6 font-weight-bold">REPORTE ANESTESIOLÓGICO</span>
                            </v-col>
                            <v-col cols="1" class="d-flex justify-end">
                                <Recetas ref="Recetas" />
                                <SignoVital ref="SignoVital" />
                            </v-col>
                        </v-row>
                    </v-sheet>
                </v-col> -->

                <v-col cols="12">
                    <v-sheet class="pa-4 rounded-lg" elevation="2"
                        style="border: 15px solid #E0E0E0; background-color: white;">
                        <v-row align="center">
                            <!-- Diagnóstico Pre SOP -->
                            <v-col cols="12" sm="12">
                                <v-sheet class="pa-2 rounded-md text-h6" elevation="2"
                                    style="background-color: #E0E0E0; font-family: Roboto, sans-serif;">
                                    PRE OPERATORIO
                                </v-sheet>
                                <v-divider class="mt-2"></v-divider> <!-- Línea separadora -->
                            </v-col>

                            <v-col cols="12 " class="pt-0">
                                <PreOperatoerio :form="form" :IdCuenta="atencion.IdCuenta" formKey="PreOperatoerio" />
                                <div class="red--text text-caption ml-3" v-if="form.errors.has('PreOperatoerio')"
                                    v-html="form.errors.get('PreOperatoerio')"></div>
                            </v-col>
                            <v-col cols="12" class="pt-0">
                                <TriajeEvolucion :triaje="signosVitales" />
                                <!-- <v-bottom-navigation dense v-model="btnNav" color="primary">
                                    <template v-for="(menu, key) in menus">
                                        <v-btn v-if="!$vuetify.breakpoint.smAndDown" :key="`btn-${key}`"
                                            @click="navigateTo(menu.name)">
                                            <span v-if="!$vuetify.breakpoint.smAndDown">{{ menu.title }}</span>
                                            <v-icon>{{ menu.icon }}</v-icon>
                                        </v-btn>

                                        <v-tooltip :key="`tooltop-${key}`" bottom v-else>
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn v-bind="attrs" v-on="on" @click="navigateTo(menu.name)">
                                                    <v-icon>{{ menu.icon }}</v-icon>
                                                </v-btn>
                                            </template>
                                            <span>{{ menu.title }}</span>
                                        </v-tooltip>
                                    </template>
                                </v-bottom-navigation> -->
                            </v-col>


                        </v-row>
                    </v-sheet>
                </v-col>
                <v-col cols="12">
                    <v-sheet class="pa-4 rounded-lg" elevation="2"
                        style="border: 15px solid #fffce2; background-color: white;">
                        <v-row align="center">
                            <v-col cols="12" sm="12">
                                <v-sheet class="pa-2 rounded-md text-h6" elevation="2"
                                    style="background-color: #fff7b1; font-family: Roboto, sans-serif;">
                                    POST OPERATORIO
                                </v-sheet>
                                <v-divider class="mt-2"></v-divider> <!-- Línea separadora -->
                            </v-col>
                            <v-col cols="12 " class="pt-0 mb-4">
                                <NotaIngreso :form="form" formKey="NotaIngreso" />
                                <div class="red--text text-caption ml-3" v-if="form.errors.has('NotaIngreso')"
                                    v-html="form.errors.get('NotaIngreso')"></div>
                            </v-col>
                            <v-col cols="12" md="6" class="pt-0">
                                <v-row>
                                    <!-- <v-sheet class="pa-4  " elevation="2"
                                        style="background-color: white; max-width: 750px; margin: auto; padding: 16px; height: 430px;"> -->
                                    <v-row align="center" class="pa-4  " elevation="2">
                                        <!-- InicioAnestesia -->
                                        <v-col cols="12" sm="6">
                                            <v-text-field dense outlined type="datetime-local"
                                                label="Anestesia - Inicio" v-model="form.InicioAnestesia"
                                                hide-details="auto" :error="form.errors.has('InicioAnestesia')"
                                                :error-messages="form.errors.get('InicioAnestesia')"></v-text-field>
                                        </v-col>
                                        <!-- FinAnestesia -->
                                        <v-col cols="12" sm="6">
                                            <v-text-field dense outlined type="datetime-local" label="Anestesia - Fin"
                                                v-model="form.FinAnestesia" hide-details="auto"
                                                :error="form.errors.has('FinAnestesia')"
                                                :error-messages="form.errors.get('FinAnestesia')"></v-text-field>
                                        </v-col>
                                        <!-- InicioCirugia -->
                                        <v-col cols="12" sm="6">
                                            <v-text-field dense outlined type="datetime-local" label="Cirugía - Inicio"
                                                v-model="form.InicioCirugia" hide-details="auto"
                                                :error="form.errors.has('InicioCirugia')"
                                                :error-messages="form.errors.get('InicioCirugia')"></v-text-field>
                                        </v-col>
                                        <!-- FinCirugia -->
                                        <v-col cols="12" sm="6">
                                            <v-text-field dense outlined type="datetime-local" label="Cirugía - Fin"
                                                v-model="form.FinCirugia" hide-details="auto"
                                                :error="form.errors.has('FinCirugia')"
                                                :error-messages="form.errors.get('FinCirugia')"></v-text-field>
                                        </v-col>
                                        <v-col cols="12 ">
                                            <Diagnosticos :form="form" formKey="Diagnosticos" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('Diagnosticos')"
                                                v-html="form.errors.get('Diagnosticos')"></div>
                                        </v-col>
                                        <v-col cols="12 ">
                                            <Procedimientos :form="form" formKey="Procedimientos" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('Procedimientos')"
                                                v-html="form.errors.get('Procedimientos')"></div>
                                        </v-col>
                                    </v-row>
                                    <!-- </v-sheet> -->
                                </v-row>
                            </v-col>
                            <v-col cols="12" md="6" class="pt-0">
                                <v-row>
                                    <!-- <v-sheet class="pa-4  " elevation="2"
                                        style="background-color: white; max-width: 750px; margin: auto; padding: 16px; height: 430px;"> -->
                                    <v-row align="center" class="pa-4  " elevation="2">
                                        <!-- Cirujanos -->
                                        <v-col cols="12 " sm="6" class="pt-0">
                                            <Cirujanos :form="form" :IdCuenta="atencion.IdCuenta" formKey="Cirujanos" />
                                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Cirujanos')"
                                                v-html="form.errors.get('Cirujanos')"></div>
                                        </v-col>
                                        <!-- Anestesiologos -->
                                        <v-col cols="12 " sm="6" class="pt-0">
                                            <Anestesiologos :form="form" :IdCuenta="atencion.IdCuenta"
                                                formKey="Anestesiologos" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('Anestesiologos')"
                                                v-html="form.errors.get('Anestesiologos')"></div>
                                        </v-col>
                                        <v-col cols="12 " class="pt-0">
                                            <Enfermeras :form="form" formKey="Enfermeras" />
                                            <div class="red--text text-caption ml-3"
                                                v-if="form.errors.has('Enfermeras')"
                                                v-html="form.errors.get('Enfermeras')"></div>
                                        </v-col>
                                        <v-col cols="12 " class="pt-0">
                                            <Tecnicos :form="form" formKey="Tecnicos" />
                                            <div class="red--text text-caption ml-3" v-if="form.errors.has('Tecnicos')"
                                                v-html="form.errors.get('Tecnicos')"></div>
                                        </v-col>
                                        <!-- IdTipoAnestesiaAplicada -->
                                        <v-col cols="12">
                                            <v-select dense outlined :items="tiposAnestesia" label="Anestesia aplicada"
                                                v-model="form.IdTipoAnestesiaAplicada" hide-details="auto"
                                                :error="form.errors.has('IdTipoAnestesiaAplicada')"
                                                :error-messages="form.errors.get('IdTipoAnestesiaAplicada')"></v-select>
                                        </v-col>

                                    </v-row>
                                    <!-- </v-sheet> -->
                                </v-row>
                            </v-col>
                            <v-col cols="12">
                                <v-sheet class="pa-4" elevation="2"
                                    style="background-color: white; max-width: 1540px; margin: auto;">
                                    <v-row align="center">
                                        <!-- Primera columna -->
                                        <v-col cols="12" md="6">
                                            <v-row>
                                                <!-- Inducción -->
                                                <v-col cols="12" sm="6">
                                                    <v-textarea dense outlined rows="2" label="Inducción"
                                                        v-model="form.Induccion" hide-details="auto"
                                                        :error="form.errors.has('Induccion')"
                                                        :error-messages="form.errors.get('Induccion')"></v-textarea>
                                                </v-col>
                                                <!-- Mantenimiento -->
                                                <v-col cols="12" sm="6">
                                                    <v-textarea dense outlined rows="2" label="Mantenimiento"
                                                        v-model="form.Mantenimiento" hide-details="auto"
                                                        :error="form.errors.has('Mantenimiento')"
                                                        :error-messages="form.errors.get('Mantenimiento')"></v-textarea>
                                                </v-col>
                                                <!-- Indicaciones -->
                                                <v-col cols="12">
                                                    <v-textarea dense outlined rows="2" label="Indicaciones"
                                                        v-model="form.Indicaciones" hide-details="auto"
                                                        :error="form.errors.has('Indicaciones')"
                                                        :error-messages="form.errors.get('Indicaciones')"></v-textarea>
                                                </v-col>
                                            </v-row>
                                        </v-col>
                                        <!-- Segunda columna -->
                                        <v-col cols="12" md="6">
                                            <v-row>
                                                <!-- Recuperación post anestésica -->
                                                <v-col cols="12" sm="6">
                                                    <v-textarea dense outlined rows="2"
                                                        label="Recuperación pos anestésica"
                                                        v-model="form.RecuperacionPostAnestesica" hide-details="auto"
                                                        :error="form.errors.has('RecuperacionPostAnestesica')"
                                                        :error-messages="form.errors.get('RecuperacionPostAnestesica')"></v-textarea>
                                                </v-col>
                                                <!-- Condiciones al abandonar SOP -->
                                                <v-col cols="12" sm="6">
                                                    <v-textarea dense outlined rows="2"
                                                        label="Condiciones al abandonar SOP"
                                                        v-model="form.CondicionAbandonarSop" hide-details="auto"
                                                        :error="form.errors.has('CondicionAbandonarSop')"
                                                        :error-messages="form.errors.get('CondicionAbandonarSop')"></v-textarea>
                                                </v-col>
                                                <!-- Destino del paciente -->
                                                <v-col cols="12">
                                                    <v-select dense outlined :items="destinosPaciente"
                                                        label="Destino del paciente" v-model="form.IdDestinoPaciente"
                                                        hide-details="auto"
                                                        :error="form.errors.has('IdDestinoPaciente')"
                                                        :error-messages="form.errors.get('IdDestinoPaciente')" @change="() => {
                                                            form.IdServicioDestino = null
                                                            form.OtroDestinoPaciente = null
                                                        }"></v-select>
                                                </v-col>
                                            </v-row>
                                        </v-col>
                                    </v-row>
                                </v-sheet>
                            </v-col>
                        </v-row>
                    </v-sheet>
                </v-col>
                <!-- <v-col cols="12" md="6">
                    <v-row> -->

                <!-- UltimoAnestEnSala -->
                <!-- <v-col cols="12" class="d-flex">
                            <span class="font-weight-bold pt-1 ml-3">¿Fue usted el último anestesiólogo en la
                                sala?</span>
                            <div style="width: 100px;" class="ml-2">
                                <v-switch dense outlined class="custom-switch"
                                    :label="form.UltimoAnestEnSala? 'SI': 'NO'" v-model="form.UltimoAnestEnSala"
                                    hide-details="auto" :error="form.errors.has('UltimoAnestEnSala')"
                                    :error-messages="form.errors.get('UltimoAnestEnSala')"
                                    @change="changeUltimoAnestEnSala" ref="UltimoAnestEnSala"></v-switch>
                            </div>
                        </v-col> -->

                <!-- IdUltimoAnestesiologo -->
                <!-- <v-col cols="12" class="d-flex">
                            <v-autocomplete dense outlined :items="medicos" item-value="IdEmpleado" item-text="text"
                                label="Ultimo Anestesiólogo" v-model="form.IdUltimoAnestesiologo" hide-details="auto"
                                :error="form.errors.has('IdUltimoAnestesiologo')"
                                :error-messages="form.errors.get('IdUltimoAnestesiologo')"></v-autocomplete>
                        </v-col> -->

                <!-- IdTipoAnestesiaAplicada -->
                <!-- <v-col cols="12">
                            <v-select dense outlined :items="tiposAnestesia" label="Anestesia aplicada"
                                v-model="form.IdTipoAnestesiaAplicada" hide-details="auto"
                                :error="form.errors.has('IdTipoAnestesiaAplicada')"
                                :error-messages="form.errors.get('IdTipoAnestesiaAplicada')"></v-select>
                        </v-col> -->

                <!-- OtraAnestesiaAplicada -->
                <!-- <v-col cols="12">
                            <v-textarea dense outlined rows="1" label="Otra anestesia aplicada"
                                v-model="form.OtraAnestesiaAplicada" hide-details="auto"
                                :error="form.errors.has('OtraAnestesiaAplicada')"
                                :error-messages="form.errors.get('OtraAnestesiaAplicada')"></v-textarea>
                        </v-col> -->

                <!-- Grafica -->
                <!-- <v-col cols="12" sm="6">
                            <v-btn-toggle dense>
                                <v-btn :class="{ 'primary': !!form.Grafica }">
                                    GRAFICA
                                </v-btn>
                                <v-btn class="primary" @click="openUploadGrafica()" v-if="!form.Grafica">
                                    <v-icon class="white--text" dark>mdi-cloud-upload</v-icon>
                                </v-btn>
                                <v-btn class="primary" @click="deleteUploadGrafica()" v-else>
                                    <v-icon class="white--text" dark>mdi-delete</v-icon>
                                </v-btn>
                            </v-btn-toggle>

                            <div class="red--text text-caption ml-3"
                                v-if="form.errors.has('Grafica')"
                                v-html="form.errors.get('Grafica')"
                            ></div>
                        </v-col> -->

                <!-- Balance -->
                <!-- <v-col cols="12" sm="12">
                            <v-text-field dense outlined rows="1" label="Balance" v-model="form.Balance"
                                hide-details="auto" :error="form.errors.has('Balance')"
                                :error-messages="form.errors.get('Balance')"></v-text-field>
                        </v-col> -->

                <!-- </v-row>
                </v-col> -->
                <!-- <v-col cols="12" md="6">
                    <v-row> -->

                <!-- Nota Presuntiva -->
                <!-- <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="3" label="Medicación Preanestésica"
                                v-model="form.Induccion" hide-details="auto" :error="form.errors.has('Induccion')"
                                :error-messages="form.errors.get('Induccion')"></v-textarea>
                        </v-col> -->
                <!-- Médico Pro Anestesiologo -->
                <!-- <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="3" label="Médico Pro Anestesiologo"
                                v-model="form.Induccion" hide-details="auto" :error="form.errors.has('Induccion')"
                                :error-messages="form.errors.get('Induccion')"></v-textarea>
                        </v-col> -->





                <!-- IdServicioDestino -->
                <!-- <v-col cols="12" v-if="form.IdDestinoPaciente==4">
                            <v-autocomplete dense outlined :items="serviciosHos" label="Servicio de destino"
                                v-model="form.IdServicioDestino" hide-details="auto"
                                :error="form.errors.has('IdServicioDestino')"
                                :error-messages="form.errors.get('IdServicioDestino')"></v-autocomplete>
                        </v-col> -->
                <!-- OtroDestinoPaciente -->
                <!-- <v-col cols="12" v-if="form.IdDestinoPaciente==5">
                            <v-textarea dense outlined rows="1" label="Otro destino del paciente"
                                v-model="form.OtroDestinoPaciente" hide-details="auto"
                                :error="form.errors.has('OtroDestinoPaciente')"
                                :error-messages="form.errors.get('OtroDestinoPaciente')"></v-textarea>
                        </v-col> -->
                <!-- </v-row>
                </v-col> -->
            </v-row>
            <v-row>

            </v-row>
        </v-card-text>
        <v-divider class="my-0"></v-divider>
        <v-card-actions>
            <v-spacer></v-spacer>
            <!-- <v-btn color="warning" @click="submitForm">Firmar</v-btn> -->
            <!-- <v-btn color="info" @click="goReport()" v-if="form.IdReporteAnestesiologo">Documento</v-btn> -->
            <v-btn color="green" dark @click="goReport()" v-if="form.IdReporteAnestesiologo">Documento</v-btn>

            <v-btn color="success" @click="onUpdate()" :loading="saving"
                v-if="form.IdReporteAnestesiologo">Actualizar</v-btn>

            <v-btn color="green" dark @click="onSave()" :loading="saving"
                v-if="!form.IdReporteAnestesiologo">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import Diagnosticos from './Diagnosticos.vue'
import Procedimientos from './Procedimientos.vue'
import Drenajes from './Drenajes.vue'
import PreOperatoerio from '../ReporteAnestesiologo/PreOperatorio.vue'
import NotaIngreso from  '../../views/atencion/notas.vue'
import Cirujanos from   './Cirujano.vue'
//import Cirujanos from   '../Programacion/Cirujanos.vue'
/* import Anestesiologos from '../ReporteAnestesiologo/Anestesiologo.vue'*/
// import Anestesiologos from  '../Programacion/Anestesiologos.vue'
import Anestesiologos from  './Anestesiologo.vue'
 import Enfermeras from  '../ReporteAnestesiologo/Enfermeros.vue'
 import Tecnicos from   '../ReporteAnestesiologo//TecEnfermeros.vue'
import Monitoreo from  './Monitoreo.vue'
import Recetas from  '../../components/ReporteAnestesiologo/RecetasMed.vue'
import TriajeEvolucion from  '../../../../../../Emergencia/Resources/assets/js/components/Evolucion/TriajeEvolucion.vue'
import Derivacion from  '../../views/atencion/derivacion.vue'




import { mapState,mapGetters } from 'vuex'
export default {
    props: {
  
      programacion: {
            type: Object,
            required: true,
        },
     
    },
    components: {
        Diagnosticos,
        Procedimientos,
        PreOperatoerio,
        NotaIngreso,
        Drenajes,
        Cirujanos,
        Anestesiologos,
        Enfermeras,
       // SignoVital,
        Recetas,
        Tecnicos,
        TriajeEvolucion,
        Monitoreo

    },

    data() {
        return {
            title: 'Reporte Anestesiólogo',
            apiResource: '/cqx/reporte-anestesiologo',
            saving: false,
            estanciasX : [],

          

            form: new Form({
                IdReporteAnestesiologo: null,
                IdProgramacion: null,

                InicioAnestesia: null,
                FinAnestesia: null,
                InicioCirugia: null,
                FinCirugia: null,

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
                IdAtencion: null,

                Grafica: null,
                Balance: null,
                Procedimientos: [],
                Diagnosticos: [],
                Enfermeras: [],
                Tecnicos: [],
                Cirujanos: [],
                Anestesiologos: [],

            }),
        }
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
     

        serviciosHos() {
            return this.servicios.filter(x => x.IdTipoServicio==3)
        },
        _estancias() {
            if (this.emerHosp) {
                this.estanciasX = this.estanciasX || []; // Si es undefined, lo inicializa como un array vacío
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia);
            }
            return (this.estanciasX || []).filter(estancia => estancia.TieneSignos > 0);
        },
        signosVitales() {
            console.log("Evoluciones en Centro Quirúrgico:", this.evoluciones); // <- Ver si hay datos
            const evolucion = this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {};
            return evolucion.SignoVital;
        }
    },

    watch: {
        'reporteAnestesiologo': {
            handler(value) {
                if(value?.IdReporteAnestesiologo) {
                    let reporte = JSON.parse(JSON.stringify(value))
                    reporte.InicioAnestesia = this.$moment(reporte.InicioAnestesia).format('YYYY-MM-DDTHH:mm')
                    reporte.FinAnestesia = this.$moment(reporte.FinAnestesia).format('YYYY-MM-DDTHH:mm')
                    reporte.InicioCirugia = this.$moment(reporte.InicioCirugia).format('YYYY-MM-DDTHH:mm')
                    reporte.FinCirugia = this.$moment(reporte.FinCirugia).format('YYYY-MM-DDTHH:mm')
                    this.form.fill(reporte)
                } else {
                    this.form.reset()
                    this.form.IdProgramacion = this.programacion.IdProgramacion
                    this.form.InicioAnestesia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.FinAnestesia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.InicioCirugia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                    this.form.FinCirugia = this.$moment().startOf('hour').format('YYYY-MM-DDTHH:mm')
                }
            },
            immediate: true
        }
    },
    

    methods: {
        // goReport() {
        //     const url = `${this.apiResource}/${this.form.IdReporteAnestesiologo}/report`
        //     window.open(url, '_blank')
        // },
        goReport() {
            const url = `${this.apiResource}/${this.form.IdReporteAnestesiologo}/report`
            window.open(url, '_blank')
        },
        // generatePDF(item) {
        //     const url = `/cqx/pdf/escalaDownton`
        //     window.open(url, '_blank');
        // },


        changeUltimoAnestEnSala(value) {
            if(value===true){
                let IdEmpleado = this.$user().IdEmpleado
                // IdEmpleado = 4526
                const medico = this.medicos.find(x => x.IdEmpleado==IdEmpleado)
                if(medico) {
                    this.form.IdUltimoAnestesiologo = medico.IdEmpleado
                }else {
                    this.$nextTick(() => {
                        this.form.UltimoAnestEnSala = false
                    })
                    this.$toast('warning', 'No se encontro su usuario en el listado de médicos')
                }
            } 
        },
        goGraficaSV(estancia) {
            let IdAtencion = estancia ? estancia.IdAtencion : this.atencion.IdAtencion
            const path = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${estancia?.IdEstancia ?? 0}`
            window.open(path, '_blank')
        },
        
        navigateTo(name) {
            const routeName = `emer.atencion.evolucion.${name}`

            const currentRoute = this.$router.currentRoute
            // Comprueba si la ruta a la que intentas navegar es diferente de la ruta actual
            if (currentRoute.name !== routeName) {
                // Utiliza router.replace en lugar de router.push
                this.$router.replace({ name: routeName })
            }
        },

        deleteUploadGrafica() {
            this.form.Grafica = null
        },

        openUploadGrafica() {
            const input = document.createElement('input')
            input.type = 'file'
            input.style.display = 'none'
            input.accept = 'image/*'

            document.body.appendChild(input)
            input.click()

            const vm = this
            input.onchange = (e) => {
                const file = e.target.files[0]
                var reader = new FileReader();
                reader.onload = function(event) {
                    const contenidoBase64 = event.target.result;
                    vm.form.Grafica = contenidoBase64
                    document.body.removeChild(input);
                };
                reader.readAsDataURL(file);
            }

        },

        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion
            try {
                this.saving = true
                const {data} = await this.form.post(`${this.apiResource}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ANESTESIOLOGO', data.data)
                this.$toast('success', 'Reporte anestesiólogo guardado correctamente');
            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        },

        async onUpdate() {
            try {
                this.saving = true
                const {data} = await this.form.put(`${this.apiResource}/${this.form.IdReporteAnestesiologo}`)
                this.$store.commit('cqx/atencion/SET_REPORTE_ANESTESIOLOGO', data.data)
                this.$toast('success', 'Reporte anestesiólogo actualizado correctamente');
            } catch (error) {
                console.error(error)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style scoped>
    .custom-switch {
        margin-top: 0px;
    }

    .custom-switch >>> label {
        margin-bottom: 0px;
    }
    
</style>
