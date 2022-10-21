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
            <ul class="list-items">
                <li
                    v-for="(prop, key) in showProps"
                    :key="key"
                >
                    <span v-if="prop.value=='FechaHoraIngreso'">
                        {{prop.text}} {{ _FechaIngreso }}
                    </span>
                    <span v-else>
                        {{prop.text}} : {{ item[prop.value]}}
                    </span>
                </li>
            </ul>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-file',
            title: 'ADMISION',
            expand: true,
            loading: false,

            item: { },

            showProps: [
                { text: 'Tipo Servicio', value: 'TipoServicio' },
                { text: 'Origen', value: 'Origen' },
                { text: 'Servicio Ingreso', value: 'ServicioIngreso' },
                { text: 'Medico Ingreso', value: 'MedicoIngreso' },
                { text: 'Fecha', value: 'FechaHoraIngreso' },
                { text: 'Gravedad', value: 'Gravedad' },
                { text: 'Financiamiento', value: 'TipoFinanciamiento' },
            ],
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
        async getData(IdAtencion) {
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/atenciones/${IdAtencion}/info`)
                this.item = data.data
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