<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span>Cama</span>
        </v-card-subtitle>
        <v-divider class="m-0"></v-divider>
        <v-card-text class="p-0">
            <v-simple-table dense>
                <template v-slot:default>
                    <thead>
                        <tr>
                            <th class="text-center" colspan="2">
                                I.- INFORMACION - CAMA
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th width="100">Especialidad</th>
                            <td></td>
                        </tr>
                        <tr>
                            <th>Cama</th>
                            <td></td>
                        </tr>
                        <tr>
                            <th>Tipo</th>
                            <td></td>
                        </tr>
                        <tr>
                            <th>Estado</th>
                            <td></td>
                        </tr>
                        <tr>
                            <th>Habitacion</th>
                            <td></td>
                        </tr>
                        <tr>
                            <th>Oxigeno</th>
                            <td></td>
                        </tr>
                    </tbody>
                </template>
            </v-simple-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            title: 'Cama',
        }
    },
}
</script>

<style>

</style>
