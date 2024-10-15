<template>
    <v-dialog v-model="dialog" width="80rem" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">

        <v-card :loading="busy">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <table width="100%">
                    <thead>
                        <tr>
                            <th rowspan="2">Estancia</th>
                            <th rowspan="2">Evolución</th>
                            <th colspan="3">Diagnostico</th>
                            <th rowspan="2">Acción</th>
                        </tr>
                        <tr>
                            <th>Codigo</th>
                            <th>Descripción</th>
                            <th>Tipo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template v-for="(estancia, e) in records">
                            <template v-for="(evolucion, ev) in estancia.Evoluciones">
                                <tr v-for="(diagnostico, d) in evolucion.Diagnosticos" :key="`${e}${ev}${d}`">
                                    <!-- Muestra Secuencia, Servicio y MedicoRecibe solo una vez por estancia -->
                                    <template v-if="ev === 0 && d === 0">
                                        <td :rowspan="estancia.Evoluciones.length * evolucion.Diagnosticos.length">
                                            {{ estancia.Secuencia }}<br>
                                            {{ estancia.Servicio }}<br>
                                            {{ estancia.MedicoRecibe }}
                                        </td>
                                    </template>

                                    <!-- Muestra FechaHora y Médico solo una vez por evolución -->
                                    <template v-if="d === 0">
                                        <td :rowspan="evolucion.Diagnosticos.length">
                                            {{ evolucion.FechaHora }}<br>
                                            {{ evolucion.Medico }}
                                        </td>
                                    </template>

                                    <!-- Itera sobre los diagnósticos -->
                                    <td>{{ diagnostico.Codigo }}</td>
                                    <td>{{ diagnostico.Diagnostico }}</td>
                                    <td>{{ diagnostico.OrdenDx }}</td>
                                    <td>
                                        <v-btn icon @click="clickItem(diagnostico)">
                                            <v-icon>mdi-gesture-tap</v-icon>
                                        </v-btn>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        Secuencia: { type: Number },
    },
    data: () => ({
        icon: 'mdi-file-eye-outline',
        title: 'DIAGNÓSTICOS MEDICOS',
        dialog: false,
        busy: false,
        records: [],
        meta: [],
    }),

    mounted() {
    },

    methods: {
        async getMeta() {
            try {
                this.busy = true
                let params = { service: 'getDiagnosticosMedBySecuencia' }
                params.params = { IdAtencion: this.IdAtencion, Secuencia: this.Secuencia }
                let { data } = await this.$fetchCommon('/enfermeria/common', params)
                console.log(data)
                this.records = data
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.busy = false
            }
        },

        async open() {
            this.dialog = true;
            await this.getMeta();
        },

        close() {
            this.dialog = false;
        },

        clickItem(item) {
            this.$emit('click:item', item)
        },
    }
}
</script>

<style scoped>
table {
    border-collapse: collapse;
    width: 100%;
}

th,
td {
    border: 1px solid #ddd;
    padding: 2px;
    text-align: center;
}

th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover {
    background-color: #f2f2f2;
}

.text-center {
    text-align: center;
}

.matched {
    background-color: #90CAF9 !important;
}

tr.matched>td {
    background-color: #90CAF9 !important;
}

td {
    text-align: center;
}

td:last-child {
    text-align: left;
}
</style>

