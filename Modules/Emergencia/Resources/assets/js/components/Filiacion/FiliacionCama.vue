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

<style>

</style>
