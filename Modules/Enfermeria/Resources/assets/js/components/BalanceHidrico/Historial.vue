<template>
    <v-dialog v-model="dialog" max-width="600px">
      <v-card>
        <v-card-title>
            <v-icon left>mdi-table</v-icon>
                Detalle
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
        </v-card-title>
        <v-card-text>
            <v-data-table dense
                :headers="headers"
                :items="historial"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >
                <!--template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template-->

                <template v-slot:[`item.Usuario`]="{ item }" >
                    {{ item.Usuario | capitalize }}
                </template>


            </v-data-table>
        </v-card-text>
      </v-card>
    </v-dialog>
</template>

<script>

export default {
    props: {
        historial: { type: Array, default: () => []}
    },

    data(){
        return{
            dialog: false,
            loading: false,
            headers: [
                { text: 'Turno', value: 'Turno' },
                { text: 'Valor', value: 'Valor' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Usuario', value: 'Usuario' },
                { text: '', value: 'actions' },
            ],
        }
    },

    methods:{

        /*async open({action, item}){
            this.dialog = true       
        },*/
        close(){
            this.dialog = false
            //this.historial = []
        },
    }

}
</script>
<style scoped>  
</style>
