<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <div v-if="action=='create' && !atencion.IdAtencion">
                    <BuscarCuenta
                            ref="BuscarCuenta"
                            @searched="handleBuscarCuenta"
                            @onClear="handleClearBuscarCuenta"
                            v-if="action=='create' && !atencion.IdAtencion"
                        />
                </div>
                <v-btn small rounded depressed class="mt-0 ml-4 mb-0 error" 
                    @click="clearForm()"
                    v-if="action=='create' && atencion.IdAtencion"
                >
                    <v-icon small>mdi-broom</v-icon>&nbsp;Limpiar
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!-- <v-col v-if="action=='create' && !atencion.IdAtencion">
                        <BuscarCuenta
                            ref="BuscarCuenta"
                            @searched="handleBuscarCuenta"
                            @onClear="handleClearBuscarCuenta"
                            v-if="action=='create' && !atencion.IdAtencion"
                        />
                    </v-col> -->
                    <v-col cols="12" sm="5">
                        <InfoAtencion :action="action" :paciente="paciente" :atencion="atencion" />

                        <span class="text-caption red--text pl-3"
                            v-if="form.errors.has('IdOrdenPago')"
                            v-html="form.errors.get('IdOrdenPago')"
                        ></span>
                        
                    </v-col>
                    <v-col cols="12" sm="7">
                        <InfoPaciente :paciente="paciente" :atencion="atencion" />
                    </v-col>
                    
                    <v-col cols="12" sm="5" class="mt-1">
                        <InfoFiliacion
                            ref="InfoFiliacion"
                            v-if="esAtencionSis"
                            :loading="loadingFiliacion"
                        />
                        <span class="text-caption red--text pl-3"
                            v-if="form.errors.has('Filiacion.IdSiaSis')"
                            v-html="form.errors.get('Filiacion.IdSiaSis')"
                        ></span><br>
                        <span class="text-caption red--text pl-3"
                            v-if="form.errors.has('Filiacion.FechaCaducidad')"
                            v-html="form.errors.get('Filiacion.FechaCaducidad')"
                        ></span>

                        <!-- <br> -->
                        <div v-if="paciente.Sexo !== 'Masculino' " class="mt-n3">

                            <div v-if="atencion.IdAtencion != null && atencion.IdCondicionAlta == null">
                                <label class="black--text">Condición Materna</label> <br>
                                <!-- <div class="d-flex align-center">
                                    <div class="form-check mr-4">
                                    <input
                                        class="form-check-input"
                                        :disabled="isdisabled"
                                        type="radio"
                                        v-model="form.CondicionMaterna"
                                        id="flexRadioDefault1"
                                        value="1"
                                    />
                                    <label class="form-check-label" for="flexRadioDefault1">
                                        Sí
                                    </label>
                                    </div>

                                    <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        :disabled="isdisabled"
                                        type="radio"
                                        v-model="form.CondicionMaterna"
                                        id="flexRadioDefault2"
                                        value="0"
                                    />
                                    <label class="form-check-label" for="flexRadioDefault2">
                                        No
                                    </label>
                                    </div>
                                </div> -->
                                <PacienteCondicionMaterna 
                                    :IdPaciente="paciente.IdPaciente" :Name="paciente.ApellidosNombres" 
                                    :IdCondicionMaterna.sync="paciente.IdCondicionMaterna" ref="PacienteCondicionMaterna" 
                                    @updated="handleCondicionMaternaUpdated"
                                />
                            </div>
                        </div>
                    </v-col>

                    <v-col cols="12" sm="7" class="mt-2">
                        <v-row dense>
                            <!-- Presion -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`P. A ${rangeStr(vnPS)}/${rangeStr(vnPD)}`"
                                    v-model="form.Presion"
                                    hide-details="auto"
                                    :error="form.errors.has('Presion')"
                                    :error-messages="form.errors.get('Presion')"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    @keypress="onlyNumber($event)"
                                    maxlength="7"
                                    minlength="5"
                                ></v-text-field>
                            </v-col>
                            <!-- Temperatura -->
                                <v-col cols="6" sm="6">
                                    <v-text-field dense outlined
                                        type="tel"
                                        :label="`Temp ${rangeStr(vnTemp)}`"
                                        v-model="form.Temperatura"
                                        hide-details="auto"
                                        :error="form.errors.has('Temperatura')"
                                        :error-messages="form.errors.get('Temperatura')"
                                        suffix="°C"
                                        :clearable="clearable"
                                        :readonly="readonly"
                                        @keypress="onlyNumber($event)"
                                        maxlength="5"
                                        minlength="2"
                                    ></v-text-field>
                                </v-col>

                            <!-- Pulso -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`Pulso ${rangeStr(vnPulso)}`"
                                    v-model="form.Pulso"
                                    hide-details="auto"
                                    :error="form.errors.has('Pulso')"
                                    :error-messages="form.errors.get('Pulso')"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    @keypress="onlyNumber($event)"
                                    @input="form.FrecCardiaca = $event" 
                                    maxlength="3"
                                    minlength="2"
                                ></v-text-field>
                            </v-col>
                            <!-- FrecRespiratoria -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`F.R ${rangeStr(vnFR)}`"
                                    v-model="form.FrecRespiratoria"
                                    hide-details="auto"
                                    :error="form.errors.has('FrecRespiratoria')"
                                    :error-messages="form.errors.get('FrecRespiratoria')"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    @keypress="onlyNumber($event)"
                                    maxlength="2"
                                    minlength="1"
                                ></v-text-field>
                            </v-col>
                            <!-- FrecCardiaca -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`F.C ${rangeStr(vnFC)}`"
                                    v-model="form.FrecCardiaca"
                                    hide-details="auto"
                                    :error="form.errors.has('FrecCardiaca')"
                                    :error-messages="form.errors.get('FrecCardiaca')"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    @keypress="onlyNumber($event)"
                                    maxlength="3"
                                    minlength="2"
                                ></v-text-field>
                            </v-col>
                            <!-- SatO2 -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    :label="`SATO2 ${rangeStr(vnSAT)}`"
                                    v-model="form.SatO2"
                                    hide-details="auto"
                                    :error="form.errors.has('SatO2')"
                                    :error-messages="form.errors.get('SatO2')"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    suffix="%"
                                    @keypress="onlyNumber($event)"
                                    maxlength="3"
                                    minlength="2"
                                ></v-text-field>
                            </v-col>
                            <!-- Peso -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    label="Peso"
                                    v-model="form.Peso"
                                    hide-details="auto"
                                    :error="form.errors.has('Peso')"
                                    :error-messages="form.errors.get('Peso')"
                                    suffix="Kg"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    @keypress="onlyNumber($event)"
                                    maxlength="7"
                                    minlength="2"
                                ></v-text-field>
                            </v-col>
                            <!-- Talla -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    type="tel"
                                    label="Talla"
                                    v-model="form.Talla"
                                    hide-details="auto"
                                    :error="form.errors.has('Talla')"
                                    :error-messages="form.errors.get('Talla')"
                                    suffix="cm"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    @keypress="onlyNumber($event)"
                                    maxlength="7"
                                    minlength="2"
                                ></v-text-field>
                            </v-col>
                            <!-- Pab -->
                            <v-col cols="6" sm="6">
                                <v-text-field dense outlined
                                    label="PAB"
                                    v-model="form.Pab"
                                    hide-details="auto"
                                    :error="form.errors.has('Pab')"
                                    :error-messages="form.errors.get('Pab')"
                                    suffix="cm"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    @keypress="onlyNumber($event)"
                                    maxlength="7"
                                    minlength="2"
                                ></v-text-field>
                            </v-col>
                            <!-- Fecha -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    disabled
                                    type="date"
                                    label="Fecha de registro"
                                    v-model="form.Fecha"
                                    hide-details="auto"
                                    :error="form.errors.has('Fecha')"
                                    :error-messages="form.errors.get('Fecha')"
                                ></v-text-field>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-alert dense outlined type="error" v-if="_faltaPagarConsulta" icon="mdi-cash-clock">
                    El paciente es particular, no pagó consulta médica
                </v-alert>
                <v-alert dense outlined type="error" v-if="this.form.errors.has('message')" icon="mdi-alert">
                    {{ this.form.errors.get('message') }}
                </v-alert>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                    :disabled="loadingForm && loadingFiliacion"
                >Crear</v-btn>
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
        </v-card>
    </v-dialog>
