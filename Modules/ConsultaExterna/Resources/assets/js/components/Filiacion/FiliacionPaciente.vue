<template>
    <v-card outlined>
        <v-simple-table dense>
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
                        <th width="100">Nombres</th>
                        <td>{{ paciente.ApellidosNombres }}</td>
                    </tr>
                    <tr>
                        <th>N° Historia</th>
                        <td>{{ paciente.NumeroHistoria }}</td>
                    </tr>
                    <tr>
                        <th>N° Archivo</th>
                        <td>{{ paciente.NumeroArchivo }}</td>
                    </tr>
                    <tr>
                        <th>FechaNacimiento</th>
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
                        <th>Telefono</th>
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
            title: 'II.- INFORMACION - PACIENTE',
        }
    },
}
</script>

<style>

</style>
