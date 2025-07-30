<template>
    <v-dialog
        v-model="dialog"
        scrollable width="800"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loadingMeta">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!--v-col cols="12">
                        <v-text-field dense outlined
                            :label="`Servicio de origen ${form.CodigoUpssOrigen? `(${form.CodigoUpssOrigen})`: ''}`"
                            v-model="form.UpssOrigenDescripcion"
                            hide-details="auto" clearable
                            :error="form.errors.has('CodigoUpssOrigen')"
                            :error-messages="form.errors.get('CodigoUpssOrigen')"
                            :append-icon="'mdi-magnify'"
                            @click:append="openBuscarServicios('Origen')"
                        ></v-text-field>
                    </v-col-->
                    <v-col cols="12" sm="5">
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
                    <v-col cols="10" sm="5">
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
                    <v-col cols="2" sm="1" md="1">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-col cols="12">
                        <v-data-table class="mb-2 elevation-2 rounded" :loading="loading" disable-sort disable-filtering dense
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
                            label="Ítems por página"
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
                FechaInicio: this.$moment().subtract(30, 'days').format('YYYY-MM-DD'),
                FechaFin: this.$moment().format('YYYY-MM-DD'),

            }),

            items: [],

            headers: [
                { text: 'ID Referencia', value: 'IdReferencia', align: 'center' },
                { text: 'N° Referencia', value: 'Numero', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Fecha Observado', value: 'FechaObservacion', align: 'center' },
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
