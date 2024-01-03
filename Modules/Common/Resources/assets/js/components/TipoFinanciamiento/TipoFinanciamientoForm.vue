<template>
  <v-dialog
    v-model="dialog"
    width="700"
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
        <v-row>
          <v-col class="d-flex" cols="12" md="3">        
            <v-text-field
              v-model="form.IdTipoFinanciamiento"
              type="number"
              label="ID (*)"
              hide-details="auto"
              :error="form.errors.has('IdTipoFinanciamiento')"
              :error-messages="form.errors.get('IdTipoFinanciamiento')"
              dense
              :readonly="action !='create'"
              outlined 
            >
            </v-text-field>
          </v-col>
          <v-col class="d-flex" cols="12" md="9">        
            <v-text-field
              v-model="form.Descripcion"
              label="Descripción (*)"
              :error="form.errors.has('Descripcion')"
              :error-messages="form.errors.get('Descripcion')"
              hide-details="auto"
              dense
              outlined 
              :readonly="readonly"
            >
            </v-text-field>
          </v-col>
        </v-row>
          <v-col cols="12" class="pa-0 py-1">
            <v-card outlined>
              <!--v-card-subtitle>DATOS</v-card-subtitle-->
              <v-card-text>
                <v-row>
                  <v-col class="d-flex" cols="12" md="12">        
                    <v-select dense outlined
                      clearable
                      :items="meta.generaPago"
                      type="search"
                      placeholder="Estado cuenta"
                      v-model="form.GeneraPago"
                      hide-details
                      :disabled="readonly"
                      :error="form.errors.has('GeneraPago')"
                      :error-messages="form.errors.get('GeneraPago')"
                      append-icon="mdi-information"
                    ></v-select>
                  </v-col>
                  <v-col class="d-flex py-0" cols="12" md="6">        
                    <v-checkbox
                      :disabled="readonly"
                      v-model="form.esOficina"
                      label="Es Oficina del Hospital?"
                    ></v-checkbox>
                  </v-col>
                  <v-col class="d-flex pa-0" cols="12" md="6">        
                    <v-checkbox
                      v-model="form.SeIngresPrecios"
                      :disabled="readonly"
                      label=" Se ingresa Precios (Tarifario?)"
                    ></v-checkbox>
                  </v-col>
                </v-row>
              </v-card-text>
            </v-card>
          </v-col>
          <v-col cols="12" class="px-0 py-1">
            <v-card outlined>
              <v-card-subtitle>DATOS PARA FARMACIA</v-card-subtitle>
              <v-card-text>
                <v-row>
                  <v-col class="d-flex py-1" cols="12" md="6">        
                    <v-checkbox
                      :disabled="readonly"
                      v-model="form.esFuenteFinanciamiento"
                      label="Tiene Fuente Financiamiento (IAFA)?"
                    ></v-checkbox>
                  </v-col>
                  <v-col class="d-flex py-1" cols="12" md="6">        
                    <v-checkbox
                      :disabled="readonly"
                      v-model="form.EsFarmacia"
                      label="Es una Forma Pago (Igual que SISMEDV2)?"
                    ></v-checkbox>
                  </v-col>
                  <v-col class="d-flex" cols="12" md="12">        
                    <v-select dense outlined
                      :disabled="readonly"
                      clearable
                      :items="meta.tipoConcepto"
                      type="search"
                      placeholder="Tipo Concepto"
                      v-model="form.idTipoConcepto"
                      :error="form.errors.has('GeneraPago')"
                      :error-messages="form.errors.get('GeneraPago')"
                      hide-details
                      :readonly="readonly"
                    ></v-select>
                  </v-col>
                  
                </v-row>
              </v-card-text>
            </v-card>
          </v-col>
        <!-- TIPO VENTAS  -->
          <v-row class="pt-2">
            <v-col class="d-flex pb-0" cols="12" md="12">        
              <v-checkbox class="mb-0"
                :disabled="readonly"
                v-model="form.SeImprimeComprobante"
                label="Se imprime Comprobante (Fisicamente)?"
              ></v-checkbox>
            </v-col>
            <v-col class="d-flex pt-0" cols="12" md="12">        
              <v-select dense outlined
                :disabled="readonly"
                clearable
                :items="meta.tipoComprobante"
                type="search"
                placeholder="Tipo Comprobante"
                v-model="form.idCajaTiposComprobante"
                hide-details
              ></v-select>
            </v-col>
          </v-row>
          <v-row>
            <v-col class="d-flex py-1" cols="12" md="6">        
              <v-checkbox @click="usaVentas()"
                :disabled="readonly"
                v-model="form.esSalida"
                label="Se usa la opción VENTAS?"
              ></v-checkbox>
            </v-col>
          </v-row>
          
          <v-col cols="12" class="px-0 py-1">
          <v-card outlined>
            <v-card-subtitle>TIPOS VENTAS</v-card-subtitle>
            <v-card-text>
              <v-row>
                <v-radio-group v-model="form.tipoVenta" row>
                  <v-col class="d-flex py-1" cols="12" md="4">
                    <v-radio
                      :disabled="readonly"
                      value="D"
                      label="Venta Directa (con IAFA)"
                      >
                    </v-radio>
                  </v-col>
                  <v-col class="d-flex py-1" cols="12" md="4">
                    <v-radio
                      :disabled="readonly"
                      value="N"
                      label="Venta Directa (sin IAFA)"
                      >
                    </v-radio>
                  </v-col>
                  <v-col class="d-flex py-1" cols="12" md="4">
                    <v-radio
                      value="P"
                      label="Pre Venta"
                      :disabled="readonly"
                      >
                    </v-radio>
                  </v-col>
              </v-radio-group>                              
              </v-row>
            </v-card-text>
          </v-card>
        </v-col>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn
          color="primary"
          @click="onSubmit()"
          v-if="action == 'create'"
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

