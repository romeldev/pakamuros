<template>
    <v-dialog v-model="dialog" width="600" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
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
                        <v-col cols="12" sm="5">
                            <InfoPaciente :paciente="paciente" :atencion="atencion" />
                            <v-divider></v-divider>
                            <!-- <v-card>
                                <v-card-title class="py-2">
                                    <span class="title">¿Desea agregar huellas?</span>
                                </v-card-title>
                                <v-card-actions>
                                    <v-btn color="primary" @click="mostrarHuellas(true)">Sí</v-btn>
                                    <v-btn color="error" @click="mostrarHuellas(false)">No</v-btn>
                                </v-card-actions>
                            </v-card>
                            <v-divider></v-divider>  -->
                            <!-- <v-card v-if="mostrarHuellasCard" class="p-3">
                                <div style="display: flex; flex-direction: column; align-items: flex-start;">
                                    <div class="d-flex align-items-center  mb-3" style="width: 100%;">
                                        <label class="mr-2">Huella Paciente</label>
                                        <v-btn color="green" dark class="ml-auto">Subir</v-btn>
                                    </div>
                                    <div class="d-flex align-items-center mb-3" style="width: 100%;">
                                        <label class="mr-2">Huella Testigo</label>
                                        <v-btn color="green" dark class="ml-auto">Subir</v-btn>
                                    </div>
                                    <div class="d-flex align-items-center " style="width: 100%;">
                                        <label class="mr-2">Huella Empleado</label>
                                        <v-btn color="green" dark class="ml-auto">Subir</v-btn>
                                    </div>
                                </div>
                            </v-card> -->
<<<<<<< HEAD
                            <!-- <v-col cols="16" sm="12">
                                <v-text-field dense outlined
                                type="tel"
                                :label="`¿El paciente es menor de edad?`"
                                v-model="form.observaciones"
                                hide-details="auto"
                            ></v-text-field>
                        </v-col> -->
                        <div>
                            <v-icon left>mdi-account</v-icon>
                            ¿El Paciente es menor de edad?
                        </div>
                           <br>
                           <v-row class="d-flex align-center">
                            <v-col cols="auto">
                              <v-checkbox
                                v-model="form.esMenorDeEdad"
                                label="Sí"
                                value="sí"
                                hide-details
                              ></v-checkbox>
                            </v-col>
                            <v-col cols="auto">
                              <v-checkbox
                                v-model="form.esMenorDeEdad"
                                label="No"
                                value="no"
                                hide-details
                              ></v-checkbox>
                            </v-col>
                          </v-row>
                            <br>
                            <v-text-field
                            v-if="form.esMenorDeEdad === 'sí'"
                            dense
                            outlined
                            type="text"
                            label="Nombres Completos Acompañante"
                            v-model="form.NombresAcompanante"
                            hide-details="auto"
                            :error="form.errors.has('NombresAcompanante')"
                            :error-messages="form.errors.get('NombresAcompanante')"
                          ></v-text-field>
                          <v-col cols="12" sm="6">
                           <v-select 
                                v-if="form.esMenorDeEdad === 'sí'"
                                dense
                                :items="meta.acompañantes"
                                label="Tipo Acompañante"
                                v-model="form.IdTipoAcompanante"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoAcompanante')"
                                :error-messages="form.errors.get('IdTipoAcompanante')"
                           ></v-select>
                        </v-col>
                          <v-divider></v-divider>
=======
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
                            <v-text-field dense outlined
                                type="tel"
                                :label="`observaciones`"
                                v-model="form.observaciones"
                                hide-details="auto"
                                :error="form.errors.has('observaciones')"
                                :error-messages="form.errors.get('observaciones')"
                            ></v-text-field>
                            <br>
<<<<<<< HEAD
                      
