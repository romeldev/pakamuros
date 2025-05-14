<template>
    <v-dialog
        v-model="dialog"
        scrollable width="800"
        persistent
    >
        <v-card :loading="loadingMeta">
            
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn icon @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row class="mt-2">
                    <v-col cols="12">
                        <v-text-field dense outlined
                            :label="`Servicio de origen ${form.CodigoUpssOrigen? `(${form.CodigoUpssOrigen})`: ''}`"
                            v-model="form.UpssOrigenDescripcion"
                            hide-details="auto"
                            :error="form.errors.has('CodigoUpssOrigen')"
                            :error-messages="form.errors.get('CodigoUpssOrigen')"
                            :append-icon="'mdi-magnify'"
                            @click:append="openBuscarServicios('Origen')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="5">
                        <v-text-field dense outlined clearable
                            type="date"
                            label="Fecha Inicio"
                            v-model="form.FechaInicio"
                            hide-details="auto"
                            :error="form.errors.has('FechaInicio')"
                            :error-messages="form.errors.get('FechaInicio')"
                        >
                        </v-text-field>
                    </v-col>
                    <v-col cols="5">
                        <v-text-field dense outlined clearable
                            type="date"
                            label="Fecha Fin"
                            v-model="form.FechaFin"
                            hide-details="auto"
                            :error="form.errors.has('FechaFin')"
                            :error-messages="form.errors.get('FechaFin')"
                        >
                        </v-text-field>
                    </v-col>
                    <v-col>
                        <v-btn fab x-small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    

                </v-row>
                <v-row>
                    <v-col cols="12">
                        <v-data-table class="mt-2 elevation-2 rounded" :loading="loading" disable-sort disable-filtering dense
                            hide-default-footer
                            :headers="headers"
                            :items="items"
                        >
                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="2" md="2">
                        <v-select dense outlined
                            v-model="paginate.porPagina"
                            :items="[3, 10, 25, 50, 100]"
                            label="Por página"
                            hide-details="auto"
                            @change="getData()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="10">
                        <v-pagination
                            v-model="page"
                            :length="paginate.paginas"
                            total-visible="7"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>
               
            </v-card-text>
        </v-card>
        <BuscarServicios ref="BuscarServicios" @click:select="handleBuscarServicios" />
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
import BuscarServicios from '../Referencia/BuscarServicios.vue'
export default {

    props:{
        error: { type: Boolean },
        errorMessages: { type: String },
    },

    components:{
        BuscarServicios
    },

    data() {
        return {
            title: 'BANDEJA REFERIDOS ENVIADOS',
            icon: 'mdi-inbox-arrow-up',
            apiResource: '/refcon/integracion/bandeja-enviados',

            form : new Form({
                UpssOrigenDescripcion: null,
                CodigoUpsOrigen: null,
                CodigoIpressOrigen: null,
                FechaInicio: '2024-05-30',
                FechaFin: '2024-07-31',

            }),

            items: [],

            headers: [
                { text: 'Id Referencia', value: 'IdReferencia' },
                { text: 'N° Referencia', value: 'Numero' },
                { text: 'Upss Origen', value: 'UpsOrigen' },
                { text: 'Estado', value: 'Estado' },
                { text: 'Fecha Observado', value: 'FechaObservacion' },
                { text: 'Observación', value: 'Observacion' },
                
            ],

            dialog: false,
            loading: false,
            loadingMeta: false,

            page: 1,
            paginate: {
                paginas: 0,
                porPagina: 10,
                total: 0,
            }
        }
    },

    computed:{
        ...mapState({
            config: state => state.system.config,
        }),
    },

    methods: {

        async open(){
            this.items = []
            this.dialog = true
            this.form.CodigoIpressOrigen = this.config.CodigoEstablecimiento.replace(/^0+/, '')
        },

        async getData(){
            this.items = [];
            try {
                this.loading = true
                this.form.Pagina = this.page
                this.form.Limite = this.paginate.porPagina
                const {data} = await this.form.post(`${this.apiResource}`)
                if(data.success){
                    this.items = data.data.datos
                    this.paginate = data.data?.paginate
                }
                else{
                    const error = this.getErrors(data.data ?? '')
                    this.$toast('warning', data.message+'<br>'+error)
                }              
            } catch (error) {
                this.$toast('error', error)
            }finally{
                this.loading = false
            }
       },

        openBuscarServicios() {
            this.$refs.BuscarServicios.open(this.form.CodigoIpressOrigen)
        },

        handleBuscarServicios(item) {
            this.form.CodigoUpsOrigen = item.codUps
            this.form.UpssOrigenDescripcion = item.descripcion
        },

        getErrors(data){
            if(Array.isArray(data) &&
                data.every(e => typeof e === 'object' && e !== null)){
                    const items = data.map(e => `<li>${e.error}</li>`).join('')
                    return `<ul>${items}</ul>`
            }
            return data
        }


    }
}
</script>

<style>

</style>
