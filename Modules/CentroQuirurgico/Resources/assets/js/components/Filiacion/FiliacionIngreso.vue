<template>
    <v-card outlined>
        <v-simple-table dense  class="theme--light.v-data-table">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" style="background-color: #115884; color: white !important;" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th width="100">N° Cuenta</th>
                        <td>
                            {{ atencion.IdCuenta }}
                            <v-chip class="ml-3" x-small dark
                                :color="atencion.EstadoCuentaColor"
                            >{{atencion.EstadoCuenta}}</v-chip>
                        </td>
                    </tr>

                    <tr>
                        <th>Financiamiento</th>
                        <td>
                            {{ atencion.FuenteFinanciamiento }}
                            <span
                                v-if="atencion.IdFuenteFinanciamiento==3"
                                v-html="atencion.CodigoAsegurado"
                            ></span>
                        </td>
                    </tr>

                    <tr>
                        <th>Consultorio</th>
                        <td>{{ atencion.EstanciaIngreso }}</td> 
                    </tr>

                    <tr>
                        <th>Fecha Ingreso</th>
                        <td>{{ atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm a') }}</td>
                    </tr>

                    <tr>
                        <th>P. de la salud</th>
                        <td>{{ atencion.MedicoIngreso }}</td>
                    </tr>

                    <tr>
                        <th>Diagnósticos</th>
                        <td>
                            <ul style="padding-left: 0px; margin-bottom: 0; list-style-type: none;">
                                <li v-for="(diagnostico, key) in diagnosticosIngreso" :key="key">
                                    <b>{{diagnostico.Codigo}}:</b> {{diagnostico.Diagnostico}} - <i>({{ diagnostico.SubClasificacionDx }})</i>
                                </li>
                            </ul>
                        </td>
                    </tr>
                    <tr>
                        <th>Motivo Emergencia</th>
                        <td></td>
                    </tr>
                    <!-- <tr>
                        <th>DX Egreso</th>
                        <td>
                            <ul style="padding-left: 0px; margin-bottom: 0; list-style-type: none;">
                                <li v-for="(diagnostico, key) in diagnosticosEgreso" :key="key">
                                    <b>{{diagnostico.Codigo}}:</b> {{diagnostico.Diagnostico}} - <i>({{ diagnostico.SubClasificacionDx }})</i>
                                </li>
                            </ul>
                        </td>
                    </tr> -->

                    <!-- <tr>
                        <th>Cond.Estab</th>
                        <td>{{ condiciones.find(x => x.value == atencion.IdTipoCondicionAlEstab)?.text }}</td>
                    </tr>
                    <tr>
                        <th>Cond.Servicio</th>
                        <td>{{ condiciones.find(x => x.value == atencion.IdTipoCondicionAlServicio)?.text }}</td>
                    </tr> -->

                </tbody>
            </template>
        </v-simple-table>
        <!-- <pre>{{ condiciones }}</pre> -->
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

export default {
    props: {
        atencion: { type: Object },
    },

    data() {
        return {
            title: 'I.- INFORMACIÓN - INGRESO',

            countdown: '',
        }
    },

    computed: {
        ...mapState({
            condiciones: state => state.repo.maestras.tiposCondicionPaciente,
        }),

        diagnosticosIngreso(){
            return this.atencion.Diagnosticos.filter(x => x.IdClasificacionDx == 2);
        },

        diagnosticosEgreso(){
            return this.atencion.Diagnosticos.filter(x => x.IdClasificacionDx == 3);
        },
    },

    mounted() {
        this.updateCountdown();
        this.timer = setInterval(this.updateCountdown, 1000);
    },

    beforeDestroy() {
        clearInterval(this.timer);
    },

    methods: {
        updateCountdown() {
            let fecha = this.atencion.FechaHoraIngreso
            // fecha = '2023-02-06 15:09:00'
            let diff = this.$moment().diff(this.$moment(fecha));
            let days = Math.floor(diff / (1000 * 60 * 60 * 24));
            let hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            let minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((diff % (1000 * 60)) / 1000);

            if(days == 0){
                if(hours == 0){
                    if(minutes == 0){
                        this.countdown = `${seconds} segundos`;
                    }else {
                        this.countdown = `${minutes} minutos`;
                    }
                }else {
                    this.countdown = `${hours} horas`;
                }
            }else {
                this.countdown = `${days} dias`;
            }
        }
    }
}
</script>

<style scoped>
.theme--light.v-data-table .v-data-table__wrapper th {
    background: #fff; /* Color de  124A71 fondo oscuro */
    color: rgb(15, 14, 14) !important;
}

/* Estilo para el cuerpo de la tabla (por defecto) */
.custom-table tbody td {
    background: #ffffff; /* Fondo de las celdas del cuerpo */
    color: #333333; /* Color del texto de las celdas */
}

/* Opcional: fondo alternativo para filas pares e impares */
.custom-table tbody tr:nth-child(even) {
    background: #f9f9f9; /* Fondo alternativo para las filas pares */
}

.custom-table tbody tr:nth-child(odd) {
    background: #ffffff; /* Fondo alternativo para las filas impares */
}

</style>