=======
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
                            <v-text-field label="Fecha Registro" hide-details="auto" dense outlined :readonly="readonly"
                             type="date" v-model="form.fecha_registro" :loading="form.busy"
                            :error-messages="form.errors.get('fecha_registro')" :disabled="disabledForm">
                            </v-text-field>
                        </v-col>  

             
                        <v-col cols="12" sm="7">
                            <v-card>
                                <!-- <v-card-title class="py-2"><v-icon left>mdi-account</v-icon>
                                    Datos Testigo</v-card-title> -->
                                    <v-card-title class="py-2" style="display: flex; align-items: center; justify-content: space-between;">
                                        <div>
                                            <v-icon left>mdi-account</v-icon>
                                            Datos Testigo
                                        </div>
                                    </v-card-title>  
                                <v-card-text>
                                    <v-row>
                                        <v-col cols="6" sm="6">
                                            <v-text-field dense outlined
                                                type="text"
                                                :label="`Nombres`"
                                                v-model="form.Nombres"
                                                hide-details="auto"
                                                :error="form.errors.has('Nombres')"
                                                :error-messages="form.errors.get('Nombres')"
                                            ></v-text-field>
                                        </v-col>
                                        <v-col cols="6" sm="6">
                                            <v-text-field dense outlined
                                                type="text"
                                                :label="`Apellido P.`"
                                                v-model="form.ApellidoPaterno"
                                                hide-details="auto"
                                                :error="form.errors.has('ApellidoPaterno')"
                                                :error-messages="form.errors.get('ApellidoPaterno')"
                                            ></v-text-field>
                                        </v-col>
                                        <v-col cols="6" sm="6">
                                            <v-text-field dense outlined
                                                type="text"
                                                :label="`Apellido M.`"
                                                v-model="form.ApellidoMaterno"
                                                hide-details="auto"
                                                :error="form.errors.has('ApellidoMaterno')"
                                                :error-messages="form.errors.get('ApellidoMaterno')"
                                            ></v-text-field>
                                        </v-col>
                                        <v-col cols="6" sm="6">
                                            <v-text-field dense outlined
                                                type="text"
                                                :label="`D.N.I.`"
                                                v-model="form.DNI"
                                                hide-details="auto"
                                                :error="form.errors.has('DNI')"
                                                :error-messages="form.errors.get('DNI')"
                                                @input="validateDNI"
                                                maxlength="8"
                                                required autocomplete="off" 
                                                onkeypress="return (event.charCode >= 48 && event.charCode <= 57)" min="1" 
                                              
                                            ></v-text-field>
                                            
                                        </v-col>
                                    </v-row>
                                    <br>
                                    <div>
                                    <!-- <v-btn text @click="limpiarFormulario">Limpiar</v-btn> 
                                        <v-btn small rounded depressed class="mt-2"
                                        @click="$emit('click:clear')"
                                        v-if="action=='create'"
                                    >
                                         <v-icon left>mdi-delete-empty-outline</v-icon>
                                        Limpiar
                                    </v-btn> -->
                                         <v-btn color="primary" @click="addAll">Agregar</v-btn>
                                    </div>
                                </v-card-text>
                                <v-card-text>
                                    <v-row>
                                        <v-col cols="12">
             
                                            <v-data-table :headers="headers" :items="form.testigos" >
                                             
                                                <template v-slot:[`item.Nombres`]="{ item, index }">
                                                    <input type="text" v-model="item.Nombres"  />
                                                </template>
                                                <template v-slot:[`item.DNI`]="{ item, index }">
                                                    <input type="text" v-model="item.DNI" />
                                                </template>
                                                <template v-slot:[`item.actions`]="{ item }">
                                                    <v-btn @click="removeDetail(item)" icon small>
                                                        <v-icon>mdi-delete-empty-outline</v-icon>
                                                    </v-btn>
                                                </template>
                                                <!-- <template #actions="{ item }">
                                                    <v-btn icon @click="removeDetail(item)">
                                                        <v-icon color="error">mdi-delete</v-icon>
                                                    </v-btn>
                                                </template> -->
                                            </v-data-table>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-col>
                </v-row>
            </v-card-text>
     <v-card-actions>
             

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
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
        </v-card>
    </v-dialog>
</template>

<script>
import BuscarCuenta from './BuscarCuenta.vue'
import InfoPaciente from './InfoPaciente.vue'
import InfoAtencion from './InfoAtencion.vue'

import { mapState } from 'vuex'

