<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-3"
                icon
                @click="clickCrud()"
                v-if="!readonly"
                title="Nueva Solicitud de Procedimiento"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0" v-if="items.length"></v-divider>
        <v-card-text class="pa-0" v-if="items.length">
            <slot name="form"></slot>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >

                <template v-slot:[`item.Procedimiento`]="{ item }" >
                    {{ `${item.CodigoProducto} - ${item.NombreProducto}` }}
                </template>

                <template v-slot:[`item.actions`]="{ item }" >

                    <v-menu offset-y tabindex="-1">
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                tabindex="-1"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list>
                            <v-list-item @click="generaTicket(item)">
                                <v-list-item-title class="cyan--text">
                                    <v-icon small class="cyan--text" left>mdi-file</v-icon>
                                    Ticket
                                </v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-list-item-title>
                                    <v-icon small left>mdi-eye</v-icon>
                                    Ver
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readonly">
                                <v-list-item-title class="success--text">
                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                    Editar
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readonly">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                    Eliminar
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                    <!-- <v-btn @click="onDelete(item)" icon small
                        :disabled="deleting!=-1"
                        :loading="deleting==item.IdSolicitudProc"
                        tabindex="-1"
                        v-if="!readonly"
                    >
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn> -->
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        items: { type: Array, default: () => [] },
        IdCuenta: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-file',
            title: 'SOLICITUDES DE OTROS PROCEDIMIENTOS (No se agregan al FUA de la atención actual)',
            loading: false,
            apiResource: '/common/solicitudes-procedimientos',

            form: new Form({

            }),

            headers: [
                { text: 'Procedimiento', value: 'Procedimiento' },
                { text: 'Cantidad', value: 'Cantidad' },
                { text: 'Dx', value: 'CodigoDx' },
                { text: 'Observación', value: 'Observacion' },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            deleting: -1,
        }
    },

    methods: {
        clickCrud(action='create', item=null) {
            if(action=='create'){
                item = {
                    IdCuenta: this.IdCuenta
                }
            }
            this.$emit('click:crud', {action, item})
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdSolicitudProc==item.IdSolicitudProc)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdSolicitudProc==item.IdSolicitudProc)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
            }
        },

        async onDelete(item) {
            if( !confirm(`¿Desea eliminar la solicitud de procedimiento ${item.CodigoProducto} - ${item.NombreProducto} ?`) ) return

            try {
                this.form.clear()
                this.deleting = item.IdSolicitudProc
                const {data} = await this.form.delete(`/common/solicitudes-procedimientos/${item.IdSolicitudProc}`)
                this.updateItem({action: 'delete', item})
            } catch (error) {
                if( error.response?.status==422 ){
                    if(this.form.errors.has('IdSolicitudProc')){
                        this.$toast('error', this.form.errors.get('IdSolicitudProc'))
                    }
                }else{
                    console.error(error.message)
                    this.$toast('error', 'Ocurrio un error al eliminar la solicitud de procedimientos')
                }
            } finally {
                this.deleting = -1
            }
        },

        generaTicket(item){
            window.open(`/common/solicitudes-procedimientos/${item.IdSolicitudProc}/ticket`,'_blank');
        },
    }
}
</script>

<style>

</style>
