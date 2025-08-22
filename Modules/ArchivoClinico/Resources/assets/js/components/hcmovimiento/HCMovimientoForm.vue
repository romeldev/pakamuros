<template>
  <v-dialog
    v-model="dialog"
    width="960"
    scrollable
    persistent
    :fullscreen="$vuetify.breakpoint.smAndDown"
  >
    <v-card :loading="loading">
      <v-card-title>
        <v-icon left v-if="icon">{{ icon }}</v-icon>
        {{ title }}

        <v-spacer></v-spacer>
        <v-btn dark fab x-small color="error" @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider class="ma-0 mb-2"></v-divider>
      <v-card-text class="pt-3" ref="form">
        <v-row dense>
          <v-col cols="12" sm="6" md="6">
              <v-autocomplete dense outlined
                :loading="loadingMeta"
                :items="meta.motivoMovimiento"
                type="search"
                label="Motivo"
                v-model="form.IdMotivo"
                hide-details
                :error="form.errors.has('IdMotivo')"
                :error-messages="form.errors.get('IdMotivo')"
                :readonly="action !='create'"
                :clearable="action =='create'"
                @change="selectMotivo()"
              ></v-autocomplete>
          </v-col>
          <v-col cols="12" sm="6" md="6">
            <v-text-field
              label="Archivador"
              :value="meta.empleado[0]?.text"
              readonly outlined
              plain dense
              :loading="loadingMeta"
              hide-details
            />
          </v-col>
          <v-col cols="12" class="mt-2" v-if="action == 'create'">
            <v-card>
              <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark style="background-color: #144c6f">
                FILTROS
              </v-card-subtitle>
              <v-divider class="ma-0"></v-divider>
              <v-card-text>
                <v-row dense>
                  <v-col :cols="form.IdMotivo == '7' ? '12' : '10'" sm="5" md="4">
                      <v-text-field dense outlined
                        ref="nroArchivo"
                        @keyup.enter="getDataCitasAsignadas()"
                        @input = "handleInputHc()"
                        v-model="form.Hc"
                        type="number"
                        :min="1"
                        label="N° Archivo"
                        hide-details="auto"
                        :error="form.errors.has('Hc')"
                        :readonly="action !='create'" 
                      ></v-text-field>
                  </v-col>
                  <v-col cols="10" sm="6" md="7" v-if="form.IdMotivo == '7'">
                    <v-text-field dense outlined
                        v-model="origen" hide-details="auto"
                        label="Servicio Origen"
                        readonly>
                      </v-text-field>
                  </v-col>
                  <v-col cols="2" sm="1">
                    <v-btn fab small class="primary" hide-details @click=" form.IdMotivo =='7' ?  addTransferenciaServicios()  :  getDataCitasAsignadas()" >
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                  </v-col>
                </v-row>
                <!-- Segunda Fila -->
              <v-row dense>
                  <v-col cols="12" sm="7" md="8">
                      <v-autocomplete dense outlined
                          clearable
                          :loading="loadingMeta"
                          :items="meta.servicios"
                          label="Servicio Destino"
                          v-model="form.IdServicioDestino"
                          hide-details
                          :disabled="readonly"
                          :error="form.errors.has('IdServicioDestino')"
                          :error-messages="form.errors.get('IdServicioDestino')"
                          @change="selectServicioDestino()"
                          @keyup.enter="getDataCitasAsignadas()"
                      ></v-autocomplete>
                  </v-col>
                  <v-col cols="12" sm="5" md="4">
                      <v-select dense outlined
                          clearable
                          :items="turnos"
                          label="Turno"
                          v-model="form.Turno"
                          hide-details
                          :disabled="readonly"
                          :error="form.errors.has('Turno')"
                          :error-messages="form.errors.get('Turno')"
                      ></v-select>
                  </v-col>
              </v-row>
              <!-- tercera fila-->
              <v-row dense v-if="!esGenerico">
                <v-col cols="12" sm="4" md="4">
                    <v-select dense outlined
                        clearable
                        :items="operadorFiltro"
                        label="Operador"
                        v-model="form.operadorFiltro"
                        hide-details
                        :disabled="readonly"
                        :error="form.errors.has('operadorFiltro')"
                        :error-messages="form.errors.get('operadorFiltro')"
                    ></v-select>
                </v-col>
                <v-col :cols="form.operadorFiltro == 'entre' ? '6' : '12'" sm="4" md="4">
                  <v-text-field dense outlined clearable
                    v-model="form.Fecha"
                    label="Fecha" hide-details="auto"
                    :error="form.errors.has('Fecha')"
                    @keyup.enter="getDataCitasAsignadas()"
                    type="date"
                  ></v-text-field>
                </v-col>
                <v-col :cols="form.operadorFiltro == 'entre' ? '6' : '12'" sm="4" md="4" v-if="form.operadorFiltro == 'entre'">
                  <v-text-field dense outlined clearable
                    v-model="form.FechaHasta"
                    label="Hasta" hide-details="auto"
                    @keyup.enter="getDataCitasAsignadas()"
                    type="date">
                  </v-text-field>
                </v-col>
              </v-row>
              </v-card-text>
            </v-card>
          </v-col>
        </v-row>
        <v-row>
          <v-col cols="12" md="12">
            <v-tabs
                v-model="tab"
                background-color="blue lighten-5"
                show-arrows
                >
                <v-tab>Historias</v-tab>
                <v-tab>Datos Complementarios</v-tab>
            </v-tabs>
            <v-tabs-items v-model="tab" v-show="items.length > 0" >
              <v-tab-item>
                <!-- Historias -->
                <Historias ref="Historias" 
                  :form="form" 
                  :items="items"
                  :IdServicioArchivo="IdServicioArchivo" 
                  :action="action" 
                />

              </v-tab-item>
              <v-tab-item>
                <!-- DATOS COMPLEMENTARIOS -->
                <DatosComplementarios 
                  :form="form"
                  :action="action" 
                  :empleadoArchivo="empleadoArchivo"
                  :empleadosTransporte="empleadosTransporte"
                  :empleadosRecepcion="empleadosRecepcion"
                />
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
          >Guardar</v-btn
        >
        <v-btn
          color="success"
          @click="onSubmit()"
          v-if="action == 'edit'"
          :loading="saving"
          >Actualizar</v-btn
        >
        <v-btn
          color="error"
          @click="onSubmit()"
          v-if="action == 'delete'"
          :loading="saving"
          >Eliminar</v-btn
        >
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapActions } from "vuex";

