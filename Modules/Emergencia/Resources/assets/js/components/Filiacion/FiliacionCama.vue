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
                        <td>{{ cama.EspecialidadActual }}</td>
                    </tr>
                    <tr>
                        <th>Cama</th>
                        <td>{{ cama.Codigo }}</td>
                    </tr>
                    <tr>
                        <th>Tipo</th>
                        <td>{{ cama.Tipo?.Descripcion }}</td>
                    </tr>
                    <tr>
                        <th>Estado</th>
                        <td>
                            <v-chip x-small dark
                                v-if="cama.Estado?.IdEstadoCama"
                                :color="cama.Estado?.Color"
                            >{{ cama.Estado?.Descripcion }}</v-chip>
                        </td>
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
            title: 'III.- INFORMACIÓN - CAMA',
        }
    },
}
</script>

<style>

</style>
