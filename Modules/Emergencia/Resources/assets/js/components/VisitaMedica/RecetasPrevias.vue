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
                        :loading="loading"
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
                        <v-btn icon small @click="copyReceta(item)" title="Copiar Receta">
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
        IdVisitaMedica: { type: Number }
    },

    data() {
        return {
            icon: 'mdi-history',
            title: 'PREVIAS',

            items: [],
            loading: false,
            dialog: false,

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
            })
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
                this.loading = true
                const {data} = await axios.get(`/emergencia/visitas-medicas/${this.IdVisitaMedica}/recetas-previas/${IdReceta}`)
                this.form.detalles = data.data
            } catch (error) {
                this.$toast('error', 'No se pudo consultar las recetas y solicitudes previas')
            } finally {
                this.loading = false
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

        copyReceta(item) {
            alert('copiar receta', item)
        },
    }
}
</script>

<style>

</style>
