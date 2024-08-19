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
                    <v-col cols="12">
                        <CBuscadorPaciente @selected="selected" />
                    </v-col>
                    <!-- ApellidoPaterno -->
                    <v-col cols="12">
                        <v-card v-if="paciente" class="mx-auto" max-width="700"
                            style="background-color: #f3f3f3; margin-bottom: 12px; margin-top: 5px;">
                            <v-icon
                                @click="cerrar"
                                class="close-icon"
                                style="position: absolute; top: 8px; right: 8px; cursor: pointer;"
                            >
                                mdi-close
                            </v-icon>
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
                                    ></v-textarea>
                                </v-col>
                            </v-row>
                            
                        </v-col>
                        <v-col cols="6">
                            <v-row>
                                <v-col cols="12" class="pb-0">
                                    <CBuscadorEmpleado @selected="selectedAutoriza" 
                                        label="Autorizado por" 
                                        opcional="R"
                                        :empleado="[]" />
                                </v-col>
                                <v-col cols="12">
                                    <v-btn block color="blue-grey" 
                                        class="ma-2 white--text"
                                        @click="$refs.reportePaciente.saveData('create',null,form)">
                                        Registrar
                                    </v-btn>
                                </v-col>
                            </v-row>                      
                        </v-col>
                        <v-col cols="12">
                            <ReporteBloqueoPaciente v-if="paciente" ref="reportePaciente" :IdPaciente="form.IdPaciente" />
                            <!--v-data-table
                                :headers="headers"
                                :items="items"
                                :items-per-page="5"
                                class="elevation-1"
                            >
                                <template v-slot:[`item.Estado`]="{ item }" >
                                    <v-icon v-if="!item.Estado" color="green" small>mdi-check-bold</v-icon>
                                </template>
                                <template v-slot:[`item.UsuarioCrea`]="{ item }" >
                                    {{ item.UsuarioCrea | capitalize }}
                                </template>
                                <template v-slot:[`item.actions`]="{ item }">
                                    <v-menu offset-y>
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon small v-bind="attrs" v-on="on">
                                                <v-icon small>mdi-cog</v-icon>
                                            </v-btn>
                                        </template>
                                        <v-list dense>
                                            <v-list-item @click="saveData('edit', item)">
                                                <v-list-item-title>Editar</v-list-item-title>
                                            </v-list-item>
                                            <v-list-item @click="saveData('delete', item)">
                                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                                            </v-list-item>
                                        </v-list>
                                    </v-menu>

                                </template>
                            </v-data-table-->
                        </v-col>
                        

                    </template>
                    
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        canSelect: {
            type: Boolean,
            default: false
        },

        closeOnSelect: {
            type: Boolean,
            default: true
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'REPORTAR - PACIENTE',
            apiResource: '/common/paciente-reportado',
            apiCommon: '/refcon/common?service=getMetaConsultaReferenciaForm',
            loading: false,
            dialog: false,
            form: new Form({
                Id: null,
                IdPaciente: null,
                Observacion: null,
                IdUsuarioAutoriza: null,
                
            }),
            paciente: null,

            items: [],

            headers: [
                { text: 'Fecha', value: 'FechaRegistro' },
                { text: 'Observacion', value: 'Observacion' },
                { text: 'Solicita', value: 'UsuarioCrea' },
                { text: 'Resuelve', value: 'UsuarioResuelve' },
                { text: 'Respuesta', value: 'Respuesta' },
                { text: 'Estado', value: 'Estado' },
                { text: '', value: 'actions' },
            ],
        }
    },

    methods: {

        async selected(idPaciente){

            this.form.IdPaciente = idPaciente
            this.form.TipoBusqueda = 'ID'
            await this.getPaciente()
            await this.getData()

        },
        
        async getPaciente(){
            try {
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get("/buscar/paciente-t",{params})
                this.paciente = data.data
  
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        selectedAutoriza(idEmpleado){
            this.form.IdUsuarioAutoriza = idEmpleado
        },

        cerrar(){

        },


        async open(payload=null) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = 'create'
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    'IdPaciente': this.form.IdPaciente
                }
                const {data} = await this.form.get('/common/paciente-reportado-historial', {params})
                this.items = data.data
                
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

    }
}
</script>

<style>

</style>
