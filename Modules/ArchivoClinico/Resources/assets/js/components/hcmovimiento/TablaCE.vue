<template>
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
          <td>{{ item.atencion.forma_pago.Descripcion }}</td>
          <td class="text-truncate">{{ item.fecha_cita }}</td>
          <td class="text-truncate"> {{ item.fecha_cita }}</td>
          <td></td>
          <td :class="item.ultimoMovimiento ? 'text-truncate': 'text-truncate text-info'" class="text-truncate">{{ item.ultimoMovimiento ? item.ultimoMovimiento.destino.Nombre : 'ARCHIVO CLINICO' }}</td>
          <td class="text-truncate">{{ item.servicio.Nombre }}</td>
          <td >{{ item.servicio.observacion  }}</td>
      </tr>
    </template>
  </v-data-table>
</template>
  
  <script>
  import { mapActions } from "vuex";
  import moment from 'moment';
  export default {
    data() {
      return {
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
  