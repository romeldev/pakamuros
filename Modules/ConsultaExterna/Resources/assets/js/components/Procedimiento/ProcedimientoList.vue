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
                <template v-slot:[`item.NombreProducto`]="{ item }">
                    <span>{{ `${item.CodigoProducto} - ${item.NombreProducto}` }}</span>
                    <b>{{ `(EJE: ${item.CantidadEjecutada===null? '__' :item.CantidadEjecutada}/${item.CantidadSolicitada})` }}</b>
                    <v-chip x-small outlined color="success">DX: {{ item.CodigoDx }}</v-chip>
                    <v-chip v-if="item.SubClasificacionDx" x-small class="success" oulined>{{ item.SubClasificacionDx }}</v-chip><br>
                    <span>{{ item.Observacion }}</span>
                </template>
                <template v-slot:[`item.actions`]="{ item }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item)">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item)" v-if="!readonly">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)" v-if="!readonly">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
                
            </v-data-table>

            <!--template-- v-for="(item, key) in items">
                <v-card :key="`card-${key}`" tile flat>

                    <v-row no-gutters class="pa-2">
                        <v-col cols="12">
                            <!-- Menu -->
                            <!--v-menu offset-y tabindex="-1">
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        tabindex="-1"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense class="py-0">
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)" v-if="!readonly">
                                        <v-list-item-title>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)" v-if="!readonly">
                                        <v-list-item-title>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>

                            <span>{{ `${item.CodigoProducto} - ${item.NombreProducto}` }}</span>

                            <b>{{ `(EJE: ${item.CantidadEjecutada===null? '__' :item.CantidadEjecutada}/${item.CantidadSolicitada})` }}</b>

                            <v-chip x-small outlined color="success">DX: {{ item.CodigoDx }}</v-chip>
                        </v-col>
                        <v-col cols="12" class="text-caption">
                            <span>{{ item.Observacion }}</span>
                        </v-col>
                    </v-row>
                </v-card>
                <v-divider class="ma-0" :key="`divider-${key}`"></v-divider>
            </template-->
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        items: { type: Array, default: () => [] },
        IdAtencion: { type: Number },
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
                { text: 'Descripcion', value: 'NombreProducto' },
                //{ text: 'Tipo', value: 'SubClasificacionDx', width: 120, align: 'center' },
                { text: 'Lab 1', value: 'HisLab.Valor', width: 80, align: 'center' },
                { text: 'Lab 2', value: 'HisLab2.Valor', width: 80, align: 'center' },
                { text: 'Lab 3', value: 'HisLab3.Valor', width: 80, align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    methods: {
        clickCrud(action='create', item=null) {
            if(action=='create'){
                item = {
                    IdAtencion: this.IdAtencion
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
