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
                    <!-- <tr>
                        <th width="100">Especialidad</th>
                        <td>{{ cama.EspecialidadServicioActual }}</td>
                    </tr> -->
                    <tr>
                        <th>Cama</th>
                        <td>{{ cama.Codigo }}</td>
                        <th>Cama</th>
                        <td>{{ cama.Codigo }}</td>
                    </tr>
           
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
            title: 'I.- INFORMACION - CAMA',
        }
    },
}
</script>

<style>

</style>