export default {
  data() {
    return {
      apiResource: '/common/tipo-financiamiento',
      icon: "mdi-clipboard-check",
      title: "Registro - Producto / Plan",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,   

      form: new Form({
        IdTipoFinanciamiento: null,
        Descripcion: null,
        esOficina: null,
        esSalida: null,
        SeIngresPrecios: null,
        EsFarmacia: null,
        idCajaTiposComprobante: null,
        tipoVenta: null,
        SeImprimeComprobante: null,
        esFuenteFinanciamiento: null,
        GeneraPago: null,
        idTipoConcepto: null,        
      }),
      meta: {
        GeneraPago: [],       
        tipoVenta:[],
        tipoConcepto:[],
        tipoComprobante: []
      },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
      /*rules: [
        value => !!value || 'Required.',
        value => (value && value.length >= 3) || 'Min 3 characters',
      ],*/    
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
    async open({ action = "create", item = null }) {
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;
      
      if(!this.loadedMeta) this.getMeta()
      if(action!='create'){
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
    usaVentas(){
      console.log('clicked!!');
      console.log('antes:'+this.tipoVenta);
      this.form.tipoVenta = this.form.esSalida  ??  false; 
      console.log('despues:'+this.tipoVenta);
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
      try {
        this.saving = true;
        //this.form.clear();
        console.log(this.form);
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdTipoFinanciamiento}`
        const {data} = await this.form.submit(method, url)
        //console.log(data);
        if (this.action == "create") {
          this.$toast("success", "Punto de carga Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          /*if (data.data.IdTipoFinanciamiento) {
            const ups = this.meta.upsOptions.find((element) => element.value == data.data.IdUPS);
            data.data['NombreUps'] = ups.text;
          }
          if (data.data.idServicio) {
            const servicio = this.meta.servicioOptions.find((element) => element.value ==  data.data.idServicio);
            data.data['NombreServicio'] = servicio.text;
          }*/
          console.log(data);
          this.$toast("success", "Punto de carga Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Punto de carga Eliminado!");
          this.$emit("submited", {
            action: this.action,
            item: this.form.data(),
            index: this.index,
          });
        }
        this.closeForm();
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
        const params = {service: "getMetaTipoFinanciamientoForm"};
        const { data } = await this.form.get("/common", { params });
        this.meta = data;
        this.loadedMeta = true;
        console.log(data);
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    },

  },
};
</script>

<style>
</style>
