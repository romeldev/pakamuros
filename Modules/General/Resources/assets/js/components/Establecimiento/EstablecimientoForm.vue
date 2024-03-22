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
        <v-card-text>
          <br />
        
          <v-row>
            <!-- Nombre -->
            <v-col cols="12" md="8">
              <v-text-field
                dense
                outlined
                type="text"
                :label="'Nombre'"
                v-model="form.Nombre"
                hide-details="auto"
                :error="form.errors.has('Nombre')"
                :error-messages="form.errors.get('Nombre')"
                
              ></v-text-field>
            </v-col>
            <!-- Codigo -->
            <v-col cols="12" md="4">
              <v-text-field
                dense
                :readonly="action !='create'"
                outlined
                type="text"
                :label="'Codigo'"
                v-model="form.Codigo"
                hide-details="auto"
                :error="form.errors.has('Codigo')"
                :error-messages="form.errors.get('Codigo')"
              ></v-text-field>
            </v-col>
            <v-col cols="12" md="4">
              <v-text-field
                dense
                outlined
                type="text"
                :label="'Dirección'"
                v-model="form.Dirección"
                hide-details="auto"
                :error="form.errors.has('Dirección')"
                :error-messages="form.errors.get('Dirección')"
              ></v-text-field>
            </v-col>

            <v-col cols="12">
              <v-card outlined>
                  <v-card-subtitle class="d-flex py-2">
                      ELIJA EL DEPARTAMENTO
                  </v-card-subtitle>
                  <v-divider class="my-0"></v-divider>
                  <v-card-text>
                      <v-row>
                       <!-- DEPARTAMENTO -->
                       <v-row>
                        <v-col  cols="12" md="6">
                          <v-select
                            :loading="loadingMeta"
                            :items="meta.departamentos"
                             v-model="form.IdDepartamento"
                            hide-details="auto"
                            :error="form.errors.has('IdDepartamento')"
                            :error-messages="form.errors.get('IdDepartamento')"
                            label="Departamentos"
                            dense
                            outlined
                            @change="fndepartamento"
                          >
                          </v-select>
                        </v-col>
                      </v-row> 

                      </v-row>
                  </v-card-text>
              </v-card>
          </v-col> 

          <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    ELIJA LA PROVINCIA
                </v-card-subtitle>
                <v-divider class="my-0"></v-divider>
                <v-card-text>
                    <v-row>
                         <!-- PROVINCIAS -->
                         <v-row>
                          <v-col cols="12" md="6">
                            <v-select
                              :loading="loadingMeta"
                              :items="meta.provincias"
                               v-model="form.IdProvincia"
                              hide-details="auto"
                              :error="form.errors.has('IdProvincia')"
                              :error-messages="form.errors.get('IdProvincia')"
                              label="Provincias"
                              item-text="Nombre"
                              item-value="IdProvincia"
                              dense
                              outlined
                              @change="fnprovincia"
                            >
                            </v-select>
                          </v-col>
                        </v-row> 
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>            
        <v-col cols="12">
          <v-card outlined>
              <v-card-subtitle class="d-flex py-2">
                  ELIJA EL DISTRITO
              </v-card-subtitle>
              <v-divider class="my-0"></v-divider>
              <v-card-text>
                  <v-row>
                       <!-- DISTRITOS -->
                       <v-row>
                        <v-col  cols="12" md="6">
                          <v-select
                            :loading="loadingMeta"
                            :items="meta.distritos"
                             v-model="form.IdDistrito"
                            hide-details="auto"
                            :error="form.errors.has('IdDistrito')"
                            :error-messages="form.errors.get('IdDistrito')"
                            label="Distritos"
                            item-text="Nombre"
                            item-value="IdDistrito"
                            dense
                            outlined
                          >
                          </v-select>
                        </v-col>
                      </v-row> 
                  </v-row>
              </v-card-text>
          </v-card>
      </v-col>            

            <!-- <v-col cols="12" md="4">
              <v-text-field
                dense
                outlined
                type="text"
                :label="'Estado'"
                v-model="form.Estado"
                hide-details="auto"
                :error="form.errors.has('Estado')"
                :error-messages="form.errors.get('Estado')"
              ></v-text-field>
            </v-col> -->

            <v-col cols="12" sm="6">
              <v-checkbox dense
                  class="custom-checkbox"
                  label="HABILITAR"
                  v-model="form.Estado"
                  hide-details="auto"
                  :error="form.errors.has('Estado')"
                  :error-messages="form.errors.get('Estado')"
              ></v-checkbox>
          </v-col>
            
          </v-row>
          <v-row>
          </v-row>       
          <v-row>
            <v-col class="d-flex" cols="12" md="12">
              <v-select
                :loading="loadingMeta"
                :items="meta.tipoEstablecimiento"
                 v-model="form.IdTipo"
                hide-details="auto"
                :error="form.errors.has('IdTipo')"
                :error-messages="form.errors.get('IdTipo')"
                label="Tipo Establecimiento"
                dense
                outlined
              >
              </v-select>
            </v-col>
          </v-row> 

          <!--Tipo Subsector -->
           <v-row>
            <v-col class="d-flex" cols="12" md="12">
              <v-select
                :loading="loadingMeta"
                :items="meta.tipoSubsectorOptions"
                 v-model="form.IdTipoSubsector"
                hide-details="auto"
                :error="form.errors.has('IdTipoSubsector')"
                :error-messages="form.errors.get('IdTipoSubsector')"
                label="Tipo Subsector"
                dense
                outlined
              >
              </v-select>
            </v-col>
          </v-row> 

          <v-row>
            <v-col class="d-flex" cols="12" md="12">
              <v-select
                :loading="loadingMeta"
                :items="['MINSA', 'OTROS']"
                 v-model="form.Tipo"
                hide-details="auto"
                :error="form.errors.has('Tipo')"
                :error-messages="form.errors.get('Tipo')"
                label="Tipo"
                dense
                outlined
              >
              </v-select>
            </v-col>
          </v-row> 

       
        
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
        icon: "mdi-clipboard-check",
        title: "Gestión - Establecimientos",
        dialog: false,
        saving: false,
        loading: false,
        loadingForm: false,     
        form: new Form({
          IdEstablecimiento: null,
          Codigo: null,
          Nombre: null,
          IdDepartamento: null,
          IdProvincia: null,
          IdDistrito: null,
          IdTipoSubsector: null,
          IdTipo: null,
          CodigoInstitucion: null,
          CodigoClasificación: null,
          codigoTipo: null,
          CódigoDISA: null,
          Dirección: null,
          Cnorte: null,
          Ceste: null,
          Cota: null,
          CodigoTipoCat: null,
          Estado: 0,
          CodigoRed: null,
          CodigoMicrorred: null,
          Telefono: null,
          Horario: null,
          Tipo: null
        }),
        meta: {
          //TipoSubsector: [],
          tipoSubsectorOptions:[],
          tipoEstablecimiento:[],
          distritos:[],
          provincias:[],
          departamentos:[],
        },
        loadingMeta: false,
        loadedMeta: false,
        action: null,
        provincias_new:[],
        distritos_new:[]
      };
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
                      // console.log(itemTemp);
                      this.form.fill(itemTemp);

                      this.form.IdDepartamento = itemTemp.distrito.provincia.departamento.IdDepartamento
                      this.form.IdProvincia = itemTemp.distrito.provincia.IdProvincia
                      this.form.IdDistrito = itemTemp.distrito.IdDistrito
                      this.form.Nombre = itemTemp.Nombre
                      this.form.Codigo = itemTemp.Codigo
                      this.form.IdTipo = itemTemp.IdTipo
                      this.form.IdTipoSubsector = itemTemp.IdTipoSubsector
            
                      //console.log(this.form);
                  }catch(error){
                      this.toast('error', 'No se pudo recuperar la informacion de turnos.')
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
  
      async onSubmit() {
        try {
          this.saving = true;
          this.form.clear();
  
          const method =
            this.action == "edit"
              ? "PUT"
              : this.action == "delete"
              ? "DELETE"
              : "POST";
          const url =
            method == "POST"
              ? `/common/establecimientos`
              : `/common/establecimientos/${this.form.IdEstablecimiento}`;
          const { data } = await this.form.submit(method, url);
  
          // return
  
          if (this.action == "create") {
            this.$toast("success", "Establecimiento Registrado!");
            this.$emit("submited", {
              action: this.action,
              item: data.data,
              index: this.index,
            });
          } else if (this.action == "edit") {
            this.$toast("success", "Establecimiento Actualizado!");
            this.$emit("submited", {
              action: this.action,
              item: data.data,
              index: this.index,
            });
          } else if (this.action == "delete") {
            this.$toast("info", "Establecimiento Eliminado!");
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
              // this.action = null
              // this.item = null
              // this.index = null
              this.dialog = false

          },
   
      async getMeta() {
        try {
          this.loadingMeta = true;
          const params = {service: "getMetaSelectForm" };
          const { data } = await this.form.get("/common", { params });
          // this.meta = data;
          console.log(data);
          if (data.tipoEstablecimiento.length > 0) {
            data.tipoEstablecimiento.forEach(element => {
              this.meta.tipoEstablecimiento.push({
                'text': element.text,
                'value': element.value
              })
            });
          }

          if (data.tipoSubsectorOptions.length > 0) {
            data.tipoSubsectorOptions.forEach(element => {
              this.meta.tipoSubsectorOptions.push({
                'text': element.text,
                'value': element.value
              })
            });
          }
          
          if (data.departamentos.length > 0) {
            data.departamentos.forEach(element => {
              this.meta.departamentos.push({
                'text': element.text,
                'value': element.value
              })
            });
          }
          this.fndepartamento();
          this.fnprovincia();
          
        // this.meta = data.data
          this.loadedMeta = true;
        } catch (error) {
          this.$toast("error", error.message);
        } finally {
          this.loadingMeta = false;
        }
      },
     

      async fndepartamento() {
          let departamentoId = this.form.IdDepartamento
          
          const params = {service: "getIdProvincia", departamentoId};
          const { data } = await this.form.get("/common", { params });
          console.log(data);
          this.meta.provincias = data;
      },

      async fnprovincia(){
            let provinciaId = this.form.IdProvincia
            const params = {service: "getIdDistrito", provinciaId};
            const { data } = await this.form.get("/common", { params });
            this.meta.distritos = data;
      },

      //banckend
      //$distrito = select * from distrito where idditrito = 10104
      // $distrito->idprovincia

      //$provincia = select * from provincia where idprovincia = $distrito->idprovincia
      // $provincia->iddepartamento

      //$departamento = select * from departamento where iddepartamento = $provincia->iddepartamento
      // $departamento->iddepartamento  = 1


  
    }
  };
  </script>
  
  <style>
  </style>
  