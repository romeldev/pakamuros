<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="700"
    >
        <v-card >
            <v-card-title style="background: #4b647b;"><!-- #FFEBEE -->
                <!-- <v-icon v-if="icon" left>{{ icon }}</v-icon> -->
                
                <span class="white--text">{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon class="white--text">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text class="pt-3">
                <v-row>
                    <!-- TipoConsulta -->
                    <v-col cols="12" class="mt-1">
                        <CBuscadorPaciente ref="buscadorPaciente" @selected="selected" />
                    </v-col>
                    <!-- ApellidoPaterno -->
                    <v-col cols="12">
                        <v-card v-if="paciente" class="mx-auto" max-width="700"
                            style="background-color: #f3f3f3; margin-bottom: 12px; margin-top: 5px;">
                            <!--v-icon
                                @click="cerrar"
                                class="close-icon"
                                style="position: absolute; top: 8px; right: 8px; cursor: pointer;"
                            >
                                mdi-close
                            </v-icon-->
                            <v-row class="ml-1">
                                <v-col class="pb-1">
                                    <strong class="color">Paciente:</strong> {{ paciente.ApellidosNombres | capitalize }}
                                </v-col>
                                <v-col class="pb-1">
                                    <strong class="color">Nro Historia:</strong>
                                    {{ paciente.NroDocumento }}
                                </v-col>
                            </v-row>
                            <v-row class="ml-1">
                                <v-col class="pt-0 pb-1"><strong class="color">Sexo:</strong>
                                    {{ paciente.Sexo }}
                                </v-col>
                                <v-col class="pt-0 pb-1">
                                    <strong class="color">Telf:</strong>
                                    {{ paciente.Telefono }}
                                </v-col>

                            </v-row>
                            <v-row class="ml-1">
                                <v-col class="pt-0 pb-1"><strong class="color">Domicilio:</strong>
                                    {{ paciente.DireccionDomicilio }}
                                </v-col>
                            </v-row>
                            <v-row class="ml-1">
                                <v-col class="pt-0" cols="12" v-if="paciente.Reportado">
                                    <v-chip
                                        text-color="white"
                                        small
                                        label
                                        color="pink"
                                        >
                                        REPORTADO
                                    </v-chip>
                                </v-col>
                            </v-row>
                        </v-card>
                    </v-col>
                    <template v-if="paciente">
                        <v-col cols="6">
                            <v-row>
                                <v-col>
                                    <v-textarea
                                        solo
                                        rows="3"
                                        name="input-7-4"
                                        v-model="form.Observacion"
                                        label="Observacion"
                                        hide-details="auto"
                                        :error="form.errors.has('Observacion')"
                                        :error-messages="form.errors.get('Observacion')"
                                    ></v-textarea>
                                </v-col>
                            </v-row>
                            
                        </v-col>
                        <v-col cols="6">
                            <v-row>
                                <v-col cols="12" class="pb-0">
                                    <CBuscadorEmpleado @selected="selectedAutoriza"
                                        v-model="form.IdUsuarioAutoriza"
                                        label="Autorizado por" 
                                        opcional="R"
                                        :empleado="empleadoAutoriza"
                                        :error="form.errors.has('IdUsuarioAutoriza')"
                                        :error-messages="form.errors.get('IdUsuarioAutoriza')" 
                                        />
                                </v-col>
                                <v-col cols="12">
                                    <v-btn block color="blue-grey" 
                                        class="ma-2 white--text"
                                        :disabled="loadingForm"
                                        @click="saveData()">
                                        {{ action == 'edit' ? 'Actualizar' : 'Registrar' }}
                                    </v-btn>
                                </v-col>
                            </v-row>                      
                        </v-col>
                        <v-col cols="12">
                            <ReporteBloqueoPaciente v-if="paciente" ref="reportePaciente" 
                                :IdPaciente="paciente.IdPaciente" 
                                @update="update"
                                @response="response" 
                                :headers="headers"/>
                        </v-col>
                        

                    </template>
                    
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import ReporteBloqueoPaciente from '@moduleArchivo/components/reportarPaciente/ReporteBloqueoPaciente.vue'
export default {

    components:{
        ReporteBloqueoPaciente
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'REPORTAR - PACIENTE',
            apiResource: '/common/paciente-reportado',
            apiCommon: '/refcon/common?service=getMetaConsultaReferenciaForm',
            loading: false,
            loadingForm: false,
            dialog: false,
            form: new Form({
                Id: null,
                IdPaciente: null,
                Observacion: null,
                IdUsuarioAutoriza: null,
                
            }),
            paciente: null,
            empleadoAutoriza: [],

            action: 'create',

            headers: [
                { text: 'Fecha', value: 'FechaRegistro' },
                { text: 'Observación', value: 'Observacion' },
                { text: 'Solicita', value: 'UsuarioCrea' },
                { text: 'Autoriza', value: 'UsuarioAutoriza' },
                { text: 'Resuelve', value: 'UsuarioResuelve' },
                { text: 'Respuesta', value: 'Respuesta' },
                { text: 'Estado', value: 'Estado', width: 100, align: 'center' },
                { text: '', value: 'Atender' },
                { text: '', value: 'actions' },
            ],
        }
    },

    methods: {

        async selected(idPaciente){
            
            if (idPaciente) {
                this.form.IdPaciente = idPaciente
                this.form.TipoBusqueda = 'ID'
                await this.getPaciente()
            }else{
                this.paciente = null
            }
        },
        
        async getPaciente(){
            this.paciente = null
            try {
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get(this.apiResource+"/buscar-paciente",{params})
                this.paciente = data.data
  
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

        selectedAutoriza(idEmpleado){
            this.form.IdUsuarioAutoriza = idEmpleado
        },

        async open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = 'create'
            this.paciente = null
            this.empleadoAutoriza = []
            this.$nextTick(() => {
                this.$refs.buscadorPaciente.limpiarRegistro()
            })

        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        update(item){
            this.form.fill(item)
            this.empleadoAutoriza.push({value:item.IdUsuarioAutoriza,text:item.UsuarioAutoriza})
            this.action= 'edit'
        },

        saveData(){
            this.loadingForm = true
            this.$refs.reportePaciente.saveData(this.action,null,this.form)
            
        },

        response(action,data){
            
            this.loadingForm = false                
            if (action == 'create') {
                this.$toast('success', 'Observación registrada') 
            }
            if (action == 'edit') {
                this.action = 'create'
                this.$toast('success', 'Observación actualizada') 
            }
            if (action == 'delete') {
                this.$toast('success', 'Observación eliminada')
            }

            if(action == 'error'){
                if (data.response && data.response.status != 422) {
                    this.$toast("error", data.message)
                }else return
            }
            this.form.IdUsuarioAutoriza = null
            this.empleadoAutoriza = []
            this.form.Observacion = null

        }

    }
}
</script>

<style scoped>
    .text-center-header th {
        text-align: center !important;
    }
</style>
