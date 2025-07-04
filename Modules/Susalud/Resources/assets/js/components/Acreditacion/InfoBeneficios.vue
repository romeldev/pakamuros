<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold susalud--text text--lighten-1">{{ title }}</span>
        </v-card-subtitle>
        <!-- <v-divider class="my-0"></v-divider> -->
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                class="susalud-data-table"
            >
                <template v-slot:[`item.coPagoFijo`]="{ item }" >
                    {{ `${item.coPagoFijo} ${item._coTiMoneda} POR SERVICIO` }}
                </template>
                <template v-slot:[`item.coPagoVariable`]="{ item }" >
                    {{ `CUBIERTO AL ${item.coPagoVariable}%` }}
                </template>
                <template v-slot:[`item.msgConEspeciales`]="{ item }" >
                    <div v-if="item.msgConEspeciales">
                        {{ item.msgConEspeciales }}
                    </div>
                    <div v-if="item.msgObs">
                        {{ item.msgObs }}
                    </div>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        items: {
            type: Array,
            default: () => [],
        },
    },
    data() {
        return {
            title: 'LISTADO DE BENEFICIOS',


            headers: [
                { text: 'Código', value: 'coTiCobertura' },
                { text: 'Beneficios', value: 'coSubTiCobertura' },
                { text: 'Restricciones', value: '_coInRestriccion' },
                { text: 'Copago fijo', value: 'coPagoFijo' },
                { text: 'Copago variable', value: 'coPagoVariable' },
                { text: 'Fin.Carencia', value: 'feFinCarencia' },
                { text: 'Cond.Especial/Obs', value: 'msgConEspeciales' },
            ],
        }
    },
}
</script>