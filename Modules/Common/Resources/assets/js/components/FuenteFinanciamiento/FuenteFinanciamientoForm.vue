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
          <v-col class="d-flex" cols="12" md="12">        
            <v-text-field
              v-model="form.IdTipoFinanciamiento"
              type="number"
              label="ID (*)"
              hide-details="auto"
              :error="form.errors.has('IdFuenteFinanciamiento')"
              :error-messages="form.errors.get('IdFuenteFinanciamiento')"
              dense
              :readonly="action !='create'"
              outlined 
            >
            </v-text-field>
          </v-col>
        </v-row>
        <v-col cols="12" class="pa-0 py-2">
          <v-card outlined>
            <!--v-card-subtitle>DATOS</v-card-subtitle-->
            <v-card-text>
              <v-row>
                <v-col class="d-flex" cols="12" md="7"> 
                  <v-select dense outlined
                    clearable
                    :items="meta.tipoFinanciador"
                    @change="devuelveCodigoFinanciador($event)"
                    type="search"
                    label="Tipo Financiador"
                    placeholder="Tipo Financiador"
                    v-model="form.idTipoFinanciador"
                    hide-details
                    :disabled="readonly"
                    :error="form.errors.has('idTipoFinanciador')"
                    :error-messages="form.errors.get('idTipoFinanciador')"
                  ></v-select>          
                </v-col>
                <v-col class="d-flex" cols="12" md="5">        
                  <v-text-field
                    v-model="form.codigo"
                    label="Codigo (*)"
                    :error="form.errors.has('codigo')"
                    :error-messages="form.errors.get('codigo')"
                    hide-details="auto"
                    dense
                    outlined 
                    :readonly="readonly"
                  >
                  </v-text-field>
                </v-col>
              </v-row>
            </v-card-text>
          </v-card>
        </v-col>
        <v-row>
          <v-col class="d-flex pb-0" cols="12" md="12">   
            <v-text-field
              v-model="form.Descripcion"
              label="Fuente Financiamiento/IAFA (*)"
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
        <v-row>
          <v-col class="d-flex pb-0" cols="12" md="6">   
            <v-select dense outlined
              clearable
              :items="meta.tipoConcepto"
              type="search"
              label=" Tipo Concepto Farmacia(Form.ICI)"
              v-model="form.idTipoConceptoFarmacia"
              hide-details
              :disabled="readonly"
              :error="form.errors.has('idTipoConceptoFarmacia')"
              :error-messages="form.errors.get('idTipoConceptoFarmacia')"
            ></v-select>    
          </v-col >
          <v-col class="d-flex pb-0" cols="12" md="6">
            <v-select dense outlined
              clearable
              :items="meta.utilizadoEn"
              type="search"
              label="Utilizado En"
              v-model="form.UtilizadoEn"
              hide-details
              :disabled="readonly"
              :error="form.errors.has('UtilizadoEn')"
              :error-messages="form.errors.get('UtilizadoEn')"
            ></v-select> 
          </v-col>
        </v-row>
        <v-row>
          <v-col class="d-flex pb-0" cols="12" md="8">   
            <v-select dense outlined
              clearable
              :items="meta.areaTramitaSeguro"
              type="search"
              label="Area Tramita Seguro (Reembolso)"
              v-model="form.idAreaTramitaSeguros"
              hide-details
              :disabled="readonly"
              :error="form.errors.has('idAreaTramitaSeguros')"
              :error-messages="form.errors.get('idAreaTramitaSeguros')"
            ></v-select>    
          </v-col >
          <v-col class="d-flex pb-0" cols="12" md="4">
            <v-text-field
              v-model="form.CodigoFuenteFinanciamientoSEM"
              label="Código Sistema SEM"
              :error="form.errors.has('CodigoFuenteFinanciamientoSEM')"
              :error-messages="form.errors.get('CodigoFuenteFinanciamientoSEM')"
              hide-details="auto"
              dense
              outlined
              maxlength="1"
              :readonly="readonly"
            >
            </v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col class="d-flex pb-0" cols="12" md="6">
            <v-checkbox 
                :disabled="readonly"
                v-model="form.EsUsadoEnCaja"
                label="Usado en CAJA(pacientes Externos)"
              ></v-checkbox>
          </v-col>
          <v-col class="d-flex pb-0" cols="12" md="6">   
            <v-text-field
              v-model="form.CodigoHIS"
              label="Código Sistema SEM"
              :error="form.errors.has('CodigoHIS')"
              :error-messages="form.errors.get('CodigoHIS')"
              hide-details="auto"
              dense
              outlined 
              maxlength="2"
              :readonly="readonly"
            >
            </v-text-field>
          </v-col >
        </v-row>
        <!-- TARIFARIO  -->
        <v-col cols="12" class="px-0 py-1">
          <v-card outlined>
            <v-card-subtitle>TARIFARIO</v-card-subtitle>
            <v-card-text>
              <v-row>
                <v-col class="d-flex" cols="12" md="9">
                  <v-autocomplete dense outlined
                        label="Area Tramita Seguro (Reembolso)"
                        clearable
                        :items="meta.tipoFinanciamiento"
                        v-model="tarifa"
                        :disabled="readonly"
                        :error="form.errors.has('idAreaTramitaSeguros')"
                        :error-messages="form.errors.get('idAreaTramitaSeguros')"
                    ></v-autocomplete>   
                </v-col >
                <v-col class="d-flex" cols="12" md="3">
                  <v-btn small
                    @click="addTarifas()"
                    color="indigo"
                    dark
                  >
                  + Agregar 
                  </v-btn>
                </v-col>
              </v-row>
              <v-row>
                <v-col>
                  <v-simple-table dense>
                    <template v-slot:default>
                      <thead>
                        <tr>
                          <th class="text-left">
                            ID
                          </th>
                          <th class="text-left">
                            PRODUCTO / PLAN
                          </th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(t, index) in tarifas" :key="index">
                          <td>{{t.value}}</td>
                          <td>{{t.text }}</td>
                        </tr>
                      </tbody>
                    </template>
                  </v-simple-table>
                </v-col>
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
      apiResource: '/common/producto-plan',
      icon: "mdi-clipboard-check",
      title: "Registro - Producto / Plan",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,   

      form: new Form({
        IdFuenteFinanciamiento: null,
        Descripcion: null,
        IdTipoFinanciamiento: null,
        idTipoConceptoFarmacia: null,
        UtilizadoEn: null,
        CodigoFuenteFinanciamientoSEM: null,
        idAreaTramitaSeguros: null,
        EsUsadoEnCaja: null,
        CodigoHIS: null,
        idTipoFinanciador: null,
        codigo: null,      
      }),
      meta: {
        tipoFinanciador: [],       
        tipoConcepto:[],
        areaTramitaSeguro: [],
        utilizadoEn: [],
        areaTramitaSeguro: [],
        tipoFinanciamiento: [],
      },
      tarifas: [],
      tarifa: null,
      loadingMeta: false,
      loadedMeta: false,
      action: null,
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

    /*addtarifaComput($data){
      return this.tarifas.push($data);
    }*/
    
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
    devuelveCodigoFinanciador($event){
      if ($event) {
        const financiador = this.meta.tipoFinanciador.find((element) => element.value ==  $event);
        this.form.codigo = financiador.codigo;
      }else{
        this.form.codigo = null;
      }

    },
    addTarifas(){
      const tarifaData = this.meta.tipoFinanciamiento.find(element => element.value == this.tarifa);
      //this.addtarifaComput(tarifaData);
      this.tarifas.push(tarifaData);
      this.tarifa = null;
      console.log(this.tarifas);
    },
    usaVentas(){
      this.form.tipoVenta = this.form.esSalida  ??  false; 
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
        this.form.clear();
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdTipoFinanciamiento}`
        const {data} = await this.form.submit(method, url)
        if (this.action == "create") {
          this.$toast("success", "Punto de carga Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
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
        const params = {service: "getMetaFuenteFinanciamientoForm"};
        const { data } = await this.form.get("/common", { params });
        this.meta = data;
        this.loadedMeta = true;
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
