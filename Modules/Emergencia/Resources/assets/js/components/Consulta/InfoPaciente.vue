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
                    <span v-if="prop.value=='FechaIngreso'">
                        casts date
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
            icon: 'mdi-account',
            title: 'PACIENTE',
            expand: true,
            loading: false,

            item: {},

            showProps: [
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'Edad', value: 'EdadText' },
                { text: 'Sexo', value: 'Sexo' },
                { text: 'Ocupacon', value: 'Ocupacion' },
                { text: 'EstadoCivil', value: 'EstadoCivil' },
            ],
        }
    },

    mounted() {
        // this.getData('77185')
    },

    methods: {
        async getData(IdPaciente) {
            try {
                this.loading = true
                const {data} = await axios.get(`/emergencia/pacientes/${IdPaciente}/info`)
                this.item = data.data
            } catch (error) {
                this.$toast('error', 'No se pudo cargar los datos del paciente')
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