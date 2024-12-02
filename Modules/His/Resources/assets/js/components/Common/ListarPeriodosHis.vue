<template>
    <v-dialog
        v-model="dialog"
        scrollable width="520"
        persistent
    >
        <v-card :loading="loadingMeta">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn icon @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-data-table dense
                    :items-per-page="10"
                    :headers="headers"
                    :items="items"
                    :loading="loading"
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
            title: 'Listado de Periodos',
            icon: 'mdi-calendar-blank-multiple',
            apiResource: '/his/HISMINSA/listar-periodos',

            items: [],

            headers: [
                { text: 'Año', value: 'anio' },
                { text: 'Mes', value: 'mes' },
                //{ text: 'Desc', value: 'des' },
            ],

            meses: {
                1 : 'Enero',
                2 : 'Febrero',
                3 : 'Marzo',
                4 : 'Abril,',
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
                if (data.codigo == '0000') {
                    this.items = data.periodos
                    this.items.sort((a, b) => b.anio - a.anio || b.mes - a.mes);
                    //console.log('data::'+JSON.stringify(this.items))
                    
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
