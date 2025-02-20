<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ _title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-data-table dense v-if="!error"
                    :headers="headers"
                    :items="items"
                    disable-sort
                    disable-filtering
                    disable-pagination
                    class="elevation-2 rounded"
                >
                    <template v-slot:[`item.Correlativo`]="{ item }" >
                        {{ `${item.Renaes}-${item.Lote}-${item.Correlativo}` }}
                    </template>
                </v-data-table>

                <v-alert v-else
                    text
                    prominent
                    type="error"
                >
                    {{ error }}
                </v-alert>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-package',
            title: 'OBSERVACIONES OC',
            dialog: false,
            loading: false,
            apiResource: '/sis/paquetes',

            form: new Form({
                IdPaquete: null,
            }),

            items: [],

            headers: [
                { text: 'FUA', value: 'Correlativo', align: 'center' },
                { text: 'OBSERVACIÓN', value: 'Descripcion' },
            ],

            error: null,

            paquete: null,
        }
    },

    computed: {
        _title() {
            if(this.paquete?.Nombre) {
                return `${this.title} - ${this.paquete?.Nombre}`
            }else {
                return this.title
            }
        }
    },

    methods: {
        async open(IdPaquete){
            this.dialog = true
            this.form.IdPaquete = IdPaquete
            this.getData()
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
            this.paquete = null
        },

        async getData() {
            try {
                this.error = null
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${this.form.IdPaquete}/consultar-observaciones-oc`)
                const res = data.data

                this.paquete = res.paquete

                if(res.success==false) {
                    this.error = res.message
                }else {
                    this.items = res.data
                }
            } catch (error) {
                // console.error(error.message)
                // this.$toast('error', 'Error al consultar las observaciones el paquete')
                this.error = 'Error al consultar las observaciones el paquete'
            } finally {
                this.loading = false
            }
        },
    }
}
</script>
