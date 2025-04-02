<template>
    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table ">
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
                        <th width="100">Destino</th>
                        <td>{{ alta?.Destino }}</td>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <td>{{ alta?.TipoAlta }}</td>
                    </tr>
                    <tr>
                        <th>Fecha Alta</th>
                        <td>{{ alta?.Fecha ? $moment(alta.Fecha).format('DD/MM/YYYY HH:mm') : '' }}</td>
                    </tr>
                    <!--tr>
                        <th>Edad</th>
                        <td>{{ paciente.EdadText }}</td>
                    </tr>
                    <tr>
                        <th>Sexo</th>
                        <td>{{ paciente.Sexo }}</td>
                    </tr-->
                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
export default {
    props: {
        alta: { type: Object},
    },

    data() {
        return {
            title: 'IV.- INFORMACIÓN - EGRESO',
        }
    },

    computed:{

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
