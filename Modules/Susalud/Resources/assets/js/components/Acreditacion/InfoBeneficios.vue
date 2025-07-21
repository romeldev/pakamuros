<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <span class="font-weight-bold susalud--text text--lighten-1">{{ title }}</span>
        </v-card-subtitle>
        <!-- <v-divider class="my-0"></v-divider> -->
        <v-card-text class="pa-0">
            <v-data-table dense
                :headers="headers"
                :items="[solicitud]"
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
                <template v-slot:[`item._obs`]="{ item }" >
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
        solicitud: {
            type: Object,
        },
    },
    data() {
        return {
            title: 'LISTADO DE BENEFICIOS',

            headers: [
                { text: 'Código', value: '_coCobertura' },
                { text: 'Beneficios', value: 'deflagCG' },
                { text: 'Restricciones', value: '_coInRestriccion' },
                { text: 'Copago fijo', value: '_coPagoFijo' },
                { text: 'Copago variable', value: '_coPagoVariable' },
                { text: 'Fin.Carencia', value: '_feFinCarencia' },
                { text: 'Observacion/Cond.Esp', value: '_msgObsEsp' },
            ],
        }
    },

    methods: {
        async onSearch(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>