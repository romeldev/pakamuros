<template>
    <v-dialog
      v-model="dialog"
      width="900"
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
            <v-col cols="4" class="p-0 pl-2">
                <fieldset class="border pl-2 mt-4">
                    <legend class="w-auto">
                        <!--label class="text-subtitle-2"></label-->
                    </legend>
                        <div class="d-block">
                            <v-select dense outlined
                            clearable
                            :items="tipoFinanciador"
                            @change="devuelveCodigoFinanciador($event)"
                            type="search"
                            label="Motivo"
                            placeholder="Tipo Financiador"
                            v-model="form.idTipoFinanciador"
                            hide-details
                            :disabled="readonly"
                            :error="form.errors.has('idTipoFinanciador')"
                            :error-messages="form.errors.get('idTipoFinanciador')"
                            ></v-select> 
                        </div>
                        
                    
                </fieldset>
            </v-col>
            <v-col cols="8 p-0 pl-2">
                <fieldset class="border pl-2">
                    <legend class="w-auto">
                        <label class="text-subtitle-2">Filtros</label>
                    </legend>
                    <v-row class="row-2">
                        <v-col class="d-flex pt-1 pb-0" cols="12" md="3"> 
                            <v-text-field
                                v-model="form.IdFuenteFinanciamiento"
                                type="number"
                                label="HC"
                                hide-details="auto"
                                :error="form.errors.has('hc')"
                                :error-messages="form.errors.get('hc')"
                                dense
                                :readonly="action !='create'"
                                outlined 
                            >
                            </v-text-field>            
                        </v-col>
                        <v-col class="d-flex pb-0 pt-1" cols="12" md="6">
                            <v-radio-group v-model="row" row>
                                <v-radio
                                    label="Por HC"
                                    value="radio-1"
                                ></v-radio>
                                <v-radio
                                    label="Por Servicio"
                                    value="radio-2"
                                ></v-radio>
                            </v-radio-group>
                        </v-col>
                        <v-col class="d-flex pt-1 pb-0" cols="12" md="2"> 
                            <v-btn
                                color="primary"
                                @click="onSubmit()"
                                :loading="saving"
                                :disabled="loadingForm"
                                >Buscar
                            </v-btn>            
                        </v-col>
                    </v-row>
                    <!-- filtroddd -->
                    <v-row class="row-2">
                        <v-col class="d-flex pt-1 pt-0" cols="12" md="7"> 
                            <v-select dense outlined
                                clearable
                                :items="tipoFinanciador"
                                @change="devuelveCodigoFinanciador($event)"
                                type="search"
                                label="Motivo"
                                placeholder="Servicio"
                                v-model="form.idTipoFinanciador"
                                hide-details
                                :disabled="readonly"
                                :error="form.errors.has('idTipoFinanciador')"
                                :error-messages="form.errors.get('idTipoFinanciador')"
                            ></v-select>           
                        </v-col>
                        <v-col class="d-flex pb-0 pt-0" cols="12" md="5">
                            <v-select dense outlined
                                clearable
                                :items="tipoFinanciador"
                                @change="devuelveCodigoFinanciador($event)"
                                type="search"
                                label="Motivo"
                                placeholder="Turno"
                                v-model="form.idTipoFinanciador"
                                hide-details
                                :disabled="readonly"
                                :error="form.errors.has('idTipoFinanciador')"
                                :error-messages="form.errors.get('idTipoFinanciador')"
                            ></v-select> 
                        </v-col>
                    </v-row>
                    <!-- ccccccc -->
                    <v-row>
                        <v-col class="d-flex pt-1 pt-0" cols="12" md="7"> 
                            <v-select dense outlined
                                clearable
                                :items="tipoFinanciador"
                                @change="devuelveCodigoFinanciador($event)"
                                type="search"
                                label="Motivo"
                                placeholder="Servicio"
                                v-model="form.idTipoFinanciador"
                                hide-details
                                :disabled="readonly"
                                :error="form.errors.has('idTipoFinanciador')"
                                :error-messages="form.errors.get('idTipoFinanciador')"
                            ></v-select>           
                        </v-col>
                        <v-col class="d-flex pb-0 pt-0" cols="12" md="5">
                            <v-select dense outlined
                                clearable
                                :items="tipoFinanciador"
                                @change="devuelveCodigoFinanciador($event)"
                                type="search"
                                label="Motivo"
                                placeholder="Turno"
                                v-model="form.idTipoFinanciador"
                                hide-details
                                :disabled="readonly"
                                :error="form.errors.has('idTipoFinanciador')"
                                :error-messages="form.errors.get('idTipoFinanciador')"
                            ></v-select> 
                        </v-col>
                    </v-row>
                </fieldset>
            </v-col>
          </v-row>
          <!--v-row>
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
          </v-row-->
          <!-- TARIFARIO  -->
          <!--v-col cols="12" class="px-0 py-1">
            <v-card outlined>
              <v-card-subtitle>TARIFARIO</v-card-subtitle>
              <v-card-text>
                <v-row>
                  <v-col class="d-flex pb-0"  cols="12" md="9">
                    <v-autocomplete dense outlined
                          label="Area Tramita Seguro (Reembolso)"
                          clearable
                          :items="meta.tipoFinanciamiento"
                          v-model="tarifa"
                          :disabled="readonly"
                          :error="form.errors.has('idAreaTramitaSeguros')"
                          :error-messages=" msgAlert.tarifario ? msgAlert.tarifario : form.errors.get('idAreaTramitaSeguros')"
                      ></v-autocomplete>   
                  </v-col >
                  <v-col class="d-flex pb-0" cols="12" md="3">
                    <v-btn small
                      @click="addTarifas()"
                      :disabled="readonly"
                      color="indigo"
                      dark
                    >
                    + Agregar 
                    </v-btn>
                  </v-col>
                </v-row>
                <v-row>
                  <v-col class="d-flex pt-0" cols="12" md="12">
                    <v-simple-table dense :loading="loading">
                      <template v-slot:default>
                        <thead>
                          <tr>
                            <th class="text-left">
                              ID
                            </th>
                            <th class="text-left">
                              PRODUCTO / PLAN
                            </th>
                            <th></th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr v-for="(t, index) in form.tarifas" :key="index">
                            <td>{{t.value}}</td>
                            <td>{{t.text }}</td>
                            <td><v-btn small
                                  @click="eliminarTarifa(t.value)"
                                  :disabled="readonly"
                                  color="red"
                                  dark
                                >
                                X
                                </v-btn>
                            </td>
                          </tr>
                        </tbody>
                      </template>
                    </v-simple-table>
                  </v-col>
                </v-row>
              </v-card-text>
            </v-card>
          </v-col-->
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
        apiResource: '/common/fuente-financiamiento',
        icon: "mdi-clipboard-check",
        title: "Registro - Movimiento Historia Clínica",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,   
        newTarifa: [],
        msgAlert: {
          ruc: null,
          tarifario: null
        },
        form: new Form({
          nroHistoria: null,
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
          tarifas: [],
          modificaTarifario: false,    
        }),
        meta: {
          
          areaTramitaSeguro: [],
          utilizadoEn: [],
          areaTramitaSeguro: [],
          tipoFinanciamiento: [],
        },
        tipoFinanciador: [],       
        tipoConcepto:[],
  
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
  
      readonlyCodigo(){
        return this.form.idTipoFinanciador == 2 ? false: true; 
      }
    },
    methods: {
      async open({ action = "create", item = null, meta=null }) {
        this.form.clear();
        this.form.reset();
        this.dialog = true;
        this.action = action;
        this.tipoFinanciador = meta.tipoFinanciador;
        this.tipoConcepto = meta.tipoConcepto;
        this.msgAlert.ruc = null;
        this.msgAlert.tarifario = null;
        
        if(!this.loadedMeta) await this.getMeta()
  
        
        if(action!='create'){
            try{                    
                this.loading=true;
                const itemTemp=  JSON.parse(JSON.stringify(item));
                this.form.fill(itemTemp);
                // formato para vizualizar las tarifas
                this.newTarifa = item.tarifas.map(element => {
                  const tarifaData  = this.meta.tipoFinanciamiento.find(e => e.value == element.idTipoFinanciamiento);
                    return {
                        "value": tarifaData.value,
                        "text": tarifaData.text
                    };
                });
                this.form.tarifas = this.newTarifa;
                // fin formato para tarifas
                
            }catch(error){
                this.toast('error', 'No se pudo recuperar la informacion!!.')
            }finally{
                this.loading=false
            }
        }
      },
      devuelveCodigoFinanciador($event){
        if ($event) {
          const financiador = this.tipoFinanciador.find((element) => element.value ==  $event);
          this.form.codigo = financiador.codigo;
        }else{
          this.form.codigo = null;
        }
  
      },
      addTarifas(){
        if (this.tarifa) {
          // verifico que el registro no exista
          const existe      = this.form.tarifas.findIndex(x => x.value==this.tarifa)
          if (existe>=0) {
            this.$toast("info", "Tarifa ya registrada")
            return
          }
          // si no exite agrego a tarifas
          const tarifaData  = this.meta.tipoFinanciamiento.find(element => element.value == this.tarifa)
          this.form.tarifas.push(tarifaData)
          this.form.modificaTarifario = true
          this.tarifa = null
          this.msgAlert.ruc = null
          this.msgAlert.tarifario = null
        }
        
      },
      validarRuc : (ruc) =>{
        //11 dígitos y empieza en 10,15,16,17 o 20
        if (!(ruc >= 1e10 && ruc < 11e9
          || ruc >= 15e9 && ruc < 18e9
          || ruc >= 2e10 && ruc < 21e9))
          return false;
        
        for (var suma = -(ruc%10<2), i = 0; i<11; i++, ruc = ruc/10|0)
        suma += (ruc % 10) * (i % 7 + (i/7|0) + 1);
        return suma % 11 === 0;
  
      },
      eliminarTarifa(id){
        const index = this.form.tarifas.findIndex(x => x.value==id)
        this.form.tarifas.splice(index, 1)
        this.form.modificaTarifario = true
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
          //validar formato de ruc
          if(this.form.idTipoFinanciador == 2){
            const esvalido = this.validarRuc(this.form.codigo);
            if (!esvalido) {
              this.msgAlert.ruc = 'Formato de ruc inválido';
              this.$toast("info", "Formato de ruc inválido");
              return
            }
  
          }
          //valido si existe tarifario
          if (this.form.tarifas.length == 0) {
            this.msgAlert.tarifario = 'Debe registrar al menos un tarifario';
            this.$toast("info", "Debe registrar al menos un tarifario");
            return;
          }
          this.saving = true;
          this.form.clear();
          this.msgRuc == null;
          const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
          const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdFuenteFinanciamiento}`
          const {data} = await this.form.submit(method, url)
  
          if (this.action == "create") {
            this.$toast("success", "Fuente de financieamiento Registrado!");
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
  
  <style scoped>
  .row-2 {
    height: 48px;
  }
  </style>
  