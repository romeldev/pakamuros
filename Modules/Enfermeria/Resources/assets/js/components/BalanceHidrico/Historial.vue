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

                <template v-slot:[`item.Delete`]="{ item }" v-if="action=='edit'">
                    <v-btn icon small>
                        <v-icon color="error" small @click="deleteRegistro(item)">mdi-delete</v-icon>
                    </v-btn>
                </template>


            </v-data-table>
        </v-card-text>
      </v-card>
    </v-dialog>
</template>

<script>

export default {
    props: {
        //historial: { type: Array, default: () => []}
        action: { type: String },
    },

    data(){
        return{
            dialog: false,
            loading: false,
            historial: [],
            headers: [
                { text: 'Turno', value: 'Turno' },
                { text: 'Valor', value: 'Valor' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Usuario', value: 'Usuario' },
                { text: '', value: 'Delete' },
            ],
        }
    },

    methods:{

        async open(data){

            this.dialog = true
            this.historial = data

        },

        close(){

            this.dialog = false
        },

        async deleteRegistro(item){
;
            try {

                const params = {
                    IdBhDetalle: item.IdBhDetalle,
                }
                const {data} = await axios.get("/enfermeria/balance-hidrico/detalle-delete",{params})
                this.$emit('detalle', data.data, item.Tipo)
                this.dialog = false
                this.$toast('success', 'Registro eliminado')
                
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al eliminar registro')
            }
        },
    }

}
</script>
<style scoped>  
</style>
