<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}


                <v-chip v-if="fua" class="ml-3">
                    {{ fua.Formato }}
                </v-chip>

                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <div class="view-json" v-if="trama">
                    <pre style="color: #d7dadf !important">{{ trama }}</pre>
                </div>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-code-json',
            title: 'FUA - TRAMA',
            apiResource: '/api/center/fuas-json',
            dialog: false,
            loading: false,

            form: new Form({

            }),

            fua: null,

            trama: null,
        }
    },

    methods: {
        open(fua) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.fua = fua

            this.getData(fua.IdFua)
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.fua = null
            this.trama = null
        },

        async getData(IdFua) {
            try {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${IdFua}/trama`)
                this.trama = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>
.view-json {
    border: 1px solid #e0e0e0;
    padding: 8px;
    background: #252A37;
    color: #d7dadf !important;
    border-radius: 10px;
    overflow-x: auto; /* Permite el desplazamiento horizontal */
    white-space: nowrap; /* Evita que el texto se divida en varias líneas */
}
</style>