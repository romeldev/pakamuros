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


                <v-chip v-if="atencion?.IdCuenta" class="ml-3">
                    CTA: {{ atencion.IdCuenta }}
                </v-chip>

                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-tabs
                    v-model="tab"
                    background-color="primary"
                    dark
                >
                    <v-tab tab-value="payload">
                        Payload
                    </v-tab>
                    <v-tab tab-value="response">
                        Response
                    </v-tab>
                </v-tabs>

                <v-tabs-items v-model="tab">
                    <v-tab-item value="payload">
                        <!-- <v-card flat>
                            <v-card-text>payload</v-card-text>
                        </v-card> -->
                        <div class="view-json" v-if="atencion?.Trama?.ReqData">
                            <pre style="color: #d7dadf !important">{{ atencion.Trama.ReqData }}</pre>
                        </div>
                    </v-tab-item>
                    <v-tab-item value="response">
                        <div class="view-json" v-if="atencion?.Trama?.ResData">
                            <pre style="color: #d7dadf !important">{{ atencion.Trama.ResData }}</pre>
                        </div>
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-code-json',
            title: 'TRAMA - JSON',
            apiResource: '/center/tramas-json',
            dialog: false,
            loading: false,

            form: new Form({

            }),

            atencion: null,

            tab: null,
        }
    },

    methods: {
        open(atencion) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.getData(atencion.IdAtencion)
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.atencion = null
        },

        async getData(IdAtencion) {
            try {
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${IdAtencion}/show`)
                this.atencion = data.data

                console.log(this.atencion)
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