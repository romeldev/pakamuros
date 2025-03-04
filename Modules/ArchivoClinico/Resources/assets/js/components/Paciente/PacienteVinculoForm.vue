<template>
    <v-dialog
      v-model="dialog"
      width="750"
      scrollable
      persistent    
      :fullscreen="$vuetify.breakpoint.smAndDown"
    >
      <v-card :loading="loading">
        <v-card-title>
          <v-icon left v-if="icon">{{ icon }}</v-icon>
          {{ title }}
  
          <v-spacer></v-spacer>
          <v-btn icon @click="dialog = false">
            <v-icon>mdi-close</v-icon>
          </v-btn>
        </v-card-title>
        <v-card-text ref="form">
              <v-row class="mt-3">

                <v-col cols="12" sm="6" md="4">
                    <v-autocomplete dense
                        :items="meta.parentescos"
                        :label="`Parentesco`"
                        v-model="formCrud.IdParentesco"
                        hide-details="auto"
                        @change="searchParentesco()"
                        :error="formCrud.errors.has('IdParentesco')"
                        :error-messages="formCrud.errors.get('IdParentesco')"
                    ></v-autocomplete>
                </v-col>
                
                <v-col cols="12" sm="6" md="4">
                    <v-select dense
                        :items="documentos"
                        :label="`Doc.Tipo`"
                        v-model="formCrud.IdTipoDoc"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('IdTipoDoc')"
                        :error-messages="formCrud.errors.get('IdTipoDoc')"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        type="number"
                        label="N° Documento"
                        v-model="formCrud.NroDocumento"
                        hide-details="auto"
                        append-icon="mdi-magnify"
                        :disabled="disabled"
                        @click:append="buscarPersona()"
                        @keyup.enter="buscarPersona()"
                        :error="formCrud.errors.has('NroDocumento')"
                        :error-messages="formCrud.errors.get('NroDocumento')"
                        :loading="loadingPersona"

                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Ap. Paterno"
                        v-model="formCrud.ApellidoPaterno"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('ApellidoPaterno')"
                        :error-messages="formCrud.errors.get('ApellidoPaterno')"
                    ></v-text-field>
                </v-col>
                <!-- madreApellidoMaterno -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Ap. Materno"
                        v-model="formCrud.ApellidoMaterno"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('ApellidoMaterno')"
                        :error-messages="formCrud.errors.get('ApellidoMaterno')"
                    ></v-text-field>
                </v-col>
                <!-- madrePrimerNombre -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Nombres"
                        v-model="formCrud.Nombres"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('Nombres')"
                        :error-messages="formCrud.errors.get('Nombres')"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-select dense
                        :items="meta.vinculoRoles"
                        :label="`Rol`"
                        v-model="formCrud.IdVinculoRol"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('IdVinculoRol')"
                        :error-messages="formCrud.errors.get('IdVinculoRol')"
                    ></v-select>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Teléfono"
                        v-model="formCrud.Telefono"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('Telefono')"
                        :error-messages="formCrud.errors.get('Telefono')"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense
                        label="Correo"
                        v-model="formCrud.Correo"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('Correo')"
                        :error-messages="formCrud.errors.get('Correo')"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense readonly
                        label="Distrito"
                        v-model="formCrud.Distrito"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('IdDistrito')"
                        :error-messages="formCrud.errors.get('IdDistrito')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarDistrito('Domicilio')"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="8">
                    <v-text-field dense
                        label="Direccion"
                        v-model="formCrud.Direccion"
                        hide-details="auto"
                        :disabled="disabled"
                        :error="formCrud.errors.has('Direccion')"
                        :error-messages="formCrud.errors.get('Direccion')"
                    ></v-text-field>
                </v-col>
  
                <div class="col-sm-3 pt-0">
                  <v-switch dense
                    hide-details
                    color="success"
                    class="ml-3"
                    v-model="formCrud.Activo"
                    inset
                    label="Activo"
                  ></v-switch>
                </div>
  
              </v-row>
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

        <BuscarDistrito ref="BuscarDistrito" @select="handleBuscarDistrito" />
      </v-card>
    </v-dialog>
  </template>
  

