<template>
    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table ">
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
                        <th width="100">Especialidad</th>
                        <td>{{ cama.EspecialidadServicioActual }}</td>
                    </tr>
                    <tr>
                        <th>Cama</th>
                        <td>{{ cama.Codigo }}</td>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <td>{{ cama.TipoCama }}</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>
                            <v-chip x-small dark
                                :color="cama.EstadoCamaColor"
                                v-html="cama.EstadoCama"
                                v-if="cama.IdCama"
                            ></v-chip>
                        </td>
                    </tr>
                    <!-- <tr>
                        <th>Habitacion</th>
                        <td></td>
                    </tr>
                    <tr>
                        <th>Oxigeno</th>
                        <td></td>
                    </tr> -->
                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
export default {
    props: {
        cama: {
            type: Object,
        },
    },

    data() {
        return {
            title: 'III.- INFORMACION - CAMA',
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
