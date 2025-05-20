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
        {{ title }} &nbsp;&nbsp;
        <div style="width: 200px;">
          <v-text-field
            v-model="formFiltro.Cuenta"
            label="N° Cuenta"
            hide-details="auto" rounded
            dense outlined append-icon="mdi-magnify"
            @keyup.enter="getData()" 
          >
          </v-text-field>
        </div>
        <v-spacer></v-spacer>
        <v-btn dark fab x-small color="error" @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider class="ma-0 mb-2"></v-divider>
      <v-card-text class="pt-3" ref="form">    
        <v-row>
          <!--<v-col class="d-flex" cols="12" md="3">
            <v-card outlined>
              <v-card-subtitle class="d-flex py-2">
                  <b>Búsqueda</b>
                  <v-spacer></v-spacer>
                  <v-icon small @click="$emit('click:search')">mdi-reload</v-icon
              </v-card-subtitle>
              <v-divider class="ma-0"></v-divider>
              <v-card-text class="pa-0">
                <v-col cols="12"> 
                      
                </v-col>
                <v-col cols="12" class="pb-0"> 
                  <v-text-field
                    v-model="formFiltro.Orden"
                    label="Nro Orden Pago Serv"
                    hide-details="auto"
                    dense
                    outlined 
                  >
                  </v-text-field>
                </v-col>
                <v-col cols="12"> 
                  <v-text-field
                    v-model="formFiltro.Exo"
                    label="Nro Doc.Exo.Farm "
                    hide-details="auto"
                    dense
                    outlined 
                  >
                  </v-text-field>
                </v-col
              </v-card-text>
            </v-card>
          </v-col>

          - sfsd-->

          <v-col cols="12">
            <v-card outlined>
              <v-card-subtitle class="d-flex py-2">
                  <b>Datos del Paciente</b>
                    
                  <!--v-spacer></v-spacer-->
              </v-card-subtitle>
              <v-divider class="ma-0"></v-divider>
              <v-card-text>
                <v-row dense>
                  <v-col cols="12">
                    <v-select hide-details dense outlined
                        label="Atenciones"
                        :items="data.atenciones"
                        v-model="cuentaAtencion"
                        @change="selectAtencion"
                    ></v-select>
                  </v-col>
                  <v-col cols="12" sm="8" md="6"> 
                      <v-text-field
                        v-model="form.Paciente"
                        label="Nombres"
                        hide-details="auto"
                        dense
                        outlined
                        readonly
                      >
                      </v-text-field>
                  </v-col>
                  <v-col cols="4" sm="4" md="3">
                    <v-text-field
                        v-model="form.Archivo"
                        label="N° Archivo"
                        hide-details="auto"
                        dense
                        outlined
                        readonly
                      >
                      </v-text-field>
                  </v-col>
                  <v-col cols="8" sm="4" md="3">
                    <v-text-field v-model="form.FechaIngreso"
                      value-format="yyyy-MM-dd" 
                      format="dd/MM/yyyy" 
                      label="Fecha Ingreso" 
                      hide-details dense
                      outlined
                      readonly
                      >
                    </v-text-field>
                  </v-col>
                  <!-- <v-col cols="12" sm="2">
                    <v-text-field
                        v-model="form.Cuenta"
                        label="Cuenta"
                        hide-details="auto"
                        dense
                        outlined
                        readonly
                      >
                      </v-text-field>
                  </v-col> -->
                  <v-col cols="12" sm="8" md="6"> 
                      <v-text-field
                        v-model="form.CuentaInfo"
                        label="Información"
                        hide-details="auto"
                        dense
                        outlined
                        readonly
                      >
                      </v-text-field>
                  </v-col>
                  <v-col cols="6" sm="6" md="6">
                    <v-text-field v-model="form.FechaAperturaCuenta"
                      value-format="yyyy-MM-dd" 
                      format="dd/MM/yyyy" 
                      label="Fecha Apertura Cuenta" 
                      hide-details dense
                      outlined
                      readonly
                      >
                    </v-text-field>
                  </v-col>
                  
                  <v-col cols="6" sm="6" md="4">
                    <v-text-field v-model="form.FechaEgreso"
                      value-format="yyyy-MM-dd" 
                      format="dd/MM/yyyy" 
                      label="Fecha Alta Médica" 
                      hide-details dense
                      outlined
                      readonly
                      >
                    </v-text-field>
                  </v-col>
                  <v-col cols="12" sm="8" md="8"> 
                    <v-text-field
                    v-model="form.ServicioEgreso"
                    label="Servicio Egreso"
                    hide-details="auto"
                    dense
                    outlined
                    readonly
                    >
                    </v-text-field>
                  </v-col>
                  <v-col cols="12" sm="4" md="4">
                    <v-text-field v-model="form.FechaEgresoAdministrativo"
                      value-format="yyyy-MM-dd" 
                      format="dd/MM/yyyy" 
                      label="Fecha Egreso Adm." 
                      hide-details dense
                      outlined
                      readonly
                      >
                    </v-text-field>
                  </v-col>
                  <v-col cols="12" sm="12" md="8"> 
                    <v-text-field
                      v-model="form.DxEgreso"
                      label="Diagnóstico Egreso"
                      hide-details="auto"
                      dense
                      outlined
                      readonly
                    >
                    </v-text-field>
                  </v-col>

                  <v-col cols="12"> 
                    <v-text-field
                      v-model="form.Domicilio"
                      label="Domicilio"
                      hide-details="auto"
                      dense
                      outlined 
                      readonly
                    >
                    </v-text-field>
                  </v-col>
                </v-row>
                
              </v-card-text>
            </v-card>
          </v-col>
          
        </v-row>
        <v-row>
          <v-col cols="12" md="12">
            <v-tabs outlined
                background-color="primary"
                dark rounded
                v-model="tab"
                align-tabs="center"
                >
                <v-tab>Servicios</v-tab>
                <v-tab>Farmacia</v-tab>
                <v-tab>Consolidado</v-tab>
                <v-tab>Resumen</v-tab>
                <!--v-tab>Reembolso</v-tab>
                <v-tab>Farmacia-Donaciones</v-tab-->
            </v-tabs>
            <v-tabs-items v-model="tab" v-if="cabecera" outlined>
                <v-tab-item>
                  <Servicios :ordenes="data.servicio" 
                              :cabecera="cabecera" />
                </v-tab-item>
                <v-tab-item>
                  <Farmacia :data="data.farmacia" 
                            :cabecera="cabecera" />
                </v-tab-item>
                <v-tab-item>
                  <Consolidado :farmacia="data.farmacia" 
                                :servicio="data.servicio" 
                                :cabecera="cabecera" />
                </v-tab-item>
                <v-tab-item>
                  <Resumen :fuenteFinanciamiento="meta.fuenteFinanciamiento" 
                            :cabecera="cabecera" 
                            @closeModal="close()" />
                </v-tab-item>
                <!--v-tab-item>
                  Reembolso
                </v-tab-item>
                <v-tab-item>
                  Farmacia-Donaciones
                </v-tab-item-->
            </v-tabs-items>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>
  </v-dialog>
