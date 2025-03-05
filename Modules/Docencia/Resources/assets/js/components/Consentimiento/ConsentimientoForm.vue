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
            <v-tab>REGISTRO</v-tab>
            <v-tab v-if="(action=='show' || action=='revocar') && form.IdTipoConsentimiento == ID_DOCENCIA">REVOCATORIA</v-tab>
        </v-tabs>
        <v-tabs-items  v-model="tab">
          <v-tab-item>
            <v-row class="mt-3">
              <div class="col-12">
                <v-autocomplete dense outlined hide-details="auto" 
                  label="Tipo Consentimiento"
                  v-model="form.IdTipoConsentimiento"
                  :readonly="disabled" 
                  :items="meta.tiposConsentimiento"
                  :error="form.errors.has('IdTipoConsentimiento')"
                  :error-messages="form.errors.get('IdTipoConsentimiento')">
                </v-autocomplete>
              </div>
              <div class="col-sm-3">
                <search-nro-cuenta 
                  :error="form.errors.has('Cuenta')" 
                  :readonly="disabled"
                  :errorMessages="form.errors.get('Cuenta')" 
                  ref="nroCuentaRef" @selected="handleAtencion"
                  @cleared="clear">
                </search-nro-cuenta>
              </div>
              <div class="col-sm-5">
                <v-text-field dense outlined hide-details="auto" 
                  label="Apellidos y Nombres (Pciente)"
                  v-model="form.Paciente"
                  :readonly="disabled"  
                  :error="form.errors.has('Paciente')"
                  :error-messages="form.errors.get('Paciente')">
                </v-text-field>
              </div>
              <div class="col-sm-2">
                <v-text-field dense outlined hide-details="auto" 
                  :label="form.TipoDocIdentidad"
                  v-model="form.NroDocumento"
                  :readonly="disabled"  
                  :error="form.errors.has('NroDocumento')"
                  :error-messages="form.errors.get('NroDocumento')">
                  >
                </v-text-field>
              </div>
              <div class="col-sm-2">
                <v-text-field dense outlined readonly hide-details="auto" 
                  label="Edad" 
                  v-model="form.EdadText"
                  :readonly="disabled"
                  :error="form.errors.has('edad')" 
                  :error-messages="form.errors.get('edad')">
                </v-text-field>
              </div>
              <div class="col-4">
                <v-autocomplete dense outlined hide-details="auto" 
                  label="Servicio"
                  v-model="form.IdServicio"
                  :readonly="disabled" 
                  :items="servicios"
                  :error="form.errors.has('IdServicio')"
                  :error-messages="form.errors.get('IdServicio')">
                </v-autocomplete>
              </div>
              <div class="col-sm-3">
                <v-text-field dense outlined hide-details="auto" 
                  type="date" label="Fecha"
                  v-model="form.Fecha"
                  :readonly="disabled" 
                  :error="form.errors.has('Fecha')"
                  :error-messages="form.errors.get('Fecha')">
                </v-text-field>
              </div>
              <div class="col-sm-2">
                <v-text-field dense outlined hide-details="auto" 
                  type="time" 
                  label="Hora"
                  v-model="form.Hora"
                  :readonly="disabled" 
                  :error="form.errors.has('Hora')"
                  :error-messages="form.errors.get('Hora')">
                </v-text-field>
              </div>

              <div class="col-sm-3">
                <v-select dense outlined hide-details="auto" 
                  label="Representante"
                  :items="_tiposRepresentante"
                  @change="changeRepresentante()"
                  v-model="form.TipoRepresentante"
                  :readonly="disabled" 
                  :error="form.errors.has('TipoRepresentante')"
                  :error-messages="form.errors.get('TipoRepresentante')">
                </v-select>
              </div>
              <div class="col-sm-3">
                <v-select dense outlined hide-details="auto" 
                  label="Tipo Doc"
                  :items="meta.tiposDoc"
                  v-model="form.IdTipoDocRepresentante"
                  :readonly="true" 
                  :error="form.errors.has('IdTipoDocRepresentante')"
                  :error-messages="form.errors.get('IdTipoDocRepresentante')">
                </v-select>
              </div>
              <div class="col-sm-2">
                <v-text-field dense outlined hide-details="auto" 
                  label="Documento Representante"
                  v-model="form.NroDocRepresentante"
                  :readonly="true" 
                  :error="form.errors.has('NroDocRepresentante')"
                  :error-messages="form.errors.get('NroDocRepresentante')">
                </v-text-field>
              </div>
              <div class="col-sm-7">
                <v-text-field dense outlined hide-details="auto" 
                  label="Apellidos y Nombres (Representante)"
                  v-model="form.ApellidosNombreRepresentante"
                  :readonly="true" 
                  :error="form.errors.has('ApellidosNombreRepresentante')"
                  :error-messages="form.errors.get('ApellidosNombreRepresentante')">
                </v-text-field>
              </div>
              <template v-if="form.IdTipoConsentimiento == ID_DOCENCIA">

                <div class="col-sm-3">
                  <v-switch dense
                    hide-details
                    color="success"
                    class="ml-3"
                    v-model="form.Autorizado"
                    :readonly="disabled"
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
                    :readonly="!form.Autorizado || disabled"
                  ></v-checkbox>
                  <v-checkbox
                    class="custom-checkbox"
                    v-model="form.Audio"
                    label="Vídeo"
                    color="indigo"
                    hide-details
                    :readonly="!form.Autorizado || disabled"
                  ></v-checkbox>
                  <v-checkbox
                    class="custom-checkbox"
                    v-model="form.Foto"
                    label="Foto"
                    color="indigo"
                    hide-details
                    :readonly="!form.Autorizado || disabled"
                  ></v-checkbox>
                </v-col>

              </template>
              

            </v-row>
          </v-tab-item>
          <v-tab-item>
            <v-row class="mt-3">
              <div class="col-sm-4">
                <v-select dense outlined hide-details="auto" 
                  label="Representante"
                  :readonly="action != 'revocar'"
                  :items="_tiposRepresentante"
                  @change="changeRepresentante('Rev')"
                  v-model="form.TipoRepresentanteRev" 
                  :error="form.errors.has('TipoRepresentanteRev')"
                  :error-messages="form.errors.get('TipoRepresentanteRev')">
                </v-select>
              </div>
              <div class="col-sm-4">
                <v-select dense outlined hide-details="auto" 
                  label="Tipo Doc"
                  :items="meta.tiposDoc"
                  :readonly="true"
                  v-model="form.IdTipoDocRepresentanteRev" 
                  :error="form.errors.has('IdTipoDocRepresentanteRev')"
                  :error-messages="form.errors.get('IdTipoDocRepresentanteRev')">
                </v-select>
              </div>
              <div class="col-sm-4">
                <v-text-field dense outlined hide-details="auto" 
                  label="Documento Representante"
                  v-model="form.NroDocRepresentanteRev"
                  :readonly="true"
                  :error="form.errors.has('NroDocRepresentanteRev')"
                  :error-messages="form.errors.get('NroDocRepresentanteRev')">
                </v-text-field>
              </div>
              <div class="col-sm-12">
                <v-text-field dense outlined hide-details="auto" 
                  label="Apellidos y Nombres (Representante)"
                  v-model="form.ApellidosNombreRepresentanteRev"
                  :readonly="true"
                  :error="form.errors.has('ApellidosNombreRepresentanteRev')"
                  :error-messages="form.errors.get('ApellidosNombreRepresentanteRev')">
                </v-text-field>
              </div>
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
        <v-btn color="success" @click="revocarConsentimiento()" v-if="action == 'revocar'" :loading="saving"
        :disabled="loadingForm">Revocar</v-btn>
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
      title: "REGISTRAR CONSENTIMIENTO",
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
        Foto: false,
        FechaNacimiento: null,
        IdTipoConsentimiento: null,

        //revocar
        TipoRepresentanteRev: 1,
        IdTipoDocRepresentanteRev: null,
        NroDocRepresentanteRev: null,
        ApellidosNombreRepresentanteRev: null,
        
      }),

      meta: {
        tiposRepresentante: [],
        tiposDoc: [],
        tiposConsentimiento: []
      },

      representantes:{
        Paciente: {},
        Padre:{},
        Madre:{},
        Representante: {}
      },

      item: null,

      loadedMeta: false,
      loadedRepresentante: false,
      action: null,

      ID_DOCENCIA: 1,
    };
  },

  computed: {

    ...mapState({
          servicios: state => state.repo.maestras.servicios,
    }),

    disabled(){
      return ['show','delete','revocar'].includes(this.action)
    },

    esMayorDeEdad(){
      const hoy = new Date();
      const nacimiento = new Date(this.form.FechaNacimiento);

      let edad = hoy.getFullYear() - nacimiento.getFullYear();
      const mes = hoy.getMonth() - nacimiento.getMonth();
      const dia = hoy.getDate() - nacimiento.getDate();

      // Si no ha llegado al cumpleaños de este año
      if (mes < 0 || (mes === 0 && dia < 0)) {
          edad--;
      }

      return edad >= 18;
    },

    _tiposRepresentante(){
      if(!this.esMayorDeEdad) return this.meta.tiposRepresentante.filter(rep => rep.value !== 1)
      else return this.meta.tiposRepresentante
    },

  },
  methods: {
    async open({ action = "create", item = null, Cuenta=null, IdTipoConsentimiento=null }) {
      this.form.clear()
      this.form.reset()
      this.dialog = true
      this.action = action

      this.$nextTick(() => {
        if(this.$refs.nroCuentaRef) this.$refs.nroCuentaRef.nroCuenta = null 
      });
      this.form.Fecha = this.$moment().format('YYYY-MM-DD')
      this.form.Hora =  this.$moment().format('HH:mm')
      this.form.IdTipoConsentimiento = IdTipoConsentimiento ?? this.ID_DOCENCIA
      
      if(action!='create'){
        try{
          this.loading=true
          this.tab = 0
          const itemTemp=  JSON.parse(JSON.stringify(item))
          this.form.fill(itemTemp);
          this.form.Fecha = this.$moment(this.form.Fecha).format('YYYY-MM-DD')
          this.$nextTick(() => {
            if(this.$refs.nroCuentaRef) this.$refs.nroCuentaRef.nroCuenta = this.form.Cuenta 
          });
            
        }catch(error){
          this.toast('error', 'No se pudo recuperar la informacion!!.')
        }finally{
          this.loading=false
        }
      }
      if(this.action == 'revocar'){
        this.tab = 1
        if( this.esMayorDeEdad) this.form.TipoRepresentanteRev = 1 //paciente
        else this.form.TipoRepresentanteRev = 3 // madre
        this.changeRepresentante('Rev')
      }
      
      if(Cuenta){
        this.$nextTick(() => {
          this.$refs.nroCuentaRef.nroCuenta = Cuenta 
          this.$refs.nroCuentaRef.buscarCuenta()
        });
      }
      
      if(!this.loadedMeta) await this.getMeta()
      
    },

    async handleAtencion(data) {
      this.form.Cuenta = data.atencion.IdCuentaAtencion
      this.form.IdAtencion = data.atencion.IdAtencion
      this.form.IdPaciente = data.paciente.IdPaciente
      this.form.Paciente = data.paciente.ApellidosNombres
      this.form.IdTipoEdad = data.paciente.IdTipoEdad
      this.form.Edad = data.paciente.Edad
      this.form.EdadText = data.paciente.Edad+' '+data.paciente.TipoEdad
      this.form.TipoDocIdentidad = data.paciente.tipoDocIdentidad
      this.form.NroDocumento = data.paciente.NroDocumento
      this.form.IdServicio = data.atencion.IdServicioActual

      this.form.FechaNacimiento = data.paciente.FechaNacimiento
      if (this.esMayorDeEdad){
        this.form.IdTipoDocRepresentante =  data.paciente.IdDocIdentidad
        this.form.NroDocRepresentante =  data.paciente.NroDocumento
        this.form.ApellidosNombreRepresentante = data.paciente.ApellidosNombres
      } else {
        this.form.TipoRepresentante = 3 //madre
        await this.changeRepresentante()
      }  
      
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

    clearRepresentante(revoca=''){
      this.form[`IdTipoDocRepresentante${revoca}`] = null
      this.form[`NroDocRepresentante${revoca}`] =  null
      this.form[`ApellidosNombreRepresentante${revoca}`] = null
    },
    
    representanteFill(data, revoca=''){
      this.form[`IdTipoDocRepresentante${revoca}`] = data.IdTipoDocRepresentante
      this.form[`NroDocRepresentante${revoca}`] =  data.NroDocRepresentante
      this.form[`ApellidosNombreRepresentante${revoca}`] = data.ApellidosNombreRepresentante
    },

    async changeRepresentante(revoca=''){
      this.clearRepresentante(revoca)
      /*if(!this.loadedRepresentante)*/ await this.buscarRepresentante() 
      
      if(this.form[`TipoRepresentante${revoca}`] == 1) this.representanteFill(this.representantes.Paciente, revoca)
      if(this.form[`TipoRepresentante${revoca}`] == 2) this.representanteFill(this.representantes.Padre, revoca)
      if(this.form[`TipoRepresentante${revoca}`] == 3) this.representanteFill(this.representantes.Madre, revoca)
      if(this.form[`TipoRepresentante${revoca}`] == 4) this.representanteFill(this.representantes.Representante, revoca)
    },

    async buscarRepresentante(){
      try {
        this.loading = true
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
        this.loading = false
      }
    },

    async revocarConsentimiento(){
      try {
        this.saving = true
        const {data} = await this.form.put(`${this.apiResource}/${this.form.IdConsentimiento}/revocar`)
        this.$toast("success", "Consentimiento Revocado!");
        this.$emit("submited", {
          action: 'edit',
          item: data.data,
          index: this.index,
        });
        this.closeForm();
      } catch (error) {
        console.error(error.message)
        this.$toast('error', error.message)
      } finally {
        this.saving = false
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
