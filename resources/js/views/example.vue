<template>
    <div class="ma-3">
        <v-btn class="susalud">susalud button</v-btn>
        <v-data-table dense
            :headers="headers"
            :items="items"
            disable-sort
            disable-filtering
            disable-pagination
            hide-default-footer
            class="susalud-data-table"
        >
            
        </v-data-table>
        <v-data-table dense
            :headers="headers"
            :items="items"
            disable-sort
            disable-filtering
            disable-pagination
            hide-default-footer
        >
            
        </v-data-table>
    </div>
</template>

<script>
export default {
    data() {
        return {
            items: [],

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



<!-- <style>
.susalud-data-table.theme--light.v-data-table .v-data-table__wrapper th {
    background-color: var(--v-susalud-base);
    color: white !important;
}
</style> -->