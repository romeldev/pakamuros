<template>
    <v-card outlined>
        <v-simple-table dense class="custom-table">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" colspan="2">
                            {{ title }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th width="100">Cuenta</th>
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
                        <th>Servicio</th>
                        <td>{{ estanciaIngreso.Servicio }}</td>
                    </tr>

                    <tr>
                        <th>Fecha</th>
                        <td>{{ atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm a') }}</td>
                    </tr>

                    <tr>
                        <th>Medico</th>
                        <td>{{ estanciaIngreso.MedicoRecibe }}</td>
                    </tr>

                    <tr>
                        <th>Motivo Emergencia</th>
                        <td>{{ atencion?.Triaje?.MotivoConsulta }}</td>
                    </tr>


                    <tr>
                        <th>Diagnosticos</th>
                        <td>
                            <ul class="mb-0">
                                <li
                                    v-for="(diagnostico, key) in diagnosticos"
                                    :key="key"
                                    v-html="`${diagnostico.Codigo} - ${diagnostico.Diagnostico}`"
                                ></li>
                            </ul>

                        </td>
                    </tr>

                    <tr>
                        <th>Estancia Hospitalaria</th>
                        <!-- <td>{{ $moment( atencion.FechaHoraIngreso ).countdown().toString() }}</td> -->
                        <td>{{ countdown }}</td>
                    </tr>
                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
export default {
    props: {
        atencion: { type: Object },
        estanciaIngreso: { type: Object },
        diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            title: 'I.- INFORMACION - INGRESO',

            countdown: '',

        }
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
            // this.countdown = `${days}d ${hours}h ${minutes}m ${seconds}s`
        }
    }
}
</script>


<style scoped>
/* Estilo para los encabezados de la tabla específica */
.custom-table  th {
    background: #e2bcbc !important; /* Color de fondo claro */
    color: #4a4a4a !important; /* Color del texto */
    font-weight: bold; /* Asegura que el texto sea negrita si es necesario */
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
