<template>
    <v-dialog
      v-model="dialog"
      width="950"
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
                <!--fieldset class="border pl-2 mt-4">
                    <legend class="w-auto">
                        <label class="text-subtitle-2"></label>
                    </legend-->
              <div class="d-block">
                  <v-autocomplete dense outlined
                  clearable
                  :items="meta.motivoMovimiento"
                  type="search"
                  label="Motivo"
                  placeholder="Motivo"
                  v-model="form.IdMotivo"
                  hide-details
                  :disabled="readonly"
                  :error="form.errors.has('IdMotivo')"
                  :error-messages="form.errors.get('IdMotivo')"
                  ></v-autocomplete> 
              </div>
              <div>
                <v-alert class="px-2 py-2 body-2">
                    <strong>Archivador :</strong> {{ meta.empleado.Nombres +' '+ meta.empleado.ApellidoPaterno +' '+ meta.empleado.ApellidoMaterno}}
                </v-alert>
              </div>
                        
                    
                <!--/fieldset-->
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
                              v-model="form.hc"
                              type="number"
                              label="HC"
                              hide-details="auto"
                              :error="form.errors.has('hc')"
                              dense
                              :readonly="action !='create'"
                              outlined 
                            >
                            </v-text-field>            
                        </v-col>
                        <v-col class="d-flex pb-0 pt-1" cols="12" md="6">
                            <!--v-radio-group  row>
                                <v-radio
                                    label="Por HC"
                                    value="radio-1"
                                    class="small-label"
                                ></v-radio>
                                <v-radio
                                    label="Por Servicio"
                                    value="radio-2"
                                    class="small-label"
                                ></v-radio>
                            </v-radio-group-->
                        </v-col>
                        <v-col class="d-flex pt-1 pb-0 ml-auto" cols="12" md="2"> 
                          <v-btn class="mx-2" fab dark x-small color="primary" @click="getDataCitasAsignadas()" >
                              <v-icon dark >
                                  mdi-magnify
                              </v-icon>
                          </v-btn>      
                        </v-col>
                    </v-row>
                    <!-- Segunda Fila -->
                    <v-row class="row-2">
                        <v-col class="d-flex pt-1 pr-0" cols="12" md="8"> 
                            <v-autocomplete dense outlined
                                clearable
                                :items="meta.servicio"
                                type="search"
                                label="Servicio Destino"
                                placeholder="Servicio Destino"
                                v-model="form.servicio_destino"
                                hide-details
                                :disabled="readonly"
                                :error="form.errors.has('servicio_destino')"
                                :error-messages="form.errors.get('servicio_destino')"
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
                    <v-row>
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
                        <v-col class="d-flex pb-0 pt-1" cols="12" md="5" v-if="form.operadorFiltro != 'entre'">
                            <v-checkbox 
                                :disabled="readonly"
                                v-model="form.EsUsadoEnCaja"
                                label="Solo Servicios con Solicitud"
                                class="small-label"
                                ></v-checkbox>
                        </v-col>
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
                        <v-data-table dense class="mt-4" :headers="headers" :items="items"
                            no-data-text="No hay resultados disponibles"
                            v-if="items.length>0 && action=='create'"
                        >
                          <template v-slot:item="{ item }">
                            <tr :class="validarData(item) ? ''  : 'fila-invalida'">
                                <td>
                                  <v-checkbox v-if="validarData(item) ??  'disabled' " v-model="item.isSelected"></v-checkbox>
                                  <v-tooltip v-if="!validarData(item) " top >
                                    <template v-slot:activator="{ on, attrs }">
                                      <v-btn icon v-bind="attrs" v-on="on" >
                                        <v-icon>mdi-alert </v-icon>
                                      </v-btn>
                                    </template>
                                    <span>{{mostrarMensaje(item)}}</span>
                                  </v-tooltip>
                                </td>
                                <td>{{ item.hc }}</td>
                                <td class="text-truncate">
                                  {{ item.paciente.ApellidoPaterno + ' ' + item.paciente.ApellidoMaterno + ' ' + item.paciente.PrimerNombre }}
                                </td>
                                <td>{{ item.atencion ?  item.atencion.forma_pago.Descripcion : item.formaPago.Descripcion }}</td><!-- verificar-->
                                <td class="text-truncate">{{ item.fecha_cita }}</td>
                                <td class="text-truncate"> {{ item.fecha_cita }}</td>
                                <td></td>
                                <td :class="item.ultimoMovimiento ? 'text-truncate': 'text-truncate text-info'" class="text-truncate">{{ item.ultimoMovimiento ? item.ultimoMovimiento.destino.Nombre : 'ARCHIVO CLINICO' }}</td>
                                <td class="text-truncate">{{ item.servicio.Nombre }}</td>
                                <td >{{ item.servicio.observacion  }}</td>
                            </tr>
                          </template>
                        </v-data-table>
                        <!-- tabla para editar y eliminar-->
                        <v-data-table dense class="mt-4" :headers="headers" :items="items"
                            no-data-text="No hay resultados disponibles"
                            v-if="action != 'create' "
                        >
                          <template v-slot:item="{ item }">
                            <tr :class="validarData(item) ? ''  : 'fila-invalida'">
                                <td>
                                </td>
                                <td>{{ item.paciente.NroHistoriaClinica }}</td>
                                <td class="text-truncate">
                                  {{ item.paciente.ApellidoPaterno + ' ' + item.paciente.ApellidoMaterno + ' ' + item.paciente.PrimerNombre }}
                                </td>
                                <td>{{ item.atencion ? item.atencion.forma_pago.Descripcion : '' }}</td>
                                <td class="text-truncate">{{item.cita ? item.cita.Fecha : ''}}</td>
                                <td class="text-truncate"> {{ item.cita ?  item.cita.Fecha : '' }}</td>
                                <td></td>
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
  import moment from 'moment';
  export default {
    data() {
      return {
        ApiFilter : {
          1 : '/archivoclinico/cita-asignada-list',
          2 : '/archivoclinico/hospitalizacion-list'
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
        empleadosTransporte: [],
        empleadosRecepcion: [],
        message: null,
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
        form: new Form({
          IdMovimiento: null,
          IdEmpleadoArchivo: null,
          IdEmpleadoTransporte: null,
          IdEmpleadoRecepcion: null,
          /*IdPaciente : null,
          FechaMovimiento: null,
          IdServicioOrigen: null,
          IdServicioDestino: null,
          NroFolios: null,
          
          IdGrupoMovimiento: null,
          IdAtencion: null,
          paciente: null,
          pacienteNombre: null,
          origen: null,
          destino: null,
          motivo: null,
          cita: null,
          atencion: null,
          empleadoTransporte: null,
          empleadoRecepcion: null,
          empleadoArchivo: null,
          empleadoArchivoNombres: null,*/


          IdMotivo: 1,
          hc: null,
          operadorFiltro: '=',
          servicio_destino: null,
          fecha:  Moment().format("YYYY-MM-DD"),
          fecha_hasta:  Moment().format("YYYY-MM-DD"),
          turno: null,
          Observacion: null,
          empleadoTransporte: null,
          empleadoRecepcion: null,
          //IdGrupoMovimiento: ,
          EsUsadoEnCaja: null,    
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
        tipoFinanciador: [],       
        tipoConcepto:[],

        loadingMeta: false,
        loadedMeta: false,
        action: null,

        //  sdfsdfsf
        headers: [
            { text: '', value: '', align: 'center' },
            { text: 'Nro Historia'/*, value: 'name' */},
            { text: 'Apellidos y Nombre'/*, value: 'age' */},
            { text: 'Forma Pago', /*value: 'age'*/ },
            { text: 'Fecha. Solicitud', /*value: 'age'*/ },
            { text: 'Fecha Requerida', /*value: 'age'*/ },
            { text: 'N° Folio', /*value: 'age'*/ },
            { text: 'Servicio Origen', /*value: 'age'*/ },
            { text: 'Servicio Destino', /*value: 'age'*/ },
            { text: 'Observaciones',/*value: 'age'*/ },

            // Agrega más columnas según tu estructura de datos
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
        //console.log('estooo::'+JSON.stringify(item));
        console.log('action::'+action);

        this.form.clear();
        this.form.reset();
        
        this.dialog = true;
        this.action = action;
        this.tab = 0;
        
        if(!this.loadedMeta) await this.getMeta()
        if(action!='create'){
          
          this.items = [item];
          this.empleadosRecepcion       = item.empleadoRecepcion ? [{value: item.empleadoRecepcion.IdEmpleado , text: item.empleadoRecepcion.ApellidoPaterno+' '+item.empleadoRecepcion.ApellidoMaterno+' '+item.empleadoRecepcion.Nombres}] : [];
          this.empleadosTransporte      = item.empleadoTransporte ? [{value: item.empleadoTransporte.IdEmpleado , text: item.empleadoTransporte.ApellidoPaterno+' '+item.empleadoTransporte.ApellidoMaterno+' '+item.empleadoTransporte.Nombres}] : [];
          this.form.IdEmpleadoRecepcion   = item.empleadoRecepcion ? item.empleadoRecepcion.IdEmpleado : null;
          this.form.IdEmpleadoTransporte  = item.empleadoTransporte ? item.empleadoTransporte.IdEmpleado: null;
          this.form.Observacion         = item.Observacion;
          this.form.IdMovimiento        = item.IdMovimiento;
          this.empleadoArchivo          = item.empleadoArchivoNombres;

          console.log(this.items);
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
        this.dialog = false;
        
      }, 
      mounted() {
        this.getMeta();
      }, 
  
      async onSubmit() {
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
            }
          } else if (this.action == "edit") {
            const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST');
            const url =  (method=='POST') ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdMovimiento}`;
            const {data} = await this.form.submit(method, url)
            if (data.message) {
              this.$toast("success", "Movimiento actualizado!");
              this.closeForm();
            }
          } else if (this.action == "delete") {
            const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST');
            const url =  (method=='POST') ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdMovimiento}`;
            const {data} = await this.form.submit(method, url)
            this.$toast("success", "Movimiento eliminado!");
            this.closeForm();
            console.log(data);

            /*this.$toast("info", "Punto de carga Eliminado!");
            this.$emit("submited", {
              action: this.action,
              item: this.form.data(),
              index: this.index,
            });*/
          }
          //this.closeForm();
        } catch (error) {
          if (error.response && error.response.status != 422) {
            this.$toast("error", error.message);
          }
        } finally {
          this.saving = false;
        }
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
          //console.log('metaaa:::'+JSON.stringify(this.meta.servicio));
          this.empleadosRecepcion.push({value: this.meta.empleado.EmpleadoId , text: this.meta.empleado.EmpleadoNombres});
          this.empleadosTransporte.push({value: this.meta.empleado.EmpleadoId , text: this.meta.empleado.EmpleadoNombres});
          this.empleadoArchivo    = this.meta.empleado.EmpleadoNombres;
          this.form.empleadoTransporte = this.meta.empleado.EmpleadoId;
          this.form.empleadoRecepcion  = this.meta.empleado.EmpleadoId;
        } catch (error) {
          this.$toast("error", error.message);
        } finally {
          this.loadingMeta = false;
        }
      },

      async getDataCitasAsignadas() {
        /*const apiListFiltro = '';
        if (this.form.IdMovimiento == 2)  apiListFiltro = /archivoclinico/cita-asignada-list*/
        //console.log();
        //console.log('---->>>>::'+this.ApiFilter[this.form.IdMotivo]);
        try {
            this.items = [];
            this.loading = true;
            const params = {
              ...this.form.data(),
            };
            const { data } = await this.form.get(this.ApiFilter[this.form.IdMotivo], {
              params,
            });
            this.items = data.data;
            if (this.items.length == 0)this.$toast("info", 'Sin resultados');
            this.tab = 0;
            console.log(JSON.stringify(data.data));
          } catch (error) {
            if (error.response && error.response.status != 422) {
              this.$toast("error", error.message);
            }
          } finally {
            this.loading = false;
          }
      },

      

      async handleInput(event, tipo){
        const { data } = await axios.post("/archivoclinico/empleado-busq", {
              data : event.target.value
        });
        tipo == 'T' ? this.empleadosTransporte = data : this.empleadosRecepcion = data;
        console.log(data);
      },

      validarData(item){
        if (item.facturacionCuentaAtencion) {
          if (item.facturacionCuentaAtencion.IdEstado == 4)return true;
          else return false;
        }else if(item.ultimoMovimiento == null || (item.ultimoMovimiento != null && item.ultimoMovimiento.IdServicioDestino == 48)) {
          return true;
        }else{
          return false;
        }
      },
      mostrarMensaje(item){
        let message = '';
        if (item.ultimoMovimiento != null && item.ultimoMovimiento.IdServicioDestino != 48 ) {
          message = `La HC salió el día ${ Moment(item.ultimoMovimiento.FechaMovimiento).format("DD-MM-YYYY")} al  servicio ${item.ultimoMovimiento.destino.Nombre} `;
        }
        if (item.atencion.forma_pago.GeneraPago == 1) {
          if(!item.facturacionCuentaAtencion) message += ' Falta Generar Cuenta Facturacion';
          else if (item.facturacionCuentaAtencion.IdEstado != 4) message += ' Falta realizar pago';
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
  