export default {
    components: {
        InfoPaciente,
        BuscarCuenta,
        InfoAtencion,
    },
    data() {
        return {
            icon: 'mdi-clipboard-account-outline',
            title: 'CONSENTIMIENTO INFORMADO',
            dialog: false,
            saving: false,
            loading: false,
            mostrarHuellasCard: false,
            readonly: false,
            disabledForm: true,
            form: new Form({
                id: null,
                observaciones: null,
                estado: null,
                img_huellaPaciente: null,
                img_huellaTestigo: null,
                img_huellaEmpleado: null,
<<<<<<< HEAD
                NombresAcompanante: null,
                IdTipoAcompanante: null,
=======
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
             //   fecha_registro: null,
                fecha_registro: Moment().format('YYYY-MM-DD'),
                paciente_id: null,
                empleado_id: null,
                testigo_id: null,
                idCuentaAtencion: null,
                IdAtencion: null,
                NroHistoria: null,
             //   IdAtencion: null,
                IdPaciente: null,
                IdAtencion: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                DNI: null,
              //  fecha_registro: null,
                observaciones: null,
                errors: new Map(),
                testigos: []
             
                
            }),
<<<<<<< HEAD
            meta: {
                valoresNormales: [],
                acompañantes: [],
            },
=======
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
            formCompleted: false,
            headers: [
                { text: "Nombres.", value: "nombre", sortable: false, "width": "5rem" },
                { text: "D.N.I.", value: "dni", sortable: false, "width": "5rem"  },
                { text: "", value: "actions", width: 60, aligh: "right" }
            ],

<<<<<<< HEAD
         
=======
            meta: {
                valoresNormales: [],
            },
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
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

            paciente: {},
            atencion: {},

            loadingAtencion: false,

            loadingFiliacion: false,
        }
<<<<<<< HEAD
    },
    mounted() {
        this.getMeta()

    },

    computed: {  


        ...mapState({
            valoresNormales: state => state.repo.maestras.triajeValoresNormales,

        }),
            

        mostrarHuellas(valor) {
=======

        
    },

    computed: {  
        ...mapState({
            valoresNormales: state => state.repo.maestras.triajeValoresNormales,
        }),
         
            mostrarHuellas(valor) {
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
            this.mostrarHuellasCard = valor;
        },
        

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

    methods: {
        clearForm() {
            this.form.clear()
            this.form.reset()
            this.paciente = {}
            this.atencion = {}
        },
        validateDNI() {
        let dni = this.form.DNI;

        // Eliminar caracteres no numéricos
        dni = dni.replace(/\D/g, '');

        // Limitar a 6 dígitos
        dni = dni.substring(0, 8);

        this.form.DNI = dni;

        // Validar si la entrada es válida
        const regex = /^\d{8}$/;

        if (!regex.test(dni)) {
            this.form.errors.set('DNI', 'El DNI debe tener exactamente 8 dígitos');
        } else {
            this.form.errors.delete('DNI');
        }
    },

                removeDetail(index) {
            let id_testigo = index.id; // Suponiendo que el ID del consentimiento se llama 'consentimiento_id'
            let id_consentimietno = this.form.id;
            console.log('id_testigo---->', id_testigo);
            console.log('id_consentimietno---->', id_consentimietno);
              
            // Verifica si consentimiento_id y testigo_id están definidos
            if (id_consentimietno !== undefined && id_testigo !== undefined) {
                axios.get(`/common/detalle_testigo/${id_consentimietno}/${id_testigo}`)
                    .then(response => {
                        let rpta = response.data;
                        console.log(rpta);
                        return;

                        if (rpta.response === 'success') {
                            console.log('elimino1');
                            this.$toast('success', rpta.message);

                            // Encuentra el índice del objeto en this.form y elimínalo
                            let idx = this.form.findIndex(item => item.id_testigo === id_testigo);
                            if (idx !== -1) {
                                this.form.splice(idx, 1);
                            }
                        } else {
                            console.log('elimino2');
                            this.$toast('error', rpta.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error al eliminar detalle:', error);
                    });
            } else {
                console.error('ID de consentimiento o testigo no definido.');
            }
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
            console.log('this.atencion--->',paciente)
            this.atencion = atencion
            this.paciente = paciente
            this.form.IdAtencion = atencion.IdAtencion
            this.form.NroHistoria = paciente.NroHistoria
            this.form.Fecha = this.$moment(atencion.FechaIngreso).format('YYYY-MM-DD')
            this.form.paciente_id = paciente.IdPaciente

            if(this.esAtencionSis){
                this.buscarFiliacion(paciente.NroDocumento)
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
                    // const {data} = await this.form.get(`/ce/triajes/${item.IdAtencion}`)
                    let {data} = await this.form.get(`/common/consentimientos/${item.id}`)
                    // console.log('param2sedi11111t-->',data.data); //traigo los datos del back;
                    console.log('editar-->',data);

                    let paciente = {
                        "IdPaciente": data.data.paciente_id,
                        "ApellidosNombres": data.data.ApellidosNombres,
                        "NroDocumento":data.data.DniNroDocumento,
                        "NroHistoria": data.data.NroHistoria,
                    };

                    this.paciente = paciente

                    this.form.id = item.id,
                    this.form.observaciones = data.data.observaciones
                    this.form.fecha_registro = data.data.fecha_registro
                    this.form.ApellidoMaterno = data.data.ApellidoMaterno
                    this.form.ApellidoPaterno = data.data.ApellidoPaterno
<<<<<<< HEAD
                    this.form.NombresAcompanante = data.data.NombresAcompanante
                    this.IdTipoAcompanante = data.data.IdTipoAcompanante
=======
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
                    this.form.DNI = data.data.DNI
                    this.form.Nombres = data.data.Nombres


                    let obtengo_testigos = data.data.testigo_id;

  
                    obtengo_testigos.forEach(i => {
                        
                        data = {
                            'nombre': i.nombre,
                            'apellidospaterno': i.apellidospaterno,
                            'apellidosmaterno': i.apellidosmaterno,
                            'dni': i.dni,
                            'id': i.id,
                        }
                        this.form.testigos.push(data)
                    });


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

        closeForm(){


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
           // this.form.Filiacion = this.esAtencionSis? this.atencion.Filiacion: null
            // this.form.Filiacion.FechaCaducidad = '2024-01-14'
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                

                const url = method=='POST'? `/common/consentimientos`: `/common/consentimientos/${this.form.id}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Consentimiento Registrado!')
                    this.$emit('submited', {action: this.action, item: this.paciente, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Consentimiento Actualizado!')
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

<<<<<<< HEAD
        // async getMeta() {
        //     try {
        //         this.loadingMeta = true
        //         const params = {
        //             service: 'getMetaSignosVitalesForm',
        //         }
        //         const {data} = await this.form.get('/emergencia/common', {params})
        //         this.meta = data
        //         this.loadedMeta = true
        //     } catch (error) {
        //         this.$toast('error', error.message)
        //     } finally {
        //         this.loadingMeta = false
        //     }
        // },
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaConsentimientoForm' }
                const {data} = await this.form.get('/common', {params})
                console.log('datos',data)
=======
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaSignosVitalesForm',
                }
                const {data} = await this.form.get('/emergencia/common', {params})
>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

<<<<<<< HEAD
=======

>>>>>>> 16d0d7238982a2e4ce9c68554dda63569b5e8008
        async buscarFiliacion(numero) {
            try {
                this.loadingFiliacion = true
                const params = {
                    TipoBusqueda: 'PorDocumento', // PorFiliacion
                    TipoDocumento: 1, //DNI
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

                    // this.$nextTick(() => {
                    //     this.$refs.InfoFiliacion.fillData(item)
                    // })

                }else{
                    this.$toast('warning', data.error)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener datos de filiacion')                
            } finally {
                this.loadingFiliacion = false
            }
        },
        

        addAll() {

            if (
                this.form.Nombres &&
                this.form.ApellidoPaterno &&
                this.form.ApellidoMaterno &&
                this.form.DNI
            ) {
                // Verificar si el DNI ya existe en el array
                const dniExistente = this.form.testigos.some(testigo => testigo.dni === this.form.DNI);
                
                if (dniExistente) {
                    // Mostrar un mensaje de error o manejar el caso de DNI duplicado
                    this.$toast('warning', 'El DNI ya está ingresado.')
                    return; // Detener la ejecución de la función si el DNI ya existe
                }

                let data = {
                    'nombre': this.form.Nombres,
                    'apellidospaterno': this.form.ApellidoPaterno,
                    'apellidosmaterno': this.form.ApellidoMaterno,
                    'dni': this.form.DNI,
                }
                this.form.testigos.push(data)


                this.form.Nombres = '',
                this.form.ApellidoPaterno = '',
                this.form.ApellidoMaterno = '',
                this.form.DNI = '',

                this.$toast('success', 'Testigo agregado.')

            }else{
                this.$toast('info', 'Todos los campos son obligatorios.')
                
            }

            console.log('funcionok--->',this.form.testigos);
        }
    }
}
</script>

<style>

</style>
