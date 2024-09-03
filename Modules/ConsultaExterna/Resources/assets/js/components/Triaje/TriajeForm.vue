<template>
    <v-dialog v-model="dialog" width="800" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}


                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <BuscarCuenta
                    ref="BuscarCuenta"
                    @searched="handleBuscarCuenta"
                    @onClear="handleClearBuscarCuenta"
                    v-if="action=='create' && !atencion.IdAtencion"
                />

                <v-row>
                    <v-col cols="12">
                        <InfoAtencion :action="action" :paciente="paciente" :atencion="atencion" @click:clear="clearForm()" />

                        <span class="text-caption red--text pl-3"
                            v-if="form.errors.has('IdOrdenPago')"
                            v-html="form.errors.get('IdOrdenPago')"
                        ></span>
                    </v-col>

                    <v-col cols="12" sm="5">
                        <InfoPaciente :paciente="paciente" :atencion="atencion" />

                        <InfoFiliacion class="mt-3"
                            ref="InfoFiliacion"
                            v-if="form.TieneSis || esAtencionSis"
                            :loading="loadingFiliacion"   
                        />

                        <span class="text-caption red--text pl-3"
                            v-if="form.errors.has('Filiacion.FechaCaducidad')"
                            v-html="form.errors.get('Filiacion.FechaCaducidad')"
                        ></span>
                  
                        <br>
                        <div v-if="!esmasculino && paciente.IdCondicionMaterna !== 2">
                                <label class="grey--text">¿Es gestante? </label>
                                <div class="form-check" >
                                    <input class="form-check-input" :disabled="isdisabled" type="radio" v-model="paciente.IdCondicionMaterna" id="flexRadioDefault1" value="1">
                                    <label class="form-check-label" for="flexRadioDefault1">
                                      Si
                                    </label>
                                  </div>
                                  <div class="form-check">
                                    <input class="form-check-input" :disabled="isdisabled" type="radio" v-model="paciente.IdCondicionMaterna" id="flexRadioDefault2" value="0" checked>
                                    <label class="form-check-label" for="flexRadioDefault2">
                                      No
                                    </label>
                                  </div>
                                </div>

                    </v-col>

                    <v-col cols="12" sm="7">
                        <v-row>
                            <!-- Presion -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`P.A ${rangeStr(vnPS)}/${rangeStr(vnPD)}`"
                                    v-model="form.Presion"
                                    hide-details="auto"
                                    :error="form.errors.has('Presion')"
                                    :error-messages="form.errors.get('Presion')"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <!-- Temperatura -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`Temp ${rangeStr(vnTemp)}`"
                                    v-model="form.Temperatura"
                                    hide-details="auto"
                                    :error="form.errors.has('Temperatura')"
                                    :error-messages="form.errors.get('Temperatura')"
                                    suffix="°C"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>

                            <!-- Pulso -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`Pulso ${rangeStr(vnPulso)}`"
                                    v-model="form.Pulso"
                                    hide-details="auto"
                                    :error="form.errors.has('Pulso')"
                                    :error-messages="form.errors.get('Pulso')"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <!-- FrecRespiratoria -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`F.R ${rangeStr(vnFR)}`"
                                    v-model="form.FrecRespiratoria"
                                    hide-details="auto"
                                    :error="form.errors.has('FrecRespiratoria')"
                                    :error-messages="form.errors.get('FrecRespiratoria')"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <!-- FrecCardiaca -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`F.C ${rangeStr(vnFC)}`"
                                    v-model="form.FrecCardiaca"
                                    hide-details="auto"
                                    :error="form.errors.has('FrecCardiaca')"
                                    :error-messages="form.errors.get('FrecCardiaca')"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <!-- SatO2 -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`SATO2 ${rangeStr(vnSAT)}`"
                                    v-model="form.SatO2"
                                    hide-details="auto"
                                    :error="form.errors.has('SatO2')"
                                    :error-messages="form.errors.get('SatO2')"
                                    suffix="%"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <!-- Peso -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    label="Peso"
                                    v-model="form.Peso"
                                    hide-details="auto"
                                    :error="form.errors.has('Peso')"
                                    :error-messages="form.errors.get('Peso')"
                                    suffix="Kg"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <!-- Talla -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    label="Talla"
                                    v-model="form.Talla"
                                    hide-details="auto"
                                    :error="form.errors.has('Talla')"
                                    :error-messages="form.errors.get('Talla')"
                                    suffix="cm"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <!-- Pab -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    label="PAB"
                                    v-model="form.Pab"
                                    hide-details="auto"
                                    :error="form.errors.has('Pab')"
                                    :error-messages="form.errors.get('Pab')"
                                    suffix="cm"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <!-- Fecha -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    disabled
                                    type="date"
                                    label="Fecha de atención"
                                    v-model="form.Fecha"
                                    hide-details="auto"
                                    :error="form.errors.has('Fecha')"
                                    :error-messages="form.errors.get('Fecha')"
                                    :readonly="!mismoFinanciamiento"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" v-if="(form.TieneSis && esAtencionSoat) || tieneEmpleadoAutoriza">
                                <CBuscadorEmpleado @selected="selected" 
                                    label="Autorizado Por" 
                                    :empleado="empleadoAutoriza"
                                    :error="form.errors.has('IdEmpleadoAutoriza')"
                                    :error-messages="form.errors.get('IdEmpleadoAutoriza')"  />
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12" class="py-0" v-if="!mismoFinanciamiento && !actionSoat">
                        <v-alert dense outlined color="warning" icon="mdi-alert">
                            {{ message }}
                        </v-alert>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-alert dense outlined type="error" v-if="_faltaPagarConsulta && !form.TieneSis && !loadingFiliacion" icon="mdi-cash-clock">
                    El paciente es particular, no pagó consulta médica
                </v-alert>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="(action=='create' && mismoFinanciamiento && !actionSoat) /*|| (action=='create' && actionSoat)*/"
                    :loading="saving"
                    :disabled="loadingForm && loadingFiliacion"
                >Guardar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Eliminar</v-btn>
            </v-card-actions>
            <ConfirmSoat ref="ConfirmSoat" @value="valueConfirmSoat" />
        </v-card>
    </v-dialog>
