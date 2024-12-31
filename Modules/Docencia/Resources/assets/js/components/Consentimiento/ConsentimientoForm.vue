<template>
  <v-dialog
    v-model="dialog"
    width="1200"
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
      <v-card-text ref="form">
        <v-tabs
            v-model="tab"
            align-tabs="center"
            >
            <v-tab>CONSENTIMIENTO</v-tab>
            <v-tab>REVOCATORIA</v-tab>
        </v-tabs>
        <v-tabs-items  v-model="tab">
          <v-tab-item>
            <v-row class="mt-3" :loading="loading">
              <div class="col-sm-3">
                <search-nro-cuenta 
                  :error="form.errors.has('IdAtencion')" 
                  :disabled="false"
                  :errorMessages="form.errors.get('IdAtencion')" 
                  ref="nroCuentaRef" @selected="handleAtencion"
                  @cleared="clear">
                </search-nro-cuenta>
              </div>
              <div class="col-sm-5">
                <v-text-field dense outlined hide-details="auto" 
                  label="Apellidos y Nombres (Pciente)"
                  v-model="form.Paciente"  
                  :error="form.errors.has('Paciente')"
                  :error-messages="form.errors.get('Paciente')">
                </v-text-field>
              </div>
              <div class="col-sm-2">
                <v-text-field dense outlined hide-details="auto" 
                  :label="form.TipoDocIdentidad"
                  v-model="form.NroDocumento" >
                </v-text-field>
              </div>
              <div class="col-sm-2">
                <v-text-field dense outlined readonly hide-details="auto" 
                  label="Edad" 
                  v-model="form.EdadText"
                  :error="form.errors.has('edad')" 
                  :error-messages="form.errors.get('edad')">
                </v-text-field>
              </div>
              <div class="col-4">
                <v-autocomplete dense outlined hide-details="auto" 
                    label="Servicio"
                      v-model="form.IdServicio" 
                      :items="servicios"
                      :error="form.errors.has('IdServicio')"
                      :error-messages="form.errors.get('IdServicio')"></v-autocomplete>
              </div>
              <div class="col-sm-3">
                <v-text-field dense outlined hide-details="auto" 
                  type="date" label="Fecha"
                  v-model="form.Fecha" 
                  :error="form.errors.has('Fecha')"
                  :error-messages="form.errors.get('Fecha')">
                </v-text-field>
              </div>
              <div class="col-sm-2">
                <v-text-field dense outlined hide-details="auto" 
                  type="time" 
                  label="Hora"
                  v-model="form.Hora" 
                  :error="form.errors.has('Hora')"
                  :error-messages="form.errors.get('Hora')">
                </v-text-field>
              </div>

              <div class="col-sm-3">
                <v-select dense outlined hide-details="auto" 
                  label="Representante"
                  :items="meta.tiposRepresentante"
                  @change="changeRepresentante()"
                  v-model="form.TipoRepresentante" 
                  :error="form.errors.has('TipoRepresentante')"
                  :error-messages="form.errors.get('TipoRepresentante')">
                </v-select>
              </div>
              <div class="col-sm-3">
                <v-select dense outlined hide-details="auto" 
                  label="Tipo Doc"
                  :items="meta.tiposDoc"
                  v-model="form.IdTipoDocRepresentante" 
                  :error="form.errors.has('IdTipoDocRepresentante')"
                  :error-messages="form.errors.get('IdTipoDocRepresentante')">
                </v-select>
              </div>
              <div class="col-sm-2">
                <v-text-field dense outlined hide-details="auto" 
                  label="Documento Representante"
                  v-model="form.NroDocRepresentante" 
                  :error="form.errors.has('NroDocRepresentante')"
                  :error-messages="form.errors.get('NroDocRepresentante')">
                </v-text-field>
              </div>
              <div class="col-sm-7">
                <v-text-field dense outlined hide-details="auto" 
                  label="Apellidos y Nombres (Representante)"
                  v-model="form.ApellidosNombreRepresentante" 
                  :error="form.errors.has('ApellidosNombreRepresentante')"
                  :error-messages="form.errors.get('ApellidosNombreRepresentante')">
                </v-text-field>
              </div>

              <div class="col-sm-3">
                <v-switch dense
                  hide-details
                  color="success"
                  class="ml-3"
                  v-model="form.Autorizado"
                  inset
                  label="Autoriza"
                  @change="changeAutorizado()"
                ></v-switch>
              </div>
              <v-col class="col-sm-3 d-flex flex-row justify-space-between align-center"
              >
                <v-checkbox
                  class="custom-checkbox"
                  v-model="form.Video"
                  label="Audio"
                  color="indigo"
                  hide-details
                  :disabled="!form.Autorizado"
                ></v-checkbox>
                <v-checkbox
                  class="custom-checkbox"
                  v-model="form.Audio"
                  label="Vídeo"
                  color="indigo"
                  hide-details
                  :disabled="!form.Autorizado"
                ></v-checkbox>
                <v-checkbox
                  class="custom-checkbox"
                  v-model="form.Foto"
                  label="Foto"
                  color="indigo"
                  hide-details
                  :disabled="!form.Autorizado"
                ></v-checkbox>
              </v-col>

            </v-row>
          </v-tab-item>
          <v-tab-item>
            <v-row>
              sdadss
            </v-row>
          </v-tab-item>
        </v-tabs-items>       
        
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
            :disabled="loadingForm">Guardar</v-btn>
        <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving"
            :disabled="loadingForm">Actualizar</v-btn>
        <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
            :disabled="loadingForm">Eliminar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {

  props:{
    useComponent: { type: Boolean, default: false}
  },
  data() {
    return {
      icon: "mdi-clipboard-check",
      title: "CONSENTIMIENTO",
      apiResource: "/docencia/consentimiento",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      tab: 0,

      form: new Form({
        IdConsentimiento: null,
        Cuenta: null,
        IdAtencion: null,
        IdServicio: null,
        IdPaciente: null,
        Paciente: null,
        IdTipoEdad: null,
        Fecha: null,
        Hora: null,
        Edad: null,
        EdadText: null,
        TipoDocIdentidad:null,
        TipoRepresentante: 1,
        NroDocumento: null,
        IdTipoDocRepresentante: null,
        NroDocRepresentante: null,
        ApellidosNombreRepresentante: null,
        Autorizado: true,
        Video: false,
        Audio: false,
        Foto: false
        
      }),

      meta: {
        tiposRepresentante: [],
        tiposDoc: [],
      },

      representantes:{
        Paciente: {},
        Padre:{},
        Madre:{},
        Representante: {}
      },

      item: null,

      loading: false,
      loadedMeta: false,
      loadedRepresentante: false,
      action: null,
    };
  },

  computed: {
    ...mapState({
          servicios: state => state.repo.maestras.servicios,
    }),


  },
  methods: {
    async open({ action = "create", item = null, IdAtencion=null }) {
      this.form.clear()
      this.form.reset()
      this.dialog = true;
      this.action = action;

      if(action!='create'){
        try{
          this.loading=true;
          this.$nextTick(() => {
                this.$refs.nroCuentaRef.nroCuenta = this.form.Cuenta;
            });
          const itemTemp=  JSON.parse(JSON.stringify(item));
          this.form.fill(itemTemp);
          this.form.Fecha = this.$moment(this.form.Fecha).format('YYYY-MM-DD')
        }catch(error){
          this.toast('error', 'No se pudo recuperar la informacion!!.')
        }finally{
          this.loading=false
        }
      }
      if(IdAtencion){
        this.form.Fecha = this.$moment().format('YYYY-MM-DD')
        this.form.Hora =  this.$moment().format('HH:mm')
        this.$nextTick(() => {
          this.$refs.nroCuentaRef.nroCuenta = IdAtencion 
          this.$refs.nroCuentaRef.buscarCuenta()
        });
      }
      
      if(!this.loadedMeta) await this.getMeta()
      
    },

    handleAtencion(data) {
      this.form.IdAtencion = data.atencion.IdAtencion
      this.form.IdPaciente = data.paciente.IdPaciente
      this.form.Paciente = data.paciente.ApellidosNombres
      this.form.IdTipoEdad = data.paciente.IdTipoEdad
      this.form.Edad = data.paciente.Edad
      this.form.EdadText = data.paciente.Edad+' '+data.paciente.TipoEdad
      this.form.TipoDocIdentidad = data.paciente.tipoDocIdentidad
      this.form.NroDocumento = data.paciente.NroDocumento
      this.form.IdServicio = data.atencion.IdServicioActual

      this.form.IdTipoDocRepresentante =  data.paciente.IdDocIdentidad
      this.form.NroDocRepresentante =  data.paciente.NroDocumento
      this.form.ApellidosNombreRepresentante = data.paciente.ApellidosNombres
      
    },

    clear(){

    },


    close() {
      this.action = null;
      this.item = null;
      this.dialog = false;
      
    }, 

    async onSubmit() {
      try {
        this.saving = true;
        this.form.clear();
        const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
        const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdConsentimiento}`
        const {data} = await this.form.submit(method, url)

        if (this.action == "create") {
          this.$toast("success", "Consentimiento Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          this.$toast("success", "Consentimiento Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Consentimiento Eliminado!");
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
      this.action = null
      this.item = null
      this.dialog = false
    },
    
    async getMeta() {
      try {
        this.loadingMeta = true
        const params = {
          service: 'getMetaConsentimientoForm',
        }
        const {data} = await axios.get(`/docencia/common`, {params})
        this.meta = data
        this.loadedMeta = true
      } catch (error) {
        console.error(error.message)
        this.$toast('error', 'Error al obtener los datos meta')
      } finally {
        this.loadingMeta = false
      }
    },

    changeAutorizado(){
      if (!this.form.Autorizado) {
        this.form.Audio = false
        this.form.Video = false
        this.form.Foto = false
      }
    },

    clearRepresentante(){
      this.form.IdTipoDocRepresentante = null
      this.form.NroDocRepresentante =  null
      this.form.ApellidosNombreRepresentante = null
    },
    
    representanteFill(data){
      this.form.IdTipoDocRepresentante = data.IdTipoDocRepresentante
      this.form.NroDocRepresentante =  data.NroDocRepresentante
      this.form.ApellidosNombreRepresentante = data.ApellidosNombreRepresentante
    },

    async changeRepresentante(){
      this.clearRepresentante()
      if(!this.loadedRepresentante) await this.buscarRepresentante() 
      if(this.form.TipoRepresentante == 1) this.representanteFill(this.representantes.Paciente)
      if(this.form.TipoRepresentante == 2) this.representanteFill(this.representantes.Padre)
      if(this.form.TipoRepresentante == 3) this.representanteFill(this.representantes.Madre)
      if(this.form.TipoRepresentante == 4) this.representanteFill(this.representantes.Representante)
    },

    async buscarRepresentante(){
      try {
        this.loadingMeta = true
        const params = {
          IdPaciente: this.form.IdPaciente,
        }
        const {data} = await axios.get(`/docencia/representante-paciente`, {params})
        this.representantes = data.data
        
        this.loadedRepresentante = true
      } catch (error) {
        console.error(error.message)
        this.$toast('error', 'Error al obtener los datos meta')
      } finally {
        this.loadingMeta = false
      }
    }
    

  },
};
</script>

<style scoped>
  .custom-checkbox {
    margin-bottom: 0 !important;
  }
  .custom-checkbox >>> .v-label {
    margin-bottom: 0 !important;
  }
</style>
