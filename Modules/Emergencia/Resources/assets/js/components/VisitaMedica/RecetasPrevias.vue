<template>
    <div>
        <!-- detail -->
        <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
            <v-card>
                <v-card-title>
                    <v-icon left v-if="icon">{{icon}}</v-icon>
                    {{ form.Punto }}
                    <v-spacer></v-spacer>
                    <v-btn icon @click="closeForm()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-card-text class="pt-3">
                    <!-- detalles -->
                    <v-data-table dense
                        :headers="_headers"
                        :items="form.detalles"
                        hide-default-footer
                        disable-filtering
                        disable-pagination
                        disable-sort
                        mobile-breakpoint="0"
                        :loading="loadingDetalle"
                    >
                        <template v-slot:[`item.index`]="{ index }" >
                            {{index + 1}}
                        </template>

                        <!-- IdDiagnostico -->
                        <template v-slot:[`item.IdDiagnostico`]="{ item }" >
                            <span :title="item.Diagnostico">
                                {{ item.CodigoDiagnostico }}
                            </span>
                        </template>
                        <!-- Hay -->
                        <template v-slot:[`item.Hay`]="{ item }" >
                            <v-icon color="green" small v-if="item.Hay">mdi-check</v-icon>
                        </template>
                    </v-data-table>
                </v-card-text>
            </v-card>
        </v-dialog>

        <!-- list  -->
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                V: {{ this.IdVisitaMedica }}
                <v-spacer></v-spacer>
            </v-card-subtitle>
            <v-divider class="my-0" />

            <v-card-text class="px-0 py-0">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    disable-sort
                    disable-filtering
                    disable-pagination
                    hide-default-footer
                    :loading="loading"
                >

                    <template v-slot:[`item.Fecha`]="{ item }">
                        {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                    </template>

                    <template v-slot:[`item.actions`]="{ item }">
                        <v-btn icon small @click="openForm(item)" title="Ver Detalle">
                            <v-icon small>mdi-eye</v-icon>
                        </v-btn>
                        <v-btn icon small @click="copyReceta(item)" title="Copiar Receta"
                            :disabled="loadingCopy"
                        >
                            <v-icon small>mdi-content-copy</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </div>
</template>

<script>
export default {

    props: {
        IdVisitaMedica: { type: Number },
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdMedico: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdCuenta: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-history',
            title: 'PREVIAS',

            items: [],
            loading: false,
            dialog: false,
            loadingDetalle: false,

            headers: [
                { text: 'Codigo', value: 'IdReceta' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Medico', value: 'Medico' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Estado', value: 'Estado' },
                { text: 'Punto', value: 'Punto' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            form: new Form({
                IdPunto: null,
                IdReceta: null,
                Punto: null,
                detalles: [],
            }),

            loadingCopy: false,
            indexCopy: null,
        }
    },

    computed: {
        _detailTitle() {
            return 'titulo'
        },

        _headers() {
            if( this.form.IdPunto==5){ // Farmacia
                return [
                    { value: 'Nombre', text: ' NOMBRE' },
                    { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Hay', text: 'HAY', width: '30', align: 'center' }, //Hay haySaldo
                    { value: 'Dosis', text: 'DOSIS', width: '80', align: 'center'  },
                    { value: 'Via', text: 'VIA', width: '130', align: 'center'  },
                    { value: 'Observaciones', text: 'FRECUENCIA', width: '200', align: 'center' },
                ]
            }else if( this.form.IdPunto==0){// Otros
                return [
                    { value: 'Nombre', text: ' NOMBRE' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Observaciones', text: 'OBS', width: '200', align: 'center' },
                ]
            }else {
                return [
                    { value: 'Nombre', text: ' NOMBRE' },
                    { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Hay', text: 'HAY', width: '30', align: 'center' }, //Hay Cpt
                    { value: 'Observaciones', text: 'OBS', width: '200', align: 'center' },
                    { value: 'Resultado', text: 'Resultado' },
                ]
            }
        }
    },

    methods: {
        async openForm(item) {
            this.dialog = true
            const itemTmp = JSON.parse(JSON.stringify(item))
            this.form.fill(itemTmp)
            await this.getDetalles(itemTmp.IdReceta) //consultar detalle
            console.log(this.form.data())
        },

        closeForm(){
            this.form.reset()
            this.dialog = false
        },

        async getDetalles(IdReceta) {
            try {
                this.loadingDetalle = true
                const {data} = await axios.get(`/emergencia/visitas-medicas/${this.IdVisitaMedica}/recetas-previas/${IdReceta}`)
                this.form.detalles = data.data
            } catch (error) {
                this.$toast('error', 'No se pudo consultar las recetas y solicitudes previas')
            } finally {
                this.loadingDetalle = false
            }
        },

        async getData(IdVisitaMedica) {
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/visitas-medicas/${this.IdVisitaMedica}/recetas-previas`)
                this.items = data.data
            } catch (error) {
                this.$toast('error', 'No se pudo consultar las recetas y solicitudes previas')
            } finally {
                this.loading = false
            }
        },

        async copyReceta(item) {
            // 1. consultar la receta y detalle
            // 2. consultar precios de los detalles

            console.log(item.IdReceta)
            try {
                this.loadingCopy = true
                const {data} = await axios.get(`/emergencia/recetas/${item.IdReceta}`)
                // this.$emit('click:copy', data.data)

                const receta = data.data

                 let newReceta = {
                    IdReceta: null,
                    Fecha: null,
                    IdPuntoCarga: receta.IdPuntoCarga,
                    IdCuenta: this.IdCuenta,
                    IdServicio: this.IdServicio,
                    IdMedico: this.IdMedico,
                    IdVisitaMedica: this.IdVisitaMedica,
                    IdEstado: 1,
                }

                // {
                //     "IdProducto": 850,
                //     "IdDiagnostico": 3,
                //     "CodigoDiagnostico": "A00.9",
                //     "Cantidad": "2",
                //     "Nombre": "LIDOCAINA 2% SIN PRESERVANTE X 20 ML, INYECTABLE",
                //     "Codigo": "04390",
                //     "Observaciones": "cada 12 horas",
                //     "IdDosis": 1,
                //     "IdVia": 1,
                //     "saldoActual": "399", //se consulta
                //     "Precio": "3.5000", //se consulta
                //     "Hay": true //se consulta
                // }

                const detalles = receta.detalles.map(x => {
                    return {
                        IdProducto: x.IdProducto,
                        IdPuntoCarga: receta.IdPuntoCarga,
                        IdDiagnostico: x.IdDiagnostico, //verificar si el diagnostico aun existe sino establecer en null
                        CodigoDiagnostico: x.CodigoDiagnostico, //verificar si el diagnostico aun existe sino establecer en null
                        Cantidad: x.Cantidad,
                        Nombre: x.Nombre,
                        Codigo: x.Codigo,
                        Observaciones: x.Observaciones,
                        IdDosis: x.IdDosis,
                        IdVia: x.IdVia,
                    }
                })

                const result = await this.getPrecioStock(detalles)
                if(result=='error') return

                newReceta.detalles = result

                this.$emit('click:copy', newReceta)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo consultar los datos de la receta')
            } finally {
                this.loadingCopy = false
            }
        },


        async getPrecioStock(items, IdFarmacia=null) {
            try {
                const {data} = await axios.post('/buscar/medicamentos/precios-saldos-dinamic', {
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                    items,
                    IdFarmacia
                })
                return data.data
            } catch (error) {
                this.$toast('Error', 'No se pudo obtener precios de items')
                return 'error'
            }
        },
    }
}
</script>

<style>

</style>
