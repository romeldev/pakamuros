<template>
    <v-card outlined :loading="loading">
        <v-card-subtitle class="d-flex py-2">
            <v-icon v-if="icon" left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn icon small @click="expand=!expand">
                <v-icon>{{ expand? 'mdi-menu-up': 'mdi-menu-down' }}</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-divider class="my-0"></v-divider>

        <v-card-text v-show="expand" class="pa-0">
           <v-list class="py-0" dense>
                <v-list-item-group v-model="itemGroup" color="orange">
                    <v-list-item three-line
                        v-for="(item, key) in items"
                        :key="key"
                    >
                        <v-list-item-content>
                            <v-list-item-title>{{item.Servicio}}</v-list-item-title>
                            <v-list-item-subtitle>
                                {{ item.MedicoOrdena }}
                            </v-list-item-subtitle>
                            <v-list-item-subtitle>
                                {{ item.FechaHoraOcupacion | moment('DD/MM/YYYY HH:mm') }}
                            </v-list-item-subtitle>
                        </v-list-item-content>
                    </v-list-item>
                </v-list-item-group>
           </v-list>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-home-thermometer',
            title: 'ESTANCIA',
            expand: true,
            loading: false,

            itemGroup: null,

            items: [],

            showProps: [
                { text: 'Tipo Servicio', value: 'TipoServicio' },
                { text: 'Origen', value: 'Origen' },
                { text: 'Servicio Ingreso', value: 'ServicioIngreso' },
                { text: 'Medico Ingreso', value: 'MedicoIngreso' },
                { text: 'Fecha', value: 'FechaHoraIngreso' },
                { text: 'Gravedad', value: 'Gravedad' },
                { text: 'Financiamiento', value: 'TipoFinanciamiento' },
            ],

            estancia: null,
        }
    },

    watch: {
        itemGroup(value) {
            if( value!=undefined ) {
                const estanciaTmp = this.items[value]
                if(this.estancia==null || (this.estancia.IdEstanciaHospitalaria != estanciaTmp.IdEstanciaHospitalaria) ){
                    this.estancia = estanciaTmp
                    this.selectEstancia()
                }
            }
        }
    },

    mounted() {
        // this.getData('328586')
    },

    computed: {
        _FechaIngreso() {
            return this.item.FechaHoraIngreso? this.$moment(this.item.FechaHoraIngreso).format('DD/MM/YYYY HH:mm'): '' 
        }
    },

    methods: {
        selectEstancia() {
            console.log('estancia seleccionada')
        },

        async getData(IdAtencion) {
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/atenciones/${IdAtencion}/info-estancias`)
                this.items = data.data
                this.itemGroup = 0
            } catch (error) {
                this.$toast('error', 'No se pudo cargar los datos de la admision')
            } finally {
                this.loading = false
            }
        }
    },
}
</script>

<style scoped>
    .list-items {
        list-style: none;
        padding-top: 12px;
        padding-left: 12px;
    }
</style>