import Historias from "./Historias.vue";
import DatosComplementarios from "./DatosComplementarios.vue";

export default {
  components:{
    Historias,
    DatosComplementarios,
  },

  data() {
    return {
      noGenerico: [1,2,3,7,9], // IdMotivos
      apiResource: '/archivoclinico/movimiento-hc',
      icon: "mdi-folder-move",
      title: "REGISTRO - MOVIMIENTO HISTORIA CLÍNICA",
      dialog: false,
      saving: false,
      loading: false,
      tab: 0,
      items: [],
      IdServicioArchivo: null,
      empleadosTransporte: [],
      empleadosRecepcion: [],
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
      origen : null,

      form: new Form({
        IdMovimiento: null,
        IdEmpleadoArchivo: null,
        IdEmpleadoTransporte: null,
        IdEmpleadoRecepcion: null,
        IdMotivo: 1,
        Hc: null,
        operadorFiltro: '=',
        IdServicioDestino: null,
        Fecha:  Moment().format("YYYY-MM-DD"),
        FechaHasta:  Moment().format("YYYY-MM-DD"),
        Turno: 'X',
        Observacion: null,
        Historias: null,
      }),
      meta: {
          motivoMovimiento: [],
          servicios: [],
          empleado: [],
      },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
    };
  },

  computed: {

    readonly(){
      if (this.action == "create") return false
      else return this.action == "edit" ? false : true
    },

    apiUrl(){
      return this.form.IdMotivo == 9 ? '/archivoclinico/devolucion-hc' : '/archivoclinico/cita-asignada-list'
    },

    esGenerico(){
      return !this.noGenerico.includes(this.form.IdMotivo)
    }
  },

  methods: {

    ...mapActions({
          fetchCommon: "archivo/config/FETCH_TO_COMMON",
      }),

    async open({ action = "create", item = null}) {

      this.items = [];
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;
      this.tab = 0;
      this.origen = null;

      if(!this.loadedMeta) await this.getMeta()
      // cargo los datos del usuario por defecto
      this.empleadosRecepcion         = this.meta.empleado
      this.empleadosTransporte        = this.meta.empleado
      this.empleadoArchivo            = this.meta.empleado[0].text
      this.form.IdEmpleadoRecepcion   = this.meta.empleado[0].value
      this.form.IdEmpleadoTransporte  = this.meta.empleado[0].value

      if(action!='create'){

        this.items = [item];
        this.empleadosRecepcion       = item.EmpleadoRecepcion
        this.empleadosTransporte      = item.EmpleadoTransporte
        this.empleadoArchivo          = item.EmpleadoArchivoNombres;

        try{
          this.loading=true;
          const itemTemp=  JSON.parse(JSON.stringify(item));
          this.form.fill(itemTemp);
        }catch(error){
          this.toast('error', 'No se pudo recuperar la información!!.')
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


    async onSubmit() {
      try {

        this.saving = true;
        this.form.clear();

        if (this.action == "create") {

          // validamos si existe item seleccionados
          const {isValid, elementosSeleccionados} = this.validaItemsSeleccionados()
          if(!isValid) return

          this.form.Historias = elementosSeleccionados
          const res = await this.form.submit('POST', this.apiResource);

          if (res.data.message) {
            this.$toast("success", `Se registraron ${res.data.cant} historias!!`);
            this.form.Hc = null
            this.items = []
            this.tab = 0
            this.$emit("submited", {
              action: this.action,
              item: this.form.data(),
              index: this.index,
            });
            this.form.Observacion = null
          }
          this.$refs.nroArchivo.focus();

        } else if (this.action == "edit") {
          const {data} = await this.form.submit('PUT', `${this.apiResource}/${this.form.IdMovimiento}`)
          this.$toast("success", "Movimiento actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
          this.closeForm();
        } else if (this.action == "delete") {
          const {data} = await this.form.submit('DELETE', `${this.apiResource}/${this.form.IdMovimiento}`)
          this.$toast("success", "Movimiento eliminado!");
          this.$emit("submited", {
            action: this.action,
            item: this.form.data(),
            index: this.index,
          });
          this.closeForm();
        }

      } catch (error) {
        this.$toast("error", error.message);
        if(error.response && error.response.data && error.response.data.errors){
          this.errorTab(error.response.data.errors)
        }
      } finally {
        this.saving = false;
      }
    },

    selectMotivo(){
      this.items = []
      this.clearTransferencia()
    },

    selectServicioDestino(){
      this.form.IdMotivo == '7' ? '' : ( !this.esGenerico ? (this.form.Hc = null) : '')
    },

    handleInputHc(){
      this.form.IdServicioDestino  = null
      this.origen                 = null
    },

    addTransferenciaServicios(){
      let aux = {
        NroArchivo : null,
        IdPaciente: null,
        IdServicio: null,
        IdAtencion: null,
        PacienteNombre: null,
        FormaPago: {},
        FechaCita: Moment().format("DD-MM-YYYY HH:mm"),
        UltimoMovimiento: {},
        Servicio: {}
      };
      // validamos el ingreso de datos
      if (!this.form.Hc || !this.origen) {
        this.form.errors.set('Hc', 'Seleccione N° Archivo');
        this.$toast("info", 'Seleccione N° Archivo')
        return false
      }

      if (!this.form.IdServicioDestino) {
        this.form.errors.set('IdServicioDestino','Seleccione Servicio de Destino')
        this.$toast("info", 'Seleccione Servicio de Destino')
        return false
      }

      // verificamos si ya existe el registro
      const existe = this.items.findIndex(item => item.IdPaciente === this.transferencia.IdPaciente)
      if(existe >= 0) {
        this.$toast("info", 'Historia ya registrada')
        this.clearTransferencia()
        return false
      }

      aux.NroArchivo        = this.transferencia.NroArchivo
      aux.IdPaciente        = this.transferencia.IdPaciente
      aux.PacienteNombre    = this.transferencia.PacienteNombre
      aux.FormaPago         = null
      aux.UltimoMovimiento  = this.transferencia.ultimo_movimiento
      const elementoEncontrado  = this.meta.servicios.find(item => item.value === this.form.IdServicioDestino)
      aux.IdServicio            = this.form.IdServicioDestino
      aux.Servicio.Nombre       = elementoEncontrado.text
      aux.isSelected            = true
      this.items.push(aux);
      this.clearTransferencia()

    },

    clearTransferencia(){
      this.form.IdServicioDestino = null
      this.origen                 = null
      this.form.Hc                = null
      this.form.errors.clear();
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
        this.IdServicioArchivo = data.idArchivoClinico['ValorInt'];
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

        if (this.esGenerico) {
          const { data } = await this.form.get(`/archivoclinico/movimiento-generico`,{ params,})
          this.items = data.data;
          return false
        }

        if (this.form.IdMotivo == '7') { // si es transferencia de servicios
          this.origen = null
          const { data } = await this.form.get("/archivoclinico/hc-last?Hc="+this.form.Hc);

          if(data){
            this.origen = data.ultimo_movimiento?.destino?.Nombre ?? 'ARCHIVO CLÍNICO'
            this.transferencia = data;
          }else this.$toast("info", 'Historia clínica no existe!!');

          return false
        }

        this.loading = true;
        const { data } = await this.form.get(this.apiUrl, {
          params,
        });
        this.items = data.data

        if(this.items.length == 1){
          const resp = this.$refs.Historias.mostrarMensaje(this.items[0])
          if(resp === '') this.items[0].isSelected = true
        }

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

    validaItemsSeleccionados(){
      let isValid = true
      const elementosSeleccionados = this.items.filter(item => item.isSelected);
      if(elementosSeleccionados.length == 0) {
        this.$toast("info", 'Sin registros seleccionados')
        this.tab = 0
        isValid = false
      }
      return {isValid, elementosSeleccionados}
    },

    errorTab(validationErrors){
      for (const [field, messages] of Object.entries(validationErrors)) {
        if(field == 'IdEmpleadoTransporte' || field == 'IdEmpleadoRecepcion'){
          this.tab = 1
          return
        }else{
          this.tab = 0
        }
      }
    },

  },

};
</script>

<style scoped>
  .row-2 {
    height: 48px;
  }
  .fila-invalida {
    background-color: #fff5f0 !important;
  }
  .text-info {
    color: blue;
  }
  ::v-deep .small-label .v-label{
    font-size: 15px;
  }
</style>
