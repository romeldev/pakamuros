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
              v-model="form.IdPuntoCarga"
              type="number"
              label="ID"
              hide-details="auto"
              :error="form.errors.has('IdPuntoCarga')"
              :error-messages="form.errors.get('IdPuntoCarga')"
              dense
              :readonly="action !='create'"
              outlined 
            >
            </v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col class="d-flex" cols="12" md="12">        
            <v-text-field
            v-model="form.Descripcion"
              label="Descripción"
              :error="form.errors.has('Descripcion')"
              :error-messages="form.errors.get('Descripcion')"
              hide-details="auto"
              dense
              outlined 
              :readonly="readonly1"
            >
            </v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col class="d-flex" cols="12" md="12">        
            <v-text-field
              label="Tipo punto"
              hide-details="auto"
              dense
              outlined
              maxlength="1"
              v-model="form.TipoPunto"
              :readonly="readonly1"
            >
            </v-text-field>
          </v-col>
        </v-row>
        <v-row>
          <v-col class="d-flex" cols="12" md="12">        
            <v-select dense outlined
              clearable
              :items="meta.upsOptions"
              type="search"
              placeholder="Ups"
              v-model="form.IdUPS"
              hide-details
              :readonly="readonly1"
            ></v-select>
          </v-col>
        </v-row>
        <v-row>
          <v-col class="d-flex" cols="12" md="12">
            <v-autocomplete
              class="pt-2"
              label="Servicio"
              dense
              clearable
              :items="meta.servicioOptions"
              placeholder="Servicio"
              v-model="form.idServicio"
              :readonly="readonly1"
            ></v-autocomplete>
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
      apiResource: '/common/punto-carga',
      icon: "mdi-clipboard-check",
      title: "Registro - Punto Carga",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,   

      form: new Form({
        IdPuntoCarga: null,
        Descripcion: null,
        IdUPS: null,
        idServicio: null,  
        TipoPunto: null,
        NombreUps: null, //aux
        NombreServicio: null, // aux      
      }),
      meta: {
        servicioOptions: [],       
        upsOptions:[],
      },
      loadingMeta: false,
      loadedMeta: false,
      action: null,
      rules: [
        value => !!value || 'Required.',
        value => (value && value.length >= 3) || 'Min 3 characters',
      ],    
    };
  },
  computed: {
    readonly1(){
      if (this.action == "create") {
        return false;
      }else {
        return this.action == "edit" ? false : true;
      }
    }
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
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdPuntoCarga}`
        const {data} = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Punto de carga Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          if (data.data.IdUPS) {
            const ups = this.meta.upsOptions.find((element) => element.value == data.data.IdUPS);
            data.data['NombreUps'] = ups.text;
          }
          if (data.data.idServicio) {
            const servicio = this.meta.servicioOptions.find((element) => element.value ==  data.data.idServicio);
            data.data['NombreServicio'] = servicio.text;
          }
          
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
        const params = {service: "getMetaPuntoCargaForm"};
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
