<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-1"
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
                @click="sincronizaLab()"
                v-if="!readonly && atencion.SincronizaLab=='1'"
                title="Sincronizar Procedimientos"
            >
                <v-icon>mdi-update</v-icon>                            
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0" v-if="items.length"></v-divider>
        <v-card-text class="pa-0" v-if="items.length">
            
            <!-- <template v-for="(item, key) in items">
                <v-card :key="`card-${key}`" tile flat>
                    <v-row no-gutters class="pa-2">
                        <v-col cols="12">                           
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
        -->

            <v-data-table
                dense
                :headers="headers.filter(h => !h.value.includes('HisLab') || items.some(i => i[h.value]))"
                :items="items"
                disable-sort
                disable-filtering
            >   
                <template v-slot:[`item.CodigoProducto`]="{ item }" >
                    <v-chip x-small class="success" >{{ item.CodigoProducto }}</v-chip>
                </template>
                
                <template v-slot:[`item.CodigoHis`]="{ item }" >
                    <v-chip x-small color="indigo" text-color="white">{{ item.CodigoHis }}</v-chip>
                </template>

                <template v-slot:[`item.CodigoDx`]="{ item }">                
                    <template v-if="item.CodigoDx">                        
                        <v-chip x-small outlined color="success">{{ item.CodigoDx }}</v-chip>
                    </template>
                </template>
                
                <template v-slot:[`item.HisLab`]="{ item }" >
                        {{ (item.HisLab?.Codigo == LAB_NUMERIC && item.HisLab?.Estado == '1')  ? item.LabNumeric : item.HisLab?.Valor}}
                </template>

                <template v-slot:[`item.HisLab2`]="{ item }" >
                    {{ (item.HisLab2?.Codigo == LAB_NUMERIC && item.HisLab2?.Estado == '1')  ? item.Lab2Numeric : item.HisLab2?.Valor}}
                </template>

                <template v-slot:[`item.HisLab3`]="{ item }" >
                    {{ (item.HisLab3?.Codigo == LAB_NUMERIC && item.HisLab3?.Estado == '1')  ? item.Lab3Numeric : item.HisLab3?.Valor}}
                </template>


                <template v-slot:[`item.CantidadEjecutada`]="{ item }">                
                    <template v-if="item.CantidadEjecutada">         
                        <v-progress-linear                        
                        color="primary"
                        height="20"
                        :value="(item.CantidadEjecutada/item.CantidadSolicitada)*100"
                        >
                        <template v-slot:default="{ value }">
                            <strong :style="{ color: value > 50 ? '#E6ECF1' : '#E6ECF1' }">{{ Math.ceil(value) }}%</strong>
                        </template>
                        </v-progress-linear>
                    </template>
                </template>  
                <template v-slot:[`item.Resultado`]="{ item }">                
                    <template v-if="item.Resultado" >         
                        <v-icon :color="item.Resultado.length <= 50 ? 'success' : 'danger'">mdi-check</v-icon>                        
                    </template>
                </template>  

                <template v-slot:[`item.actions`]="{ item }" >
                    <!-- Menu -->
                    <v-menu offset-y >
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"                                        
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)" v-if="!readonly">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)" v-if="!readonly">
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
        diagnosticos:{type:Array,default:()=>[]},
        atencion:{type:Object,default:()=>{}},
    },

    data() {
        return {
            icon: 'mdi-hammer-screwdriver',
            title: 'PROCEDIMIENTOS',
            loading: false,
            apiResource: '/externa/atencion-procedimientos',
            apiSincroniza:'/externa/atenciones',
            form: new Form({
              
            }),
            headers: [
                { text: "Código", value: "CodigoProducto", align: "center" },
                { text: "Código His", value: "CodigoHis", align: "center" },
                { text: "Descripción", value: "NombreProducto" },                             
                { text: "Diagnóstico", value: "CodigoDx", align: "center" },
                { text: "Resultado", value: "Resultado", align: "center" },
                { text: "Ejecutado", value: "CantidadEjecutada", align: "center" },
                { text: 'Lab 1', value: 'HisLab', width: 80, align: 'center' },
                { text: 'Lab 2', value: 'HisLab2', width: 80, align: 'center' },
                { text: 'Lab 3', value: 'HisLab3', width: 80, align: 'center' },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],
            LAB_NUMERIC:999999,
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

        async sincronizaLab(){            
            const parametros ={
                 IdAtencion:this.IdAtencion,
                 IdAtencionV:this.atencion.IdAtencionV,
                 IdRecetaV:this.atencion.IdRecetaV,
            };                        
           const url = `${this.apiSincroniza}/${this.IdAtencion}/sincronizaLab`; 
            try {               
                const {data} = await axios.put(url, parametros);
                this.$toast('success', 'Sincronización realizada con exito!');               
                this.$store.commit('externa/atencion/SET_PROCEDIMIENTOS',data.data);
            } catch (error) {                
                console.error('Error al sincronizar con el procedimiento almacenado:', error);
            }            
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
