<template>
    <div>
    <v-data-table
        :headers="headers"
        :items="items"
        :items-per-page="10"
        class="elevation-1"
        :loading="loading"
    >
        <template v-slot:[`item.Estado`]="{ item }" >
            <v-chip class="ma-2" small text-color="white"
                :color=" item.Estado == 1 ? 'default' : (item.Estado == 2 ? 'green' : 'orange' )"
            >
               {{ item.Estado == 1 ? 'Registrado' : (item.Estado == 2 ? 'Resuelto' : 'No Resuelto' )}}
            </v-chip>
        </template>
        <template v-slot:[`item.UsuarioCrea`]="{ item }" >
            {{ item.UsuarioCrea | capitalize }}
        </template>
        <template v-slot:[`item.UsuarioAutoriza`]="{ item }" >
            {{ item.UsuarioAutoriza | capitalize }}
        </template>
        <template v-slot:[`item.UsuarioResuelve`]="{ item }" >
            {{ item.UsuarioResuelve | capitalize }}
        </template>
        <template v-slot:[`item.Atender`]="{ item }" >
            <v-btn icon small @click="$refs.AtenderReporte.open(item)">
                <v-icon small>mdi-account-edit</v-icon>
            </v-btn>
        </template>
        <template v-slot:[`item.actions`]="{ item }" >
            <v-menu offset-y>
                <template v-slot:activator="{ on, attrs }" v-if="item.IdUsuarioCrea == $user().IdEmpleado && item.Estado == 1">
                    <v-btn icon small v-bind="attrs" v-on="on">
                        <v-icon small>mdi-cog</v-icon>
                    </v-btn>
                </template>
                <v-list dense>
                    <!--v-list-item @click="saveData('show', item)">
                        <v-list-item-title>Ver</v-list-item-title>
                    </v-list-item-->
                    <v-list-item @click="$emit('update',item)">
                        <v-list-item-title>Editar</v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="saveData('delete', item)">
                        <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>

        </template>
    </v-data-table>
    <AtenderReporte ref="AtenderReporte" @saveData="saveData" />
</div>
</template>

<script>
import AtenderReporte from '@moduleArchivo/components/Paciente/AtenderReporte.vue'
export default {
    components:{
        AtenderReporte
    },
    props: {
        headers: { type: Array, default: [] },
        //Paciente: { type: Object},
        IdPaciente: { type: Number},
        allRecords:{ type: Boolean, default:true}

    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'REPORTAR - PACIENTE',
            apiResource: '/common/paciente-reportado',
            loading: false,
            dialog: false,
            form: new Form({
                Id: null,
                IdPaciente: null, 
                Observacion: null,
                IdUsuarioAutoriza: null,
                
            }),

            items: [],
            action: null,
            paciente: null,
        }
    },

    mounted(){
        this.getData()
    },

    methods: {
        async getData() {
            try {
                this.loading = true
                this.items = []
                const params = {
                    'IdPaciente': this.IdPaciente,//this.Paciente.IdPaciente,
                    'AllRecords': this.allRecords
                }
                const {data} = await this.form.get(this.apiResource+'/historial', {params})
                this.items = data.data
                
            } catch (error) {
                this.$toast('error', error.message)
                //this.$refs
            } finally {
                this.loading = false
            }
        },

        async saveData(action='create', item=null, form=null) {
            
            try {
                this.action = action
                this.form = form ?? this.form                               
                const Id = this.action == 'delete' ? item.Id : form.Id              
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST' ? `${this.apiResource}/action`: `${this.apiResource}/action/${Id}`
                
                const {data} = await this.form.submit(method, url)

                if (this.action == "create") {
                    this.items.push(data.data)
                }else if(this.action == "edit"){
                    const index = this.items.findIndex(x => x.Id==form.Id)
                    this.items.splice(index, 1, data.data)
                }else if(this.action == 'delete'){
                    const index = this.items.findIndex(x => x.Id==item.Id)
                    this.items.splice(index, 1)
                }
                
                await this.getPaciente()
                
                if (!this.verificaReportes()) {
                    if (this.paciente.Reportado) await this.updatePaciente(0)            
                }else{
                    if (!this.paciente.Reportado) await this.updatePaciente(1)
                }
                
                this.$emit('response',this.action,data.data)
                
                
            } catch (error) {
                if (error.response && error.response.status != 422) {
                    this.$toast("error", error.message);
                }
                this.$emit('response','error',error)
            } finally {
                //this.loadingMeta = false
            }
        },

        verificaReportes(){
            return this.items.some(item => item.Estado == 1)
        },

        async updatePaciente(reportado){            
            try {
                const params = {
                    IdPaciente: this.paciente.IdPaciente,
                    Reportado: reportado
                }
                const {data} = await axios.post(this.apiResource+'/update', params)
                this.$emit('getPaciente',data.data)
                
            } catch (error) {
                this.$toast("error", 'Error al actualizar paciente: '+error.message);
            }
        },

        async getPaciente(){
            this.paciente = null
            try {
                const params = {
                    IdPaciente : this.IdPaciente,
                    TipoBusqueda : 'ID'
                }
                const {data} = await this.form.get(this.apiResource+"/buscar-paciente",{params})
                this.paciente = data.data
  
            } catch (error) {
                this.$toast('error', error.message)
            }
        },

    }
}
</script>

<style scoped>
    /*th {
        text-align: center !important;
    }*/
</style>
