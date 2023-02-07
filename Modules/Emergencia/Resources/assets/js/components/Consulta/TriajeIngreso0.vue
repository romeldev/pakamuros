<template>
    <v-card outlined color="#FCE4EC">
        <v-card-subtitle class="py-2">
            {{title}}
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-simple-table dense color="blue lighten-4" style="background-color: #FCE4EC;">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th width="14%" class="text-center">PA</th>
                        <th width="14%" class="text-center">FC</th>
                        <th width="14%" class="text-center">FR</th>
                        <th width="14%" class="text-center">T°</th>
                        <th width="14%" class="text-center">Peso (kg)</th>
                        <th width="14%" class="text-center">Talla (cm)</th>
                        <th width="14%" class="text-center">SAT02 (%)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td width="14%" class="text-center">{{sv.Presion}}</td>
                        <td width="14%" class="text-center">{{sv.Fc}}</td>
                        <td width="14%" class="text-center">{{sv.Fr}}</td>
                        <td width="14%" class="text-center">{{sv.Temp}}</td>
                        <td width="14%" class="text-center">{{sv.Peso}}</td>
                        <td width="14%" class="text-center">{{sv.Talla}}</td>
                        <td width="14%" class="text-center">{{sv.Sato2}}</td>
                    </tr>
                </tbody>
            </template>
        </v-simple-table>
    </v-card>
</template>

<script>
export default {
    props: {
        sv: { type: Object }
    },

    data() {
        return {
            title: 'TRIAJE DE INGRESO'
        }
    }
}
</script>

<style>

</style>
