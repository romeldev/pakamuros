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
            ],

            dialog: false,
            loading: false,
            loadingMeta: false,
        }
    },

    methods: {

       async open(){
        this.dialog = true
        await this.getData()
       },

        async getData(){

            try {

                const {data} = await axios.get(`${this.apiResource}`)
                //console.log('data::'+JSON.stringify(data));
                
                if (data.codigo == '0000') {
                    this.items = data.periodos
                }
                
            } catch (error) {
                
            }finally{
                
            }

       }


    }
}
</script>

<style>

</style>
