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
                <v-skeleton-loader v-if="busy" type="table"></v-skeleton-loader>
                <table v-else width="100%">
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
                                        <th :rowspan="evoRows(estancia.Evoluciones)">
                                            N°{{ estancia.Secuencia }}<br>
                                            {{ estancia.FechaRegistro | moment('DD/MM/YYYY H:mm')}}<br>
                                            {{ estancia.Servicio }}<br>
                                            {{ estancia.MedicoRecibe }}
                                        </th>
                                    </template>

                                    <!-- Muestra Fecha y Médico solo una vez por evolución -->
                                    <template v-if="d === 0">
                                        <td :rowspan="evolucion.Diagnosticos.length">
                                            {{ evolucion.Fecha | moment('DD/MM/YYYY H:mm')}}<br>
                                            {{ evolucion.Medico }}
                                        </td>
                                    </template>

                                    <!-- Itera sobre los diagnósticos -->
                                    <td id="selected">{{ diagnostico.Codigo }}</td>
                                    <td id="selected">{{ diagnostico.Diagnostico }}</td>
                                    <td id="selected">{{ diagnostico.OrdenDx }}</td>
                                    <td id="selected">
                                        <v-tooltip bottom>
                                            <template v-slot:activator="{ on, attrs }">
                                                <v-btn v-bind="attrs" v-on="on" icon @click="clickItem(diagnostico)">
                                                    <v-icon>mdi-gesture-tap</v-icon>
                                                </v-btn>
                                            </template>
                                            <span>
                                                {{ `Seleccionar Dx (${diagnostico.Codigo}) ${diagnostico.Diagnostico}` }}
                                            </span>
                                        </v-tooltip>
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
import moment from 'moment';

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

        evoRows(evoluciones) {
            return evoluciones.reduce((acc, evolucion) => acc + evolucion.Diagnosticos.length, 0)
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
    border: 1px solid #E6AF47;
    padding: 2px;
    text-align: center !important;
}

th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}

tr:hover #selected {
    cursor: pointer;
    background-color: #fdf7ec;
}

.text-center {
    text-align: center !important;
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
