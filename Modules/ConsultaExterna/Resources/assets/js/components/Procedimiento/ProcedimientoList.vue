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
            <v-spacer></v-spacer>
            <v-btn small color="info" class="ml-3"
                icon
                @click="clickCrud()"
                v-if="!readonly"
                title="Sincronizar Procedimientos"
            >
                <v-icon>mdi-update</v-icon>
                {{ atencion }}                
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0" v-if="items.length"></v-divider>
        <v-card-text class="pa-0" v-if="items.length">
            <template v-for="(item, key) in items">
                <v-card :key="`card-${key}`" tile flat>
                    <v-row no-gutters class="pa-2">
                        <v-col cols="12">
                            <!-- Menu -->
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
            </template>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        items: { type: Array, default: () => [] },
        IdAtencion: { type: Number },
        diagnosticos:{type:Array,default:()=>[]},
        atencion:{type:Array,default:()=>[]},
    },

    data() {
        return {
            icon: 'mdi-hammer-screwdriver',
            title: 'PROCEDIMIENTOS',
            loading: false,
            apiResource: '/externa/atencion-procedimientos',

            form: new Form({
              
            }),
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