<script>

export default {
    props: {
        form: { type: Object },
        documentos: { type: Array, default: () => [] },
        vinculos: { type: Array, default: () => [] },
    },
    components:{
       
    },

    data() {
        return{
            title: 'AGREGAR VÍNCULO',
            icon: 'mdi-account-plus',
            dialog: false,
            loadingPersona: null,

            formCrud: new Form({
                IdPacienteVinculo: null,
                IdPaciente: null,
                IdVinculoRol: null,
                IdParentesco: null,
                IdTipoDoc: null,
                NroDocumento: null,
                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                Telefono: null,
                Email: null,
                IdDistrito: null,
                Distrito: null,
                Direccion: null,
                Activo: true,
                Action: 'create',
            }),
            index: null,
            headers: [
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres'/*,width: '100'*/ },
                { text: 'Parentesco', value: 'Parentesco' },
                { text: 'Rol', value: 'Rol', align: 'center', width: '100' },
                { text: '', value: 'actions', align: 'center', width: '60' },
            ],
            action: null,
            saving: false,
            loadedMeta: false,
            loadingForm: false,

            
            items: [],
            meta: {
                vinculoRoles: [],
                parentescos: [],
            },
            loading: false,

            ID_MADRE: 2,
            ID_PADRE: 1,
        }
    },

    computed: {

        disabled(){
            return this.formCrud.IdParentesco == null 
        },

        parentesco(){
            return this.meta.parentescos.find(item => item.value == this.formCrud.IdParentesco).text || ''
        },

        rol(){
            return this.meta.vinculoRoles.find(item => item.value == this.formCrud.IdVinculoRol).text || ''
        },

        apellidosNombres(){
            return (this.formCrud.ApellidoPaterno+' '+this.formCrud.ApellidoMaterno+' '+this.formCrud.Nombres) || ''
        }
    },

    methods: {
        async open({ action = "create", item = null, index= null}) {
            this.formCrud.clear()
            this.formCrud.reset()
            this.dialog = true
            this.action = action
            this.index = index
            if(!this.loadedMeta) await this.getMeta()

            if(action!='create'){
                try{
                    this.loading=true
                    this.formCrud.fill(item)
                }catch(error){
                    this.$toast('error', 'No se pudo recuperar la informacion!!.')
                }finally{
                    this.loading=false
                }
            }
        
        },

        onSubmit(){
            if(!this.validateForm()) return
            const existe = this.form.Vinculos.find((item, index) => index !== this.index &&
                                            item.IdVinculoRol == this.formCrud.IdVinculoRol && 
                                            item.IdParentesco == this.formCrud.IdParentesco  &&
                                            item.NroDocumento == this.formCrud.NroDocumento &&
                                            item.IdTipoDoc == this.formCrud.IdTipoDoc &&
                                            item.Action !== 'delete')
            if(existe) {
                this.$toast('info', 'Ya existe Persona con este vínculo')
                return
            }
            const item = {
                IdPacienteVinculo: this.formCrud.IdPacienteVinculo,
                IdVinculoRol: this.formCrud.IdVinculoRol,
                IdParentesco: this.formCrud.IdParentesco,
                IdTipoDoc: this.formCrud.IdTipoDoc,
                NroDocumento: this.formCrud.NroDocumento,
                ApellidoPaterno: this.formCrud.ApellidoPaterno,
                ApellidoMaterno: this.formCrud.ApellidoMaterno,
                Nombres: this.formCrud.Nombres,
                Telefono: this.formCrud.Telefono,
                Email: this.formCrud.Email,
                IdDistrito: this.formCrud.IdDistrito,
                Direccion: this.formCrud.Direccion,

                Distrito: this.formCrud.Distrito,
                Parentesco: this.parentesco,
                Rol: this.rol,
                ApellidosNombres: this.apellidosNombres,
                Activo: this.formCrud.Activo,
                Action: this.formCrud.IdPacienteVinculo ? this.action : 'create', // si no tiene Id será un nuevo registro
            }
            if(this.action == 'create'){
                this.form.Vinculos.push(item)
                this.$toast('success', 'Vinculo agregado')
            }
            if(this.action == 'edit'){
                this.form.Vinculos.splice(this.index, 1, item)
                this.$toast('success', 'Vinculo actualizado')
            }
            this.dialog = false
        },

        validateForm() {
            this.formCrud.clear()
            if(this.formCrud.IdTipoDoc == null) {
                this.formCrud.errors.set('IdTipoDoc', 'Seleccione Tipo Doc.');
            }

            if(this.formCrud.NroDocumento == null ) {
                this.formCrud.errors.set('NroDocumento', 'Ingrese Nro Documento');
            }

            if(this.formCrud.ApellidoPaterno == null) {
                this.formCrud.errors.set('ApellidoPaterno', 'Ingrese Apellido Paterno');
            }

            if(this.formCrud.ApellidoMaterno == null) {
                this.formCrud.errors.set('ApellidoMaterno', 'Ingrese Apellido Materno');
            }

            if(this.formCrud.Nombres == null) {
                this.formCrud.errors.set('Nombres', 'Ingrese Nombres');
            }

            if(this.formCrud.IdParentesco == null) {
                this.formCrud.errors.set('IdParentesco', 'Seleccione Parentesco');
            }

            if(this.formCrud.IdVinculoRol == null) {
                this.formCrud.errors.set('IdVinculoRol', 'Seleccione Rol');
            }
            return this.formCrud.errors.any()===false
        },

        openBuscarDistrito() {
            this.$refs.BuscarDistrito.open()
        },
        handleBuscarDistrito(data) {
            this.formCrud.IdDistrito = data.IdDistrito
            this.formCrud.Distrito = data.Nombre
        },

        async buscarPersona() {
            try {

                this.formCrud.ApellidoPaterno = null
                this.formCrud.ApellidoMaterno = null
                this.formCrud.Nombres = null

                this.loadingPersona = true
                const params = {
                    IdDocIdentidad: this.formCrud.IdTipoDoc,
                    NroDocumento: this.formCrud.NroDocumento,
                }
                const { data } = await axios.get(`/buscar/identidad`, {params})

                const identidad = data.data

                this.formCrud.ApellidoPaterno = identidad.ApellidoPaterno
                this.formCrud.ApellidoMaterno = identidad.ApellidoMaterno
                this.formCrud.Nombres = identidad.PrimerNombre+' '+(identidad.SegundoNombre ? identidad.SegundoNombre :  '')
                this.formCrud.Direccion = identidad.DireccionDomicilio
                this.formCrud.IdDistrito = identidad.IdDistritoDomicilio
                this.formCrud.Distrito = identidad.DistritoDomicilio

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo buscar la persona')
            } finally {
                this.loadingPersona = false
            }
        },

        async getMeta() {
            try {
                this.loading = true
                const params = {service: "getMetaPacienteVinculoForm"}
                const { data } = await this.form.get("/archivoclinico/common", { params })
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast("error", error.message)
                this.loadedMeta = false
            }finally{
                this.loading = false
            }
        },

        searchParentesco(){
            if ([this.ID_PADRE, this.ID_MADRE].includes(this.formCrud.IdParentesco)) {
                const data = this.vinculos.sort((a, b) => a.IdParentesco - b.IdParentesco)
                                            .find(item => item.IdParentesco == this.formCrud.IdParentesco)
                if (data) {
                    this.formCrud.fill(data)
                }
            }else{
                const IdParentesco = this.formCrud.IdParentesco
                this.formCrud.reset()
                this.formCrud.IdParentesco = IdParentesco
            } 
        }
    }
}
</script>

<style>

</style>
