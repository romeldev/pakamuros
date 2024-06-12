<template>
    
 
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <!-- <v-btn @click="$refs.SignosVitalesGrafica.open()" x-small class="ml-3" color="warning" text>
                <v-icon left>mdi-chart-line</v-icon> Grafica
                controlestadoabierto
            </v-btn> -->

            <v-spacer></v-spacer>
            <template v-if="controlestadoabierto===0">
                <v-btn rounded class="ml-3" x-small color="primary"
                @click="clickCrud('create')"
                v-if="!readMode"
                :disabled="!itemsLoaded"
                >
                <v-icon small left>mdi-plus</v-icon> Nuevo
            </v-btn>
            </template>
            
        </v-card-subtitle>
        <!--    disable-filtering
                disable-pagination -->
        <v-card-text class="pa-0">
            <v-data-table  
            :headers="headers"
            :items="items"
            :items-per-page="5"
            density="compact"
            item-key="name"
            class="elevation-1"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <template v-if="item.Estado === 'Abierto'">
                                <v-list-item @click="clickCrud('show', item, index )">
                                    <v-list-item-icon>
                                        <v-icon>mdi-eye</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Ver</v-list-item-title>
                                </v-list-item>
    
                                <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode">
                                    <v-list-item-icon>
                                        <v-icon>mdi-pencil</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Editar</v-list-item-title>
                                </v-list-item>
    
                                <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode">
                                    <v-list-item-icon>
                                        <v-icon color="error">mdi-delete</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Eliminar</v-list-item-title>
                                </v-list-item>
                               
                            </template>
                            <template v-else>
                                <v-list-item @click="clickCrud('show', item, index )">
                                    <v-list-item-icon>
                                        <v-icon>mdi-eye</v-icon>
                                    </v-list-item-icon>
                                    <v-list-item-title>Ver</v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="generaReporte(item)">
                                    <v-list-item-title>
                                        <v-icon left>mdi mdi-printer theme--light</v-icon>
                                        Imprimir
                                    </v-list-item-title>
                                </v-list-item>
                            </template>
                            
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
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
  
    },

    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'NOTAS DE ENFERMERIA',
            loading: false,
            apiResource: `/enfermeria/notas-enfermeria`,
            controlestadoabierto:null,
            controlestadocerrado:null,
   
            headers: [
                { text: 'Fecha', value: 'FechaApertura' },
                { text: 'Responsable', value: 'IdResponsable' },
                { text: 'Estado', value: 'Estado' },
                { text: '', value: 'actions' },
            ],

            items: [],
            itemsLoaded: false,

            form: new Form({

            })

        }
    },

    mounted() {
        this.getData()
        console.log('66666--->')
        // this.$nextTick(() => {
        //     this.$refs.SignosVitalesGrafica.open()
        // })
    },

    methods: {
        clickCrud(action='create', item=null, index=null){
            // console.log('action==>',action)
            // console.log('item==>',item)
            // console.log('index==>',index)
            let mensaje = ''
            if(action=='create') {
                item = [...this.items].sort( (a, b) => b.IdSignoVital - a.IdSignoVital)[0] || { IdAtencion: this.IdAtencion }
                mensaje = 'Desea abrir una nueva nota de enfermería para el paciente'
            } 
            else if(action==='delete') {

                mensaje = 'Desea eliminar esta nota de enfermería del paciente'
            }
     

            this.$emit('click:crud', {action, item, index,mensaje})
        },
    

    //     showEditForm() {
    //   this.currentForm = 'edit';
    // },
  
        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.itemsLoaded = true
                let countAbierto = 0;
                let countCerrado = 0;
          

                this.items.forEach(item => {
                    if (item.Estado.toLowerCase() === "abierto") {
                        countAbierto++;
                    } else if (item.Estado.toLowerCase() === "cerrado") {
                        countCerrado++;
                    }

                });

                this.controlestadoabierto = countAbierto
                this.controlestadocerrado = countCerrado

            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        openForm(action='create', item=null, index=null) {
            if(action=='create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud',{action, item, index})
        },
       
        generaReporte(item) {
            console.log('pdf-->',item)
            // window.open(`/common/consentimientos/pdf`);
            // window.open(`/enfermeria/nota/pdf/${item.id}`,"_blank");
            window.open(`/enfermeria/nota/pdf/${item.IdNota}`);
        //     window.open(/externa/atenciones/reporte/his/${id}, "_blank");

        },
        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdNota == item.IdNota)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdNota == item.IdNota)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style>

</style>
