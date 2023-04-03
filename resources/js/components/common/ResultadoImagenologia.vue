<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="500"
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>

                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>

            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12"
                        v-for="(resultado, index) in resultados"
                        :key="index"
                    >
                        <v-textarea outlined dense
                            :label="`Orden: ${resultado.IdOrden}`"
                            :value="resultado.ResultadoFinal"
                            hide-details="auto"
                            readonly
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-image-area',
            title: 'Imagenología - Resultado',
            loading: false,
            dialog: false,

            resultados: [],

            form: new Form({
                IdReceta: '',
                IdItem: '',
            }),
        }
    },

    methods: {

        open(IdReceta, IdItem) {
            this.dialog = true
            this.resultado = {}

            this.form.IdReceta = IdReceta
            this.form.IdItem = IdItem
            this.getData()
        },

        close() {
            this.dialog = false
            this.resultados = []
            this.form.clear()
            this.form.reset()
        },

        async getData() {
            try {
                this.loading = true

                const params = {
                    ...this.form.data()
                }
                const {data} = await axios.get('/imagenologia/resultado', {params});
                this.resultados = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos')
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
