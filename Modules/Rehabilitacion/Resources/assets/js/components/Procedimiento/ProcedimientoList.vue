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
        <v-divider class="ma-0" v-if="items.length > 0"></v-divider>
        <v-card-text class="pa-0" v-if="items.length > 0">
            <v-data-table
                dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
            > 
                <template v-slot:[`item.CodigoDx`]="{ item }">                
                    <template v-if="item.CodigoDx">                        
                        <v-chip x-small outlined color="success">{{ item.CodigoDx }}</v-chip>
                    </template>
                </template> 
                <template v-slot:[`item.HisLab`]="{ item }" >
                    {{ (item.HisLab.Codigo == LAB_NUMERIC && item.HisLab.Estado == '1')  ? item.LabNumeric : item.HisLab.Valor}}
                </template>

                <template v-slot:[`item.HisLab2`]="{ item }" >
                    {{ (item.HisLab2.Codigo == LAB_NUMERIC && item.HisLab2.Estado == '1')  ? item.Lab2Numeric : item.HisLab2.Valor}}
                </template>

                <template v-slot:[`item.HisLab3`]="{ item }" >
                    {{ (item.HisLab3.Codigo == LAB_NUMERIC && item.HisLab3.Estado == '1')  ? item.Lab3Numeric : item.HisLab3.Valor}}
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
                <template v-slot:[`item.NombreProducto`]="{ item }">
                    <!-- Contenedor grid con n columnas fijas -->
                    <div class="status-grid">
                        <!-- Columna 1: Triaje -->
                        <div class="status-cell">
                            {{ item.NombreProducto }}
                        </div>
                        <div class="status-cell">
                            <v-icon size="20" title="Presuntivo" v-if="item.IdSubclasificacionDx === 101">mdi-alpha-p-circle</v-icon>
                            <v-icon size="20" title="Definitivo" v-else-if="item.IdSubclasificacionDx === 102">mdi-alpha-d-circle</v-icon>
                            <v-icon size="20" title="Repetido" v-else-if="item.IdSubclasificacionDx === 103">mdi-alpha-r-circle</v-icon>
                        </div>
                    </div>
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
            LAB_NUMERIC: 999999,
            apiResource: '/rehabilitacion/procedimiento-rehabilitacion',
            apiSincroniza:'/rehabilitacion/atenciones',
            form: new Form({
              
            }),
            headers: [
                { text: "Código", value: "CodigoProducto", align: "center" },
                { text: "Descripción", value: "NombreProducto" },                             
                { text: "Diagnóstico", value: "CodigoDx", align: "center" },
                { text: 'Lab 1', value: 'HisLab', width: 80, align: 'center' },
                { text: 'Lab 2', value: 'HisLab2', width: 80, align: 'center' },
                { text: 'Lab 3', value: 'HisLab3', width: 80, align: 'center' },
                { text: "Resultado", value: "Resultado", align: "center" },
                { text: "Ejecutado", value: "CantidadEjecutada", align: "center" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],
            // items: [],
        }
        
    },
    
    mounted() {
        // this.getData();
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
                this.$store.commit('rehabilitacion/atencion/SET_PROCEDIMIENTOS',data.data);
            } catch (error) {                
                console.error('Error al sincronizar con el procedimiento almacenado:', error);
            }            
        },

        // async getData() {
        //     try {
        //         this.loading = true
        //         const params = {
        //             ...this.form.data(),
        //             // itemsPerPage: this.itemsPerPage,
        //             // page: this.page,
        //             IdAtencion: this.IdAtencion,
        //         }
        //         const {data} = await axios.get(`${this.apiResource}`, {params})
        //         this.items = data.data
        //         this.itemsLoaded = true

        //     } catch (error) {
        //         console.error(error.message)
        //         this.$toast('error', error.message)
        //     } finally {
        //         this.loading = false
        //     }
        // },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdAtencionProcedimiento==item.IdAtencionProcedimiento)
                this.items.splice(index, 1, item)
                // this.getData()
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdAtencionProcedimiento==item.IdAtencionProcedimiento)
                this.items.splice(index, 1)
                // this.getData()
            }else{
                this.items.push(item)
                // this.getData()
            }
        },
    }
}
</script>

<style scoped>
    .status-grid {
        display: grid;
        grid-template-columns: 95% 5%; /* Nombre 95%, P 5% */
        gap: 4px; /* Espacio entre celdas */
        justify-items: center; /* Centra horizontalmente */
        align-items: center; /* Centra verticalmente */
        width: 100%;
    }

    .status-cell {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        min-height: 24px; /* Altura mínima para mantener espacio */
    }
    /* Primera columna: alineada a la izquierda */
    .status-cell:first-child {
        justify-content: flex-start;
    }

    /* Segunda columna: centrada */
    .status-cell:last-child {
        justify-content: center;
    }
</style>