</template>

<script>
import Servicios from './Servicios.vue'
import Farmacia from './Farmacia.vue'
import Consolidado from './Consolidado.vue'
import Resumen from './Resumen.vue';
export default {

  components:{
    Servicios,
    Farmacia,
    Consolidado,
    Resumen,
  },
    
  data() {
    return {
      apiResource: '/common/fuente-financiamiento',
      icon: "mdi-clipboard-check",
      title: "ESTADO DE CUENTA - PACIENTE",
      tab: null,
      dialog: false,
      saving: false,
      loading: false,
      cuentaAtencion: null,

      formFiltro: new Form({
        Cuenta: null,
        Orden: null,
        Exo: null
   
      }),
      form: new Form({
        Paciente: null,
        Archivo: null,
        FechaIngreso: null,
        Cuenta: null,
        CuentaInfo: null,
        FechaAperturaCuenta: null,
        ServicioEgreso: null,
        FechaAlta: null,
        DxEgreso: null,
        FechaEgreso: null,
        FechaEgresoAdministrativo: null,
        Domicilio: null

   
      }),
      cabecera: null,
      data: {
        servicio: [],
        farmacia: [],
        atenciones: [],
        diagnostico: null
      },

      meta: {
        fuenteFinanciamiento: null,
      },

      loadingMeta: false,
      loadedMeta: false,

    };
  },
  computed: {
  },

  methods: {
    async open({cuenta}) {
      this.form.clear()
      this.form.reset()
      this.getMeta()
      
      if (cuenta) {
        this.formFiltro.Cuenta = cuenta
        this.getData()
      }
      
      this.dialog = true

    },

    limpiarData(){
      this.form.clear()
      this.form.reset()
      this.cabecera = null
      this.data.servicio = []
      this.data.farmacia = []
      this.data.atenciones = []
      this.data.diagnostico = null
    },

    close() {
      this.formFiltro.clear()
      this.formFiltro.reset()
      this.limpiarData()
      this.dialog = false;
      
    }, 
    

    async getMeta() {
      try {
        const params = {service: "getMetaEstadoCuenta"};
        const { data } = await this.form.get("/facturacion/common", { params });
        this.meta = data;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        //this.loadingMeta = false;
      }
    },

    async getData() {

     try {
        this.loading = true
        this.limpiarData()
        const { data } = await this.form.get(`/facturacion/estado-cuenta/cuenta?cuenta=${this.formFiltro.Cuenta}`)
        if(data.cabecera){
          
          this.cabecera = data.cabecera[0]
          this.form.fill(this.cabecera)
          this.cuentaAtencion = this.cabecera.Cuenta
          this.data = data
        }else{
          this.$toast("info", 'Sin resultado!!')
        }
        
      } catch (error) {
        this.$toast("error", error.message)
      } finally {
        this.loading = false
      }

    },

    async selectAtencion(){

      this.limpiarData()
      this.formFiltro.Cuenta = this.cuentaAtencion
      await this.getData()

    }

  },
  
};
</script>

<style>
</style>
