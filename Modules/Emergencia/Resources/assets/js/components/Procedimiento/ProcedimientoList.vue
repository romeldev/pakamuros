<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-3"
                icon
                @click="clickCrud()"
                v-if="!readonly"
                title="Nuevo Procedimiento"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0" v-if="items.length"></v-divider>
        <v-card-text class="pa-0" v-if="items.length">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.CodigoDx`]="{ item }" >
                    <v-chip x-small color="success" outlined>
                        {{ item.CodigoDx }}
                    </v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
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
                        <v-list dense>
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
        IdAtencion: { type: Number },
        IdEvolucion: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-hammer-screwdriver',
            title: 'PROCEDIMIENTOS',
            loading: false,
            apiResource: '/externa/atencion-procedimientos',

            form: new Form({

            }),

            headers: [
                { text: 'Código', value: 'CodigoProducto', width: 80 },
                { text: 'Descripción', value: 'NombreProducto' },
                { text: 'DX', value: 'CodigoDx', width: 80, align: 'center' },
                { text: 'Ejecutado', value: 'CantidadEjecutada', width: 80, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 60, align: 'center' },
            ],
        }
    },

    methods: {
        clickCrud(action='create', item=null) {
            if(action=='create'){
                item = {
                    IdAtencion: this.IdAtencion,
                    IdEvolucion: this.IdEvolucion,
                }
            }
            this.$emit('click:crud', {action, item})
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdAtencionProcedimiento==item.IdAtencionProcedimiento)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdAtencionProcedimiento==item.IdAtencionProcedimiento)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
            }
        },
    }
}
</script>

<style>

</style>
