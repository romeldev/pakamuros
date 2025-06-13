<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
    >
        <v-card :loading="loadingMeta">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-data-table dense
                    :items-per-page="10"
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-sort
                    class="elevation-2 rounded"
                >
                <template v-slot:[`item.mes`]="{ item }">
                    {{ meses[item.mes] }}
                </template>
                </v-data-table>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>

export default {

    props:{
        error: { type: Boolean },
        errorMessages: { type: String },
    },

    data() {
        return {
            title: 'LISTADO DE PERIODOS',
            icon: 'mdi-calendar-blank-multiple',
            apiResource: '/his/HISMINSA/listar-periodos',

            items: [],

            headers: [
                { text: 'Año', value: 'anio', align: 'center' },
                { text: 'Mes', value: 'mes' },
            ],

            meses: {
                1 : 'Enero',
                2 : 'Febrero',
                3 : 'Marzo',
                4 : 'Abril',
                5 : 'Mayo',
                6 : 'Junio',
                7 : 'Julio',
                8 : 'Agostro',
                9 : 'Setiembre',
                10 : 'Octubre',
                11 : 'Noviembre',
                12 : 'Diciembre'
            },

            dialog: false,
            loading: false,
            loadingMeta: false,
        }
    },

    methods: {

       async open(){
        this.items = []
        this.dialog = true
        await this.getData()
       },

        async getData(){

            try {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}`)
                if (data.success) {
                    this.items = data.periodos
                    this.items.sort((a, b) => b.anio - a.anio || b.mes - a.mes) 
                }else {
                    this.$toast('info', data.message)
                }
                
            } catch (error) {
                this.$toast('error', error)
            }finally{
                this.loading = false
            }
       },


    }
}
</script>

<style>

</style>
