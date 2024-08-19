<template>
    <v-data-table
        :headers="headers"
        :items="items"
        :items-per-page="5"
        class="elevation-1"
    >
        <template v-slot:[`item.Estado`]="{ item }" >
            <v-icon v-if="!item.Estado" color="green" small>mdi-check-bold</v-icon>
            <!--v-icon v-if="!item.Estado" color="red" small>mdi-close-thick</v-icon-->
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
                    <!--v-list-item @click="saveData('show', item)">
                        <v-list-item-title>Ver</v-list-item-title>
                    </v-list-item-->
                    <v-list-item @click="saveData('edit', item)">
                        <v-list-item-title>Editar</v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="saveData('delete', item)">
                        <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>

        </template>
    </v-data-table>
</template>

<script>
export default {

    props: {
        IdPaciente: {
            type: Number,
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
                TipoBusqueda: null,
                IdPaciente: null, 
                Observacion: null,
                IdUsuarioAutoriza: null,
                
            }),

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
            action: null,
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
                    'IdPaciente': this.IdPaciente
                }
                const {data} = await this.form.get('/common/paciente-reportado-historial', {params})
                this.items = data.data
                
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        /*action(action, item){

            if (action == 'create') {
                this.items.push(item)
            }else if('edit'){
                const index = this.items.findIndex(x => x.Id==item.Id)
                this.items.splice(index, 1, item)
            }else if('delete'){
                const index = this.items.findIndex(x => x.Id==item.Id)
                this.items.splice(index, 1)
            }
        },*/

        async saveData(action='create', item=null, form=null) {
            try {
                this.action = action
                this.form = form ?? this.form
                //console.log('action::'+this.action);
                
                const params = {
                    ...this.form.data()
                }
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${item.Id}`
                const {data} = await this.form.submit(method, url)
                //console.log('data::'+JSON.stringify(data));
                
                //this.$refs.reportePaciente.action(this.action, data.data)

                if (this.action == "create") {
                    this.items.push(data.data)
                }else if(this.action == "edit"){
                    const index = this.items.findIndex(x => x.Id==item.Id)
                    this.items.splice(index, 1, item) 
                }else{
                    const index = this.items.findIndex(x => x.Id==item.Id)
                    this.items.splice(index, 1)
                }
                
                //const {data} = await this.form.post(this.apiResource,{params})
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                //this.loadingMeta = false
            }
        },

    }
}
</script>

<style>

</style>
