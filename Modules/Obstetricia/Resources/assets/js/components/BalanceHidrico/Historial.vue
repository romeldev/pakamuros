<template>
    <v-dialog v-model="dialog" max-width="600px">
      <v-card>
        <v-card-title>
            <v-icon left>mdi-table</v-icon>
                Detalle
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-3">
            <v-data-table dense
                :headers="headers"
                :items="historial"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
                class="elevation-2 rounded"
            >

                <template v-slot:[`item.Usuario`]="{ item }" >
                    {{ item.Usuario | capitalize }}
                </template>

                <template v-slot:[`item.Delete`]="{ item }" v-if="action=='edit'">
                    <v-btn icon small :disabled="item.IdUsuario != $user().IdEmpleado">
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
        action: { type: String },
    },

    data(){
        return{
            dialog: false,
            loading: false,
            historial: [],
            headers: [
                { text: 'Turno', value: 'Turno', align: 'center' },
                { text: 'Valor', value: 'Valor', align: 'center' },
                { text: 'Fecha', value: 'Fecha', align: 'center' },
                { text: 'Usuario', value: 'Usuario' },
                { text: 'Acciones', value: 'Delete', align: 'center' },
            ],
        }
    },

    methods:{

        async open(data){
            console.log("hola historial")
            this.dialog = true
            this.historial = data
        },

        close(){
            this.dialog = false
        },

        async deleteRegistro(item){
            try {
                const {data} = await axios.delete(`/obstetricia/bHDetalle/${item.IdBhDetalle}`)
                this.$emit('update:detalle', data.data, item.Tipo)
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