</template>

<script>
import BuscarCuenta from './BuscarCuenta.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoAtencion from './InfoAtencion.vue'
import ConfirmSoat from './ConfirmSoat.vue'



import { mapState } from 'vuex'

export default {
    components: {
        InfoPaciente,
        BuscarCuenta,
        InfoAtencion,
        ConfirmSoat
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'CE - TRIAJE',
            dialog: false,
            saving: false,
            loading: false,
            isdisabled: false,

            form: new Form({
                IdCuenta: null,
                NroHistoria: null,
                IdAtencion: null,
                Pulso: null,
                Temperatura: null,
                Presion: null,
                FrecCardiaca: null,
                FrecRespiratoria: null,
                Peso: null,
                Talla: null,
                SatO2: null,
                CondicionMaterna: null,
                Pab: null,
                TieneSis: false,
                IdEmpleadoAutoriza: null,
             
                

                Fecha: '01/05/2024',
            }),

            meta: {
                valoresNormales: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            index: null,
            action: null,

            PESO: 1,    //no
            TALLA: 2,   //no
            PS: 4,
            PD: 5,
            TEMP: 6,
            FC: 7,
            FR: 8,
            PULSO: 9,
            SAT: 10,
           

            // paciente: {},
            paciente: {},
            atencion: {},

            loadingAtencion: false,

            loadingFiliacion: false,

            // validacion sis
            mismoFinanciamiento: true,
            message: null,
            actionSoat: false,
            empleadoAutoriza: [],
            tieneEmpleadoAutoriza: false,
        }
    },

    computed: {

        esmasculino() {
            return this.paciente.Sexo === 'Masculino';
        },
        
        /*_mismoFinanciamiento(){

        },*/
  
        ...mapState({
            valoresNormales: state => state.repo.maestras.triajeValoresNormales,
        }),

        edadDias() {
            let tipoEdad = this.atencion.IdTipoEdad
            let edad = this.isNull(this.atencion.Edad)? 0: parseInt(this.atencion.Edad)
            if(isNaN(edad)) edad = 0

            if( !this.isNull(tipoEdad) ){
                if( tipoEdad==1) { //anios
                    return edad * 365
                }
                if( tipoEdad==2) { //mes
                    return edad * 30
                }
                if( tipoEdad==3) { //dias
                    return edad
                }
            }
            return 0
        },

        _valoresNormales() {
            const IdTipoSexo = parseInt(this.paciente.IdTipoSexo)

            const EdadDias300Anios = 300 * 365;

            return this.valoresNormales.filter(x => {
                const EdadFinalEnDia = x.EdadFinalEnDia!=null? x.EdadFinalEnDia: EdadDias300Anios

                const matchSexo = [IdTipoSexo, 0].includes(x.SexoPaciente)

                const matchEdad = x.EdadInicialEnDia <= this.edadDias && this.edadDias <= EdadFinalEnDia

                return matchSexo && matchEdad
            })
        },

        loadingForm() {
            return ( this.loadingMeta || this.loadingFiliacion);
        },
        vnPS() { return this.getValorNormal(this.PS) },
        vnPD() { return this.getValorNormal(this.PD) },
        vnFR() { return this.getValorNormal(this.FR) },
        vnFC() { return this.getValorNormal(this.FC) },
        vnSAT() { return this.getValorNormal(this.SAT) },
        vnPulso() { return this.getValorNormal(this.PULSO) },
        vnTemp() { return this.getValorNormal(this.TEMP) },


        esAtencionSis() {
            return this.atencion.IdFuenteFinanciamiento==3
        },

        _faltaPagarConsulta() {
            return this.atencion
                && this.atencion?.GeneraPago===true
                && this.atencion?.OrdenPago?.EstadoFacturacion.IdEstadoFacturacion!==4
                && this.atencion?.CostoCeroCe===false
        },

        esAtencionSoat() {
            return this.atencion.IdFuenteFinanciamiento == 4
        }
    },
    mounted() {
    if (this.registro) {
      this.cargarRegistro();
    }
    // this.checkGender();
  },

    methods: {
        
        clearForm() {
            this.form.clear()
            this.form.reset()
            this.paciente = {}
            this.atencion = {}
            //validacion sis
            this.message = null
            this.mismoFinanciamiento = true
            this.empleadoAutoriza = []
            this.tieneEmpleadoAutoriza = false
        },
        handleChange(value) {
      //console.log("Nuevo valor:", value);
    },
        rangeStr(vn, dev=false) {
            let range = this.rangeArr(vn)

            if(dev){
                console.log({vn, range})
            }

            if(range.length > 0) {
                return '['+ range.join(' - ')+' ]'
            }
            return ''
        },
        // checkGender() {
        //     if (this.paciente.sexo === 'Masculino') {
        //         this.form.CondicionMaterna = 0; // Marca "No" por defecto
        //     }
        // },

        rangeArr(vn) {
            let range = []
            if(vn){
                range = [
                    parseInt(vn.ValorNormalMinimo),
                    parseInt(vn.ValorNormalMaximo),
                ]
            }
            return range
        },

        getValorNormal(key) {
            let range = []
            let item = this._valoresNormales.find(x => x.IdTriajeVariable==key) || null
            return item
        },

        async handleBuscarCuenta({atencion, paciente, triaje})
        {
            this.atencion = atencion
            this.paciente = paciente
            this.form.IdAtencion = atencion.IdAtencion
            this.form.NroHistoria = paciente.NroHistoria
            this.form.Fecha = this.$moment(atencion.FechaIngreso).format('YYYY-MM-DD')
            
            let esmasculino = paciente.Sexo === 'Masculino';

            if (esmasculino) {
                this.isdisabled = true; // deshabilita
                this.paciente.IdCondicionMaterna = 0; // Marca "No" por defecto
                this.paciente.EsGestante = 0; // No es gestante por defecto para masculinos
            } else {
                let condicionMaterna = this.paciente.IdCondicionMaterna;

                if (condicionMaterna === 1) {
                    this.isdisabled = true; // deshabilita
                    this.paciente.EsGestante = 1; // Es gestante
                } else if (condicionMaterna === 0) {
                    this.isdisabled = false; // habilita
                    this.paciente.EsGestante = 0; // No es gestante
                } else if (condicionMaterna === 2) {
                    this.isdisabled = true; // deshabilita
                    this.paciente.EsGestante = 0; // Condición "Puérpera", no es gestante
                } else {
                    this.isdisabled = false; // habilita6
                    this.paciente.EsGestante = null; // Condición materna no definida
                }
            }

            await this.buscarFiliacion(paciente.NroDocumento, paciente.CodigoSIS)
            //this.form.TieneSis = true
            if(this.form.TieneSis){
                if (this.atencion.IdFuenteFinanciamiento == 1) {
                    this.mismoFinanciamiento = false
                    this.message = 'El Paciente tiene SIS, cambiar Financiamiento'
                    return
                }
                if(this.atencion.IdFuenteFinanciamiento == 4){
                    this.actionSoat = true
                    this.mismoFinanciamiento = false
                    this.$refs.ConfirmSoat.openForm()                    
                }
            }else {
                if (this.atencion.IdFuenteFinanciamiento == 3) {
                    this.mismoFinanciamiento = false
                    this.message = 'El Paciente no cuenta con SIS, cambiar Financiamiento'
                }
            }

        },

        handleClearBuscarCuenta(){
            this.atencion = {}
            this.paciente = {}
        },

        async openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            // if(!this.loadedMeta) this.getMeta()
            if(action!='create'){
                try {
                    this.loading = true
                    const {data} = await this.form.get(`/ce/triajes/${item.IdAtencion}`)
                    item = data.data                  

                    this.form.IdCuenta = item.IdCuenta,
                    this.form.NroHistoria = item.NroHistoriaClinica

                    this.form.IdAtencion = item.IdAtencion,
                    this.form.Pulso = item.TriajePulso
                    this.form.Temperatura = item.TriajeTemperatura

                    this.form.FrecCardiaca = item.TriajeFrecCardiaca
                    this.form.FrecRespiratoria = item.TriajeFrecRespiratoria
                    this.form.Peso = item.TriajePeso
                    this.form.Talla = item.TriajeTalla
                    this.form.SatO2 = item.TriajeSaturacion
                    this.form.Presion = item.TriajePresion
                    //this.form.CondicionMaterna = item.CondicionMaterna
                    this.form.Pab = item.TriajePab 
                 
                    this.form.Fecha = item.TriajeFecha? this.$moment(item.TriajeFecha).format('YYYY-MM-DD'): null
                    this.atencion = item.Atencion
                    this.paciente = item.Paciente

                    this.form.IdEmpleadoAutoriza = item.IdEmpleadoAutoriza
                    this.empleadoAutoriza = [item.EmpleadoAutoriza]
                    this.tieneEmpleadoAutoriza = item.IdEmpleadoAutoriza ? true : false                  

                    let esmasculino = this.paciente.Sexo === 'Masculino';

                    if (esmasculino) {
                        this.isdisabled = true; // deshabilita
                        this.paciente.IdCondicionMaterna = 0; // Marca "No" por defecto
                        this.paciente.EsGestante = 0; // No es gestante por defecto para masculinos
                    } else {
                        let condicionMaterna = this.paciente.IdCondicionMaterna;

                        if (condicionMaterna === 1) {
                            this.isdisabled = true; // deshabilita
                            this.paciente.EsGestante  = 1; // Es gestante
                        } else if (condicionMaterna === 0) {
                            this.isdisabled = false; // habilita
                            this.paciente.EsGestante  = 0; // No es gestante
                        } else if (condicionMaterna === 2) {
                            this.isdisabled = true; // deshabilita
                            this.paciente.EsGestante  = 0; // Condición "Puérpera", no es gestante
                        } else {
                            this.isdisabled = false; // habilita6
                            this.paciente.EsGestante  = null; // Condición materna no definida
                        }
                    }                

                    if(this.esAtencionSis){
                        this.$nextTick(() => {
                            this.$refs.InfoFiliacion.fillData(this.atencion.Filiacion)
                        })
                    }

                } catch (error) {
                    console.error(error.message)
                    this.toast('error', 'No se pudo recuperar la informacion del triaje CE.')
                } finally {
                    this.loading = false
                }
            }
        },
        cargarRegistro() {
            if (this.registro.CondicionMaterna !== undefined) {
                this.form.CondicionMaterna = this.registro.CondicionMaterna;
            }
        },

  

        closeForm(){
            if(this.esAtencionSis || this.form.TieneSis){
                this.$refs.InfoFiliacion.clearData()
            }

            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.paciente = {}
            this.atencion = {}

            this.message = null
            this.mismoFinanciamiento = true
            this.empleadoAutoriza = []
            this.tieneEmpleadoAutoriza = false
        },

        async onSubmit() {
            this.form.Filiacion = this.esAtencionSis? this.atencion.Filiacion: null
            // this.form.Filiacion.FechaCaducidad = '2024-01-14'
            try {
                // Validar CondicionMaterna
                // if (this.paciente.IdCondicionMaterna === null || this.paciente.IdCondicionMaterna=== undefined) {
                //     this.$toast('warning', 'Debe seleccionar una opción para la condición materna');
                //     return; 
                // }
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/ce/triajes`: `/ce/triajes/${this.form.IdAtencion}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Triaje Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Triaje Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Triaje Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.form.errors.has('TriajeFecha') && this.$toast('warning', this.form.errors.get('TriajeFecha'))
                this.form.errors.has('IdAtencion') && this.$toast('warning', this.form.errors.get('IdAtencion'))
                if(error.response && error.response.status!=422){
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaSignosVitalesForm',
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


        async buscarFiliacion(numero, tipoDocumento) {
            try {
                this.loadingFiliacion = true
                const params = {
                    TipoBusqueda: 'PorDocumento', // PorFiliacion
                    TipoDocumento: tipoDocumento,//1, //DNI
                    NroDocumento: numero,
                }

                const {data} = await axios.get(`/buscar/filiacion-sis`, {params})
                
                if(data.status) {
                    this.form.TieneSis = true
                    const filiacion = data.filiacion
                    const item = {
                        IdSiaSis: filiacion.idSiasis,
                        CodigoAsegurado: filiacion.CodigoAsegurado,
                        CodigoEstab: filiacion.CodigoEstablAdscripcion,
                        UbicacionEstab: filiacion.DescEESSUbigeo,
                        DescripcionEstab: filiacion.Establecimiento,
                        Estado: filiacion.Estado,
                        FechaCaducidad: filiacion.FechaCaducidad,
                    }

                    this.atencion.Filiacion = item

                    this.$nextTick(() => {
                        this.$refs.InfoFiliacion.fillData(item)
                    })
                   
                }else{
                    this.$toast('warning', data.message)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener datos de filiacion')                
            } finally {
                this.loadingFiliacion = false
            }
        },

        selected(empleado){
            if (empleado) this.form.IdEmpleadoAutoriza = empleado.value
            else this.form.IdEmpleadoAutoriza = null     
        },

        valueConfirmSoat(action, empleado){
            if (action == 'ACCEPT') {              
                this.actionSoat = false
                this.mismoFinanciamiento = true
                this.empleadoAutoriza = [empleado]
                this.form.IdEmpleadoAutoriza = empleado.value
            }else{
                this.actionSoat = true
                this.mismoFinanciamiento = false
            }
        }
    }
}
</script>

<style>

</style>
