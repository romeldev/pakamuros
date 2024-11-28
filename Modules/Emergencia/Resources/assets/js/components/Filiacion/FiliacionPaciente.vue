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
                        <th width="110">Nombres</th>
                        <td>{{ paciente.ApellidosNombres }}</td>
                    </tr>
                    <!-- <tr>
                        <th>{{ paciente.DocIdentidad }}</th>
                        <td>{{ paciente.NroDocumento }}</td>
                    </tr> -->
                    <tr>
                        <th>N° Historia</th>
                        <td>{{ paciente.NumeroHistoria }}</td>
                    </tr>
                    <tr>
                        <th>N° Archivo</th>
                        <td>{{ paciente.NumeroArchivo }}</td>
                    </tr>
                    <tr>
                        <th>F. Nacimiento</th>
                        <td>{{ paciente.FechaNacimiento |moment('DD/MM/YYYY') }}</td>
                    </tr>
                    <tr>
                        <th>Edad</th>
                        <td>{{ paciente.EdadText }}</td>
                    </tr>
                    <tr>
                        <th>Sexo</th>
                        <td>{{ paciente.Sexo }}</td>
                    </tr>
                    <tr>
                        <th>Teléfono</th>
                        <td>{{ paciente.Telefono }}</td>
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
    },

    data() {
        return {
            title: 'II.- INFORMACIÓN - PACIENTE',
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