</template>

<script>
import BuscarCuenta from './BuscarCuenta.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoAtencion from './InfoAtencion.vue'
import PacienteCondicionMaterna from '@moduleArchivo/components/Paciente/PacienteCondicionMaterna.vue'



import { mapState } from 'vuex'

export default {
    components: {
        InfoPaciente,
        BuscarCuenta,
        InfoAtencion,
        PacienteCondicionMaterna
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'TRIAJE - CE',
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
                CondicionMaterna:  null,
                IdCondicionMaterna: null,
                EsGestante: null,
                Pab: null,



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
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    // esmasculino() {
    //   return this.paciente.Sexo === 'Masculino';
    // },
    condicionMaternaModel() {
        if (this.action === 'create') {
            return this.paciente.IdCondicionMaterna;
        } else {
            return this.form.CondicionMaterna;
        }
    },
    setCondicionMaterna(value) {
        if (this.action === 'create') {
            this.paciente.IdCondicionMaterna = value;
        } else {
            this.form.CondicionMaterna = value;
        }
    },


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
        }
    },
    mounted() {
    if (this.registro) {
      this.cargarRegistro();
    }
    // this.checkGender();
  },

    methods: {
        onlyNumber(event) {
            const charCode = event.which || event.keyCode;
            
            // Teclas permitidas para todos los campos
            const commonAllowedKeys = [
                46,47, // . y /
                48,49,50,51,52,53,54,55,56,57  // números 0-9
            ];
            
            // Bloquear cualquier otra tecla no permitida
            if (!commonAllowedKeys.includes(charCode)) {
                event.preventDefault();
            }
        },
        clearForm() {
            this.form.clear()
            this.form.reset()
            this.paciente = {}
            this.atencion = {}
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

        handleBuscarCuenta({atencion, paciente, triaje})
        {
            this.atencion = atencion
            this.paciente = paciente
            this.form.IdAtencion = atencion.IdAtencion
            this.form.NroHistoria = paciente.NroHistoria
            this.form.Fecha = this.$moment(atencion.FechaIngreso).format('YYYY-MM-DD')

            console.log('busco paciente--->',paciente)

            let esmasculino = paciente.Sexo === 'Masculino';
            this.filtrar_elementos_sexo(esmasculino)

            if(this.esAtencionSis){
                this.buscarFiliacion(paciente.NroDocumento, paciente.CodigoSIS)
            }
        },

        handleClearBuscarCuenta(){
            this.atencion = {}
            this.paciente = {}
        },
        handleCondicionMaternaUpdated(data) {
            // Actualizar el formulario padre
            // this.cargarRegistro();
            
            // Si necesitas resetear algo específico en el hijo:
            if (this.$refs.PacienteCondicionMaterna) {
                this.$refs.PacienteCondicionMaterna.form.reset();
            }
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
                    this.form.CondicionMaterna = item.CondicionMaterna
                    this.form.Pab = item.TriajePab

                    //console.log('obtengodatosform------>',this.form);
                    //console.log('obtengodatosCondicionMaterna------>',item.CondicionMaterna);


                    this.form.Fecha = item.TriajeFecha? this.$moment(item.TriajeFecha).format('YYYY-MM-DD'): null
                    this.atencion = item.Atencion
                    this.paciente = item.Paciente

                    let esmasculino = this.paciente.Sexo === 'Masculino';


                    this.filtrar_elementos_sexo(esmasculino)

                    if(this.esAtencionSis){
                        this.$nextTick(() => {
                            this.$refs.InfoFiliacion.fillData(this.atencion.Filiacion)
                        })
                    }
                    //console.log('this.form--->',this.form)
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

    filtrar_elementos_sexo(esmasculino) {

        if (esmasculino) {
                        this.isdisabled = true; // deshabilita
                        this.form.CondicionMaterna = null; // No es gestante por defecto para masculinos
                    } else {
                        let IdCondicionMaterna = this.paciente.IdCondicionMaterna;

                        if (IdCondicionMaterna === 1) {
                            this.isdisabled = true; // deshabilita
                            this.form.CondicionMaterna  = 1; // Es gestante
                        } else if (IdCondicionMaterna === 0) {
                            this.isdisabled = false; // habilita
                            this.form.CondicionMaterna = 0; // No es gestante
                        } else if (IdCondicionMaterna === 2) {
                            this.isdisabled = true; // deshabilita
                            this.form.CondicionMaterna  = 0; // Condición "Puérpera", no es gestante
                        } else {
                            this.isdisabled = false; // habilita6
                            this.form.CondicionMaterna  = null; // Condición materna no definida
                        }

                    }
    },

        closeForm(){
            if(this.esAtencionSis){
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
        },

        async onSubmit() {
            this.form.Filiacion = this.esAtencionSis? this.atencion.Filiacion: null
            // this.form.Filiacion.FechaCaducidad = '2024-01-14'
            try {

                // this.form.IdCondicionMaterna = this.paciente.IdCondicionMaterna;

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
                    this.$toast('warning', data.error)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener datos de filiacion')
            } finally {
                this.loadingFiliacion = false
            }
        }
    }
}
</script>

<style>

</style>
