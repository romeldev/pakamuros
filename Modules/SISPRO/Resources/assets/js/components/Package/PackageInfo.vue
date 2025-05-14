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
                                    <v-card-subtitle class="py-2">
                                        <v-icon left small>mdi-cube-outline</v-icon>
                                        RESUMEN
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text>
                                        <v-row no-gutters>
                                            <v-col cols="12">
                                                <b>Paquete: </b>
                                                {{ form.Resumen.Nombre }}
                                            </v-col>
                                            <v-col cols="12">
                                                <b>Digitador: </b>
                                                {{ form.Resumen.Digitador }}
                                            </v-col>
                                            <v-col cols="12">
                                                <b>Atenciones: </b>
                                                {{ form.Resumen.Atenciones }}
                                            </v-col>
                                        </v-row>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="py-2">
                                        <v-icon left small>mdi-crosshairs-gps</v-icon>
                                        SEGUIMIENTO
                                    </v-card-subtitle>
                                    <v-divider class="my-0"></v-divider>
                                    <v-card-text class="pa-0">
                                        <v-card
                                            class="overflow-y-auto"
                                            max-height="400"
                                            flat tile
                                        >
                                            <v-card-text>
                                                <pre class="mb-0">{{
                                                    form.Seguimiento
                                                }}</pre>
                                            </v-card-text>
                                        </v-card>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </v-row>
                    </v-col>
                    <!-- fuas -->
                    <v-col cols="12" sm="6">
                        <v-card outlined>
                            <v-card-subtitle class="py-2">
                                <v-icon left small>mdi-file-document-multiple-outline</v-icon>
                                FUAS
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text class="pa-0">
                                <v-virtual-scroll
                                    :items="form.Fuas"
                                    :item-height="50"
                                    height="566"
                                >
                                    <template v-slot:default="{ item }">
                                        <v-card tile flat style="height: 50px">
                                            <v-list-item style="height: 100%">
                                                <v-list-item-content>
                                                    <v-list-item-title>
                                                        <span>{{
                                                            `${item.Numero}`
                                                        }}</span>
                                                        <v-chip
                                                            label
                                                            x-small
                                                            class="ml-3"
                                                            title="Prestación"
                                                            >{{
                                                                item.CodigoPrestacion
                                                            }}</v-chip
                                                        >

                                                        <span
                                                            class="text-caption ml-3"
                                                            title="Fecha de atención"
                                                            >{{
                                                                $moment(
                                                                    item.FechaAtencion
                                                                ).format(
                                                                    "DD/MM/YYYY HH:mm"
                                                                )
                                                            }}</span
                                                        >
                                                    </v-list-item-title>
                                                    <v-list-item-subtitle>
                                                        <span
                                                            class="text-truncate text-caption"
                                                            >{{
                                                                item.Paciente
                                                            }}</span
                                                        >
                                                    </v-list-item-subtitle>
                                                </v-list-item-content>
                                            </v-list-item>
                                        </v-card>
                                    </template>
                                </v-virtual-scroll>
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

            scrollInvoked: 0,
        };
    },

    methods: {
        onScroll() {
            this.scrollInvoked++;
        },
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
