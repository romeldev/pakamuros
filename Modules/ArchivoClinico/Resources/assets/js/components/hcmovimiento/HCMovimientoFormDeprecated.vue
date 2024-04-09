<template>
    <v-dialog
      v-model="dialog"
      width="1000"
      scrollable
      persistent    
      :fullscreen="$vuetify.breakpoint.smAndDown"
    >
      <v-card :loading="loading">
        <v-card-title>
          <v-icon left v-if="icon">{{ icon }}</v-icon>
          {{ title }}
  
          <v-spacer></v-spacer>
          <v-btn icon @click="close()">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text class="pt-3" ref="form">        
          <v-row class="py-1">
            <v-col cols="4" class=" mt-1 pl-2">
              <div class="d-block">
                  <v-autocomplete dense outlined
                  clearable
                  :loading="loadingMeta"
                  :items="meta.motivoMovimiento"
                  type="search"
                  label="Motivo"
                  placeholder="Motivo"
                  v-model="form.IdMotivo"
                  hide-details
                  :error="form.errors.has('IdMotivo')"
                  :error-messages="form.errors.get('IdMotivo')"
                  :disabled="action !='create'"
                  @change="selectMotivo()"
                  ></v-autocomplete> 
              </div>
              <div>
                <v-alert class="px-2 py-2 body-2">
                    <strong>Archivador :</strong> {{ (meta.empleado.Nombres +' '+ meta.empleado.ApellidoPaterno +' '+ meta.empleado.ApellidoMaterno) | capitalize }}
                </v-alert>
              </div>
            </v-col>
            <v-col cols="8 pt-0 pl-1" v-if="action == 'create'">
                <fieldset class="border">
                    <legend class="w-auto">
                        <label class="text-subtitle-2">Filtros</label>
                    </legend>
                    <v-row class="row-2">
                        <v-col class="d-flex pt-1 pb-0" cols="12" md="4"> 
                            <v-text-field
                              @keyup.enter="getDataCitasAsignadas()"
                              @input = "handleInputHc()"
                              v-model="form.hc"
                              type="number"
                              label="N° Archivo"
                              hide-details="auto"
                              :error=" hcmsg ? hcmsg: form.errors.has('hc')"
                              dense
                              :readonly="action !='create'"
                              outlined 
                            >
                            </v-text-field>            
                        </v-col>
                        <v-col class="d-flex pb-0 pt-1" cols="12" md="6">
                          <v-text-field
                              v-if="form.IdMotivo == '7'"
                              v-model="origen"
                              label="Servicio Origen"
                              placeholder="Servicio Origen"
                              dense
                              readonly
                              outlined 
                            >
                            </v-text-field>
                            
                        </v-col>
                        <v-col class="d-flex pt-1 pb-0 ml-auto" cols="12" md="2"> 
                          <v-btn class="mx-2" fab dark x-small color="primary" @click=" form.IdMotivo =='7' ?  addTransferenciaServicios()  :  getDataCitasAsignadas()" >
                              <v-icon dark >
                                  mdi-magnify
                              </v-icon>
                          </v-btn>      
                        </v-col>
                    </v-row>
                    <!-- Segunda Fila -->
                    <v-row class="row-2 mb-1" v-if="filtroDestino">
                        <v-col class="d-flex pt-1 pr-0" cols="12" md="8"> 
                            <v-autocomplete dense outlined
                                clearable
                                :loading="loadingMeta"
                                :items="meta.servicio"
                                type="search"
                                label="Servicio Destino"
                                placeholder="Servicio Destino"
                                v-model="form.servicio_destino"
                                hide-details
                                :disabled="readonly"
                                :error=" servicioDestinomsg ? servicioDestinomsg : form.errors.has('servicio_destino')"
                                :error-messages="form.errors.get('servicio_destino')"
                                @change="selectServicioDestino()"
                            ></v-autocomplete>           
                        </v-col>
                        <v-col class="d-flex pb-0 pt-1 pr-4" cols="12" md="4">
                            <v-select dense outlined
                                clearable
                                :items="turnos"
                                type="search"
                                label="Turno"
                                placeholder="Turno"
                                v-model="form.turno"
                                hide-details
                                :disabled="readonly"
                                :error="form.errors.has('turno')"
                                :error-messages="form.errors.get('turno')"
                            ></v-select> 
                        </v-col>
                    </v-row>
                    <!-- tercera fila-->
                    <v-row v-if="filtroFecha">
                      <v-col class="d-flex pt-1 pr-0" cols="12" md="3"> 
                          <v-select dense outlined
                              clearable
                              :items="operadorFiltro"
                              type="search"
                              label="Operador"
                              placeholder="Operador"
                              v-model="form.operadorFiltro"
                              hide-details
                              :disabled="readonly"
                              :error="form.errors.has('operadorFiltro')"
                              :error-messages="form.errors.get('operadorFiltro')"
                          ></v-select>             
                      </v-col>
                      <v-col class="d-flex pb-0 pt-1 pr-4" cols="12" md="4">
                        <v-text-field dense outlined clearable 
                          v-model="form.fecha" 
                          label="Fecha"
                          :error="form.errors.has('fecha')"
                          type="date">
                        </v-text-field>
                      </v-col>
                      <v-col class="d-flex pb-0 pt-1 pr-0" cols="12" md="4" v-if="form.operadorFiltro == 'entre'">
                        <v-text-field dense outlined clearable 
                          v-model="form.fecha_hasta" 
                          label="Hasta" 
                          type="date">
                        </v-text-field>
                      </v-col>
                      <!--v-col class="d-flex pb-0 pt-1" cols="12" md="5" v-if="form.operadorFiltro != 'entre'">
                          <v-checkbox 
                              :disabled="readonly"
                              v-model="form.EsUsadoEnCaja"
                              label="Solo Servicios con Solicitud"
                              class="small-label"
                              ></v-checkbox>
                      </v-col-->
                    </v-row>
                </fieldset>
            </v-col>
          </v-row>
          <v-row>
            <v-col cols="12" md="12">
                <v-tabs
                    v-model="tab"
                    background-color="blue-grey darken-3"
                    dark
                    align-tabs="center"
                    >
                    <v-tab>Historias</v-tab>
                    <v-tab>Datos Complementarios</v-tab>
                </v-tabs>
                <v-tabs-items v-model="tab">
                    <v-tab-item>
                        <v-data-table dense :headers="headers" :items="items"  density="compact"
                            v-if="items.length>0 && action=='create'"
                        >
                          <template v-slot:item="{ item }">
                            <tr :class="validarData(item) ? ''  : 'fila-invalida'">
                              <td>
                                <input type="checkbox" v-if="validarData(item) ??  'disabled' " v-model="item.isSelected">
                                <v-tooltip v-if="!validarData(item) " top >
                                  <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon v-bind="attrs" v-on="on" style="margin-left:-10px">
                                      <v-icon>mdi-alert </v-icon>
                                    </v-btn>
                                  </template>
                                  <span>{{mostrarMensaje(item)}}</span>
                                </v-tooltip>
                              </td>
                              <td>{{ item.hc }}</td>
                              <td class="text-truncate">
                                {{ item.pacienteNombre }}
                              </td>
                              <td>{{ item.forma_pago ? item.forma_pago.Descripcion : ''}}</td>
                              <td class="text-truncate"> {{ item.fecha_solicitud }}</td>
                              <td class="text-truncate">{{ item.fecha_cita }}</td>
                              <td :class="item.ultimoMovimiento ? 'text-truncate': 'text-truncate text-info'" class="text-truncate">{{ item.ultimoMovimiento ? item.ultimoMovimiento.destino.Nombre : 'ARCHIVO CLINICO' }}</td>
                              <td class="text-truncate">{{ item.servicio.Nombre }}</td>
                              <td>
                                <v-text-field clearable hide-details="auto" dense
                                  v-model="item.observacionItem"
                                ></v-text-field>
                              </td>
                            </tr>
                          </template>
                        </v-data-table>
                        <!-- tabla para editar y eliminar-->
                        <v-data-table dense class="mt-4" :headers="headers" :items="items"
                            no-data-text="No hay resultados disponibles"
                            v-if="action != 'create' "
                        >
                          <template v-slot:item="{ item }">
                            <tr>
                                <td></td>
                                <td>{{ item.paciente.NroHistoriaClinica }}</td>
                                <td class="text-truncate">
                                  {{ item.paciente.ApellidoPaterno + ' ' + item.paciente.ApellidoMaterno + ' ' + item.paciente.PrimerNombre }}
                                </td>
                                <td>{{ item.atencion ? item.atencion.forma_pago.Descripcion : '' }}</td>
                                <td class="text-truncate">{{item.fecha_cita}}</td>
                                <td class="text-truncate"> {{ item.fecha_solicitud }}</td>
                                <td class="text-truncate">{{ item.origen.Nombre}}</td>
                                <td class="text-truncate">{{ item.destino.Nombre }}</td>
                                <td >{{ item.Observacion  }}</td>
                            </tr>
                          </template>
                        </v-data-table>
                    </v-tab-item>
                    <v-tab-item>
                      <v-container class="mt-3">
                        <v-row justify="space-between" >
                          <v-col  cols="12" md="4" >
                              <v-text-field dense placeholder="Responsable de Salida"
                                v-model="empleadoArchivo"
                                readonly
                                label="Responsable de Salida"
                              ></v-text-field>
                          </v-col>
                          <v-col  cols="12" md="4" >
                              <v-autocomplete dense clearable type="search"
                                placeholder="Responsable de Transporte"
                                :items = "empleadosTransporte"
                                v-model="form.IdEmpleadoTransporte"
                                label="Responsable de Transporte"
                                @keyup.enter="handleInput($event,'T')"
                                :error="empleadoTransportemsg ? empleadoTransportemsg :  form.errors.has('empleadoTransporte')"
                                :error-messages="empleadoTransportemsg ? empleadoTransportemsg : form.errors.get('empleadoTransporte')"
                              ></v-autocomplete>
                          </v-col>
                          <v-col  cols="12" md="4" >
                              <v-autocomplete dense clearable type="search"
                                placeholder="Responsable de Recepción"
                                :items = "empleadosRecepcion"
                                v-model="form.IdEmpleadoRecepcion"
                                label="Responsable de Recepción"
                                @keyup.enter="handleInput($event, 'R')"
                                :error="empleadoRecepcionmsg ? empleadoRecepcionmsg :  form.errors.has('empleadoRecepcion')"
                                :error-messages="empleadoRecepcionmsg ? empleadoRecepcionmsg : form.errors.get('empleadoRecepcion')"
                              ></v-autocomplete>
                          </v-col>
                          <v-col  cols="12" md="6" >
                              <v-text-field
                                v-model="form.Observacion"
                                label="Oservación"
                              ></v-text-field>
                          </v-col>
                        </v-row>
                      </v-container>
                    </v-tab-item>
                </v-tabs-items>
               
            </v-col>
          </v-row>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn
            color="primary"
            @click="onSubmit()"
            v-if="action == 'create' && items.length  >0"
            :loading="saving"
            :disabled="loadingForm"
            >Guardar</v-btn
          >
          <v-btn
            color="success"
            @click="onSubmit()"
            v-if="action == 'edit'"
            :loading="saving"
            :disabled="loadingForm"
            >Actualizar</v-btn
          >
          <v-btn
            color="error"
            @click="onSubmit()"
            v-if="action == 'delete'"
            :loading="saving"
            :disabled="loadingForm"
            >Eliminar</v-btn
          >
        </v-card-actions>
      </v-card>
    </v-dialog>
  </template>
  
  <script>
  import { mapActions } from "vuex";
  export default {
    data() {
      return {
        ApiFilter : { // url de acuerdo al tipo de movimineto
          1 : '/archivoclinico/cita-asignada-list',
          2 : '/archivoclinico/hospitalizacion-list',
          3 : '/archivoclinico/hospitalizacion-list',
          9 : '/archivoclinico/devolucion-hc',
        },
        noGenerico : { // tipos de motivo , para ocultar ciertos formularios
          1 : true,
          2 : true,
          3 : true,
          7 : true,
          9 : true
        },
        apiResource: '/archivoclinico/movimiento-hc',
        icon: "mdi-clipboard-check",
        title: "Registro - Movimiento Historia Clínica",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,   
        tab: 0,
        items: [],
        IdServicioArchivo: 48, // ID FIJO DEL SERVICIO ARCHIVO
        empleadosTransporte: [],
        empleadosRecepcion: [],
        message: null,
        transferencia: null,
        operadorFiltro: [
            { value : 'ninguno',    text : 'Ninguno'},
            { value : '=',          text : '='},
            { value : '>=',         text : '>='},
            { value : '<=',         text : '<='},
            {value  : 'entre',      text : 'Entre'},

        ],
        turnos: [
          {value : 'M', text :  'Mañana 7:00-12:59'},
          {value : 'T', text :  'Tarde 13:00-23.59'}
        ],
        
        empleadoArchivo : null,
        empleadoTransportemsg: null,
        empleadoRecepcionmsg: null,
        hcmsg: null,
        servicioDestinomsg: null,
        origen : null,

        filtroDestino: true,
        filtroFecha: true,
        form: new Form({
          IdMovimiento: null,
          IdEmpleadoArchivo: null,
          IdEmpleadoTransporte: null,
          IdEmpleadoRecepcion: null,

          IdMotivo: 1,
          hc: null,
          operadorFiltro: '=',
          servicio_origen: null,
          servicio_destino: null,
          fecha:  Moment().format("YYYY-MM-DD"),
          fecha_hasta:  Moment().format("YYYY-MM-DD"),
          turno: 'X',
          Observacion: null,
          empleadoTransporte: null,
          empleadoRecepcion: null,
          //IdGrupoMovimiento: ,
        }),
        meta: {
            motivoMovimiento: [],
            servicios: [],
            empleado: {
              EmpleadoId : null,
              ApellidoPaterno: null,
              ApellidoMaterno: null,
              Nombres: null,
              EmpleadoNombres: null,
              Usuario: null
            },
        },
        loadingMeta: false,
        loadedMeta: false,
        action: null,

        headers: [
            { text: '', value: '', align: 'center' },
            { text: 'Nro Archivo'},
            { text: 'Apellidos y Nombre'},
            { text: 'Forma Pago'},
            { text: 'Fecha. Solicitud'},
            { text: 'Fecha Requerida' },
            { text: 'Servicio Origen'},
            { text: 'Servicio Destino'},
            { text: 'Observaciones'},
        ],
        selectedItems: [],
      };
    },
    computed: {
      readonly(){
        if (this.action == "create") {
          return false;
        }else {
          return this.action == "edit" ? false : true;
        }
      },
    },
    methods: {
      ...mapActions({
            fetchCommon: "archivo/config/FETCH_TO_COMMON",
        }),
      async open({ action = "create", item = null}) {
        this.filtroFecha = this.noGenerico[this.form.IdMotivo] ? true : false // para ocultar ciertos formularios
        this.items = [];
        this.form.clear();
        this.form.reset();
        this.dialog = true;
        this.action = action;
        this.tab = 0;
        this.origen = null;
        if(!this.loadedMeta) await this.getMeta()
        this.empleadosRecepcion         = [{value: this.meta.empleado.EmpleadoId , text: this.meta.empleado.EmpleadoNombres}];
        this.empleadosTransporte        = [{value: this.meta.empleado.EmpleadoId , text: this.meta.empleado.EmpleadoNombres}];
        this.empleadoArchivo            = this.meta.empleado.EmpleadoNombres;
        this.form.IdEmpleadoTransporte  = this.meta.empleado.EmpleadoId;
        this.form.IdEmpleadoRecepcion   = this.meta.empleado.EmpleadoId;

        if(action!='create'){
          
          this.items = [item];
          this.empleadosRecepcion       = item.empleadoRecepcion ? [{
                                            value: item.empleadoRecepcion.IdEmpleado , 
                                            text: item.empleadoRecepcion.ApellidoPaterno+' '+item.empleadoRecepcion.ApellidoMaterno+' '+item.empleadoRecepcion.Nombres,
                                            ApellidoPaterno: item.empleadoRecepcion.ApellidoPaterno,
                                            ApellidoMaterno : item.empleadoRecepcion.ApellidoMaterno,
                                            Nombres         : item.empleadoRecepcion.Nombres,
                                          }] : [];
          this.empleadosTransporte      = item.empleadoTransporte ? [{
                                            value: item.empleadoTransporte.IdEmpleado , 
                                            text: item.empleadoTransporte.ApellidoPaterno+' '+item.empleadoTransporte.ApellidoMaterno+' '+item.empleadoTransporte.Nombres,
                                            ApellidoPaterno : item.empleadoTransporte.ApellidoPaterno,
                                            ApellidoMaterno : item.empleadoTransporte.ApellidoMaterno,
                                            Nombres         : item.empleadoTransporte.Nombres,
                                            }] : [];
          this.form.IdEmpleadoRecepcion   = item.empleadoRecepcion ? item.empleadoRecepcion.IdEmpleado : null;
          this.form.IdEmpleadoTransporte  = item.empleadoTransporte ? item.empleadoTransporte.IdEmpleado: null;
          this.form.Observacion         = item.Observacion;
          this.form.IdMovimiento        = item.IdMovimiento;
          this.empleadoArchivo          = item.empleadoArchivoNombres;

          try{                    
              this.loading=true;
              const itemTemp=  JSON.parse(JSON.stringify(item));
              this.form.fill(itemTemp);
          }catch(error){
              this.toast('error', 'No se pudo recuperar la informacion!!.')
          }finally{
              this.loading=false
          }
        }
      },

      close() {
        this.form.clear();
        this.form.reset();
        this.action = null;
        this.item = null;
        this.items = [];
        this.dialog = false;
        
      }, 
      mounted() {
        this.getMeta();
      }, 

      cargarEmpleado(){
        const empleadoTransporte  = this.empleadosTransporte.find(x => x.value==this.form.IdEmpleadoTransporte);
        const empleadoRecepcion   = this.empleadosRecepcion.find(x => x.value==this.form.IdEmpleadoRecepcion);
        this.form.empleadoTransporte.IdEmpleado       = empleadoTransporte.value;
        this.form.empleadoTransporte.ApellidoPaterno  = empleadoTransporte.ApellidoPaterno;
        this.form.empleadoTransporte.ApellidoMaterno  = empleadoTransporte.ApellidoMaterno;
        this.form.empleadoTransporte.Nombres          = empleadoTransporte.Nombres;

        this.form.empleadoRecepcion.IdEmpleado       = empleadoRecepcion.value;
        this.form.empleadoRecepcion.ApellidoPaterno  = empleadoRecepcion.ApellidoPaterno;
        this.form.empleadoRecepcion.ApellidoMaterno  = empleadoRecepcion.ApellidoMaterno;
        this.form.empleadoRecepcion.Nombres          = empleadoRecepcion.Nombres;
          
      },
  
      async onSubmit() {
        if (this.action != "delete") {
          if (!this.form.IdEmpleadoTransporte || !this.form.IdEmpleadoRecepcion){
            this.$toast("info", 'Seleccionar Responsables');
            !this.form.IdEmpleadoTransporte ? (this.empleadoTransportemsg = 'Seleccionar responsable') : (this.empleadoTransportemsg = null);
            !this.form.IdEmpleadoRecepcion ? (this.empleadoRecepcionmsg = 'Seleccionar responsable') : (this.empleadoRecepcionmsg = null);
            this.tab = 1;
            return;
          }else{
            this.empleadoTransportemsg = null;
            this.empleadoRecepcionmsg = null
          }
        }
        
        try {
          this.saving = true;
          this.form.clear(); 
          if (this.action == "create") {
            // validamos si existe item seleccionados
            const elementosSeleccionados = this.items.filter(item => item.isSelected);
            if(elementosSeleccionados.length == 0) {
              this.$toast("info", 'Sin registros seleccionados');
              this.tab = 0;
              return;
            }
            const res = await axios.post(this.apiResource, {
              elementos: { ...elementosSeleccionados },
              formData: { ...this.form }
            });
            if (res.data.message) {
              this.$toast("success", `Se registraron ${res.data.cant} historias!!`);
              this.form.hc = null;
              this.items = []
              this.tab = 0;
              this.$emit("submited", {
                action: this.action,
                item: this.form.data(),
                index: this.index,
              });
            }
          } else if (this.action == "edit") {
            // cargarmos los resp de transporte y recepcion
            this.cargarEmpleado();
            const {data} = await this.form.submit('PUT', `${this.apiResource}/${this.form.IdMovimiento}`)
            if (data.message) {
              this.$toast("success", "Movimiento actualizado!");
              this.$emit("submited", {
                action: this.action,
                item: this.form.data(),
                index: this.index,
              });
            }
          } else if (this.action == "delete") {
            const {data} = await this.form.submit('DELETE', `${this.apiResource}/${this.form.IdMovimiento}`)
            this.$toast("success", "Movimiento eliminado!");
            this.$emit("submited", {
              action: this.action,
              item: this.form.data(),
              index: this.index,
            });
          }
          this.closeForm();
        } catch (error) {
          console.log(error);
          if (error.response && error.response.status != 422) {
            this.$toast("error", error.message);
          }
        } finally {
          this.saving = false;
        }
      },

      selectMotivo(){
        this.filtroFecha = this.noGenerico[this.form.IdMotivo] ? true : false
        this.items = []
        this.clearTransferencia()
      },
      selectServicioDestino(){
        this.form.IdMotivo == '7' ? '' : ( this.filtroFecha ? (this.form.hc = null) : '')
      },
      handleInputHc(){
        this.form.servicio_destino  = null
        this.form.servicio_origen   = null
        this.origen                 = null
      },
      addTransferenciaServicios(){
        let aux = { // creamos el objeto item
          hc : null,
          paciente_id: null,
          servicio_id: null,
          atencion_id: null,
          pacienteNombre: null,
          forma_pago: {},
          fecha_cita: Moment().format("YYYY-MM-DD"),
          ultimoMovimiento: {},
          servicio: {}
        };
        // validamos el ingreso de datos
        if (!this.form.hc || !this.origen) {
          this.hcmsg = true//'Seleccione Historia Clínica'
          this.$toast("info", 'Seleccione Historia Clínica')
          return false
        }
        if (!this.form.servicio_destino) {
          this.servicioDestinomsg = true //'Seleccione Servicio de Destino'
          this.$toast("info", 'Seleccione Servicio de Destino')
          return false
        }
        // verificamos si ya existe el registro 
        const existe = this.items.findIndex(item => item.paciente_id === this.transferencia.IdPaciente)
        if(existe >= 0) {
          this.$toast("info", 'Historia ya registrada')
          this.clearTransferencia()
          return false
        }
        aux.hc                = this.transferencia.hc
        aux.paciente_id       = this.transferencia.IdPaciente
        aux.pacienteNombre    = this.transferencia.pacienteNombre
        aux.forma_pago        = null
        aux.ultimoMovimiento  = this.transferencia.ultimo_movimiento
        const elementoEncontrado  = this.meta.servicio.find(item => item.value === this.form.servicio_destino)
        aux.servicio_id           = this.form.servicio_destino
        aux.servicio.Nombre       = elementoEncontrado.text
        aux.isSelected            = true
        this.items.push(aux);
        this.clearTransferencia()
        
      },
      clearTransferencia(){
        // limpiamos formularios
        this.form.servicio_destino  = null
        this.origen                 = null
        this.form.servicio_origen   = null
        this.form.hc                = null
        this.hcmsg                  = null
        this.servicioDestinomsg     = null
      },
  
      closeForm(){
        this.form.clear()
        this.form.reset()
        this.action = null
        this.item = null
        this.index = null
        this.dialog = false
      },   
      async getMeta() {
        try {
          this.loadingMeta = true;
          const { data } = await this.fetchCommon('getMetaMovimientoHCForm');
          this.meta = data;
          this.loadedMeta = true;
          
        } catch (error) {
          this.$toast("error", error.message);
        } finally {
          this.loadingMeta = false;
        }
      },

      async getDataCitasAsignadas() {
        try {
          const params = {
            ...this.form.data(),
          };
          const esgenerico = this.noGenerico[this.form.IdMotivo] ? false : true
          if (esgenerico) { // si es generico 
            const { data } = await this.form.get(`/archivoclinico/movimiento-generico`,{ params,})
            this.items = data.data;
            return false
          }
          if (this.form.IdMotivo == '7') { // si es transferencia de servicios
            this.form.servicio_origen = null
            this.origen = null
            const { data } = await this.form.get("/archivoclinico/hc-last?hc="+this.form.hc);
            if(data[0]){
              this.form.servicio_origen = data[0].ultimo_movimiento ? data[0].ultimo_movimiento.destino.IdServicio : this.IdServicioArchivo // si no hay ultimo movimineto se le asigna archivo
              this.origen = data[0].ultimo_movimiento ? data[0].ultimo_movimiento.destino.Nombre : 'ARCHIVO CLÍNICO'
              this.transferencia = data[0];
            }else this.$toast("info", 'Historia clínica no existe!!');
            return false
          }
        
          this.items = [];
          this.loading = true;
          const { data } = await this.form.get(this.ApiFilter[this.form.IdMotivo], {
            params,
          });
          this.items = data.data;
          //console.log('items::'+JSON.stringify(this.items));
          if (this.items.length == 0)this.$toast("info", 'Sin resultados');
          this.tab = 0;
        } catch (error) {
          if (error.response && error.response.status != 422) {
            this.$toast("error", error.message);
          }
        } finally {
          this.loading = false;
        }
      },

      async handleInput(event, tipo){ // busqueda de empleados T: transporte R: recepción
        const { data } = await axios.post("/archivoclinico/empleado-busq", {
              data : event.target.value
        });
        tipo == 'T' ? this.empleadosTransporte = data : this.empleadosRecepcion = data;
      },

      validarData(item){
        const key = this.form.IdMotivo;
        switch (key) {
          case 1:
            if (item.facturacionCuentaAtencion && item.forma_pago.GeneraPago==1 ) { // SOLO SE FILTRA PAGO SI ES POR CE
              if (item.ordenServicio[0].IdEstadoFacturacion == 4)return true;
              else return false;
            }else if(item.ultimoMovimiento == null || (item.ultimoMovimiento != null && item.ultimoMovimiento.IdServicioDestino == this.IdServicioArchivo)) {
              return true;
            }else{
              return true;
            }
            break;
          case 7:
            return true
            break;
          case 9:
              if(item.ultimoMovimiento.IdServicioDestino == this.IdServicioArchivo)   return false;
              else  return true;
            break;
        
          default: // 4,5,6,8,10
            if(item.ultimoMovimiento !=null && item.ultimoMovimiento.IdServicioDestino != this.IdServicioArchivo)   return false;
            else  return true;
            break;
        }
      },
      mostrarMensaje(item){
        let message = '';
        if(this.form.IdMotivo == '9'){
          item.ultimoMovimiento.IdServicioDestino == this.IdServicioArchivo  ? message = 'La Hc ya está en el Archivo' : ''
          return message;
        } 
        if(this.form.IdMotivo == '7') return message;
        if (item.ultimoMovimiento != null && item.ultimoMovimiento.IdServicioDestino != this.IdServicioArchivo ) {
          message = `La HC salió el día ${ Moment(item.ultimoMovimiento.FechaMovimiento).format("DD-MM-YYYY")} al  servicio ${item.ultimoMovimiento.destino.Nombre} `;
        }
        if (item.forma_pago) {
          if (item.forma_pago.GeneraPago == 1 && this.form.IdMotivo == '1') { // SOLO SE FILTRA PAGO SI ES POR CE
            if(!item.facturacionCuentaAtencion) message += ' Falta Generar Cuenta Facturacion';
            else if (item.ordenServicio[0].IdEstadoFacturacion != 4) message += ' Falta realizar pago';
          }
        }
        
        return message;
      }
    },
  
  };
  </script>
  
  <style scoped>
    .row-2 {
      height: 48px;
    }
    .fila-invalida {
      background-color: #fff5f0 !important; /* Puedes ajustar el color según tus preferencias */
    }
    .text-info {
      color: blue;
    }
    ::v-deep .small-label .v-label{
      font-size: 15px;
    }
  </style>
  