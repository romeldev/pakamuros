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
                        <th width="130">N° Cuenta</th>
                        <td>
                            {{ atencion.IdCuenta }}
                            <v-chip class="ml-2" x-small dark
                                :color="atencion.EstadoCuentaColor"
                            >{{atencion.EstadoCuenta}}</v-chip>
                        </td>
                    </tr>
                    <tr>
                        <th>Consultorio</th>
                        <td>{{ atencion.ServicioIngreso }}</td>
                    </tr>

                    <tr>
                        <th>Fecha Ingreso</th>
                        <td>{{ atencion.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm a') }}</td>
                    </tr>

                    <tr>
                        <th>P. de la Salud</th>
                        <td>{{ atencion.MedicoIngreso }}</td>
                    </tr>
                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
export default {
    props: {
        paciente: {
            type: Object,
        },
        atencion: { type: Object },
    },

    data() {
        return {
            title: 'III.- INFORMACIÓN - SOLICITANTE',
        }
    },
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
