<template>
    <v-dialog
        v-model="dialog"
        width="900"
        scrollable
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-row>
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="py-2"> RESUMEN </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <pre class="mb-0">{{ form.Resumen }}</pre>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="py-2"> SEGUIMIENTO </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <pre class="mb-0">{{ form.Seguimiento }}</pre>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-card outlined>
                            <v-card-subtitle class="py-2"> FUAS </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <pre class="mb-0">{{ form.Fuas }}</pre>
                            </v-card-text>
                        </v-card>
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
            icon: "mdi-package",
            title: "INFORMACIÓN DEL PAQUETE",
            dialog: false,
            loading: false,
            apiResource: "/sis/v2/packages",

            form: new Form({
                Resumen: {},
                Seguimiento: {},
                Fuas: [],
            }),
        };
    },

    methods: {
        async open(id) {
            this.dialog = true;
            let data = await this.getItem(id);
            if (data) {
                this.form.fill(data);
            }
        },

        close() {
            this.form.reset();
            this.dialog = false;
        },

        async getItem(id) {
            var item = null;
            try {
                this.loading = true;
                const { data } = await axios.get(
                    `${this.apiResource}/${id}/info`
                );
                item = data.data;
            } catch (error) {
                this.$toast(
                    "error",
                    "Error al consultar la información del paquete"
                );
            } finally {
                this.loading = false;
            }

            return item;
        },
    },
};
</script>
