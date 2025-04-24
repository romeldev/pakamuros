<template>
    <v-dialog
        v-model="dialog"
        width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <template v-slot:activator="{ on, attrs }">
            <v-btn v-bind="attrs" v-on="on" icon x-large>
                <v-avatar tile>
                    <img src="/build/img/sihce.png" alt="SIHCE" />
                </v-avatar>
            </v-btn>
        </template>
        <v-card outlined tile flat>
            <v-card-title>
                <!-- <v-icon left>{{ icon }}</v-icon> -->
                <v-avatar tile size="32" class="mr-2">
                    <img src="/build/img/sihce.png" alt="SIHCE" />
                </v-avatar>

                {{ title }}

                <div style="width: 200px; margin-left: 16px">
                    <v-text-field
                        type="search"
                        placeholder="Buscar"
                        filled
                        rounded
                        dense
                        hide-details="auto"
                        v-model="form.nroDocumento"
                        @search="onSearch(true)"
                        :disabled="loading"
                    ></v-text-field>
                </div>
                <v-spacer></v-spacer>
                <v-btn icon @click="close">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="my-0"></v-divider>
            <v-card-text class="pa-0">
                <v-row class="ma-0" no-gutters>
                    <v-col cols="12" sm="4">
                        <Documentos
                            :items="items"
                            :loading="loading"
                            :hasMore="hasMore"
                            @click:more="onMore"
                            v-model="group"
                            :height="_height"
                        />
                    </v-col>
                    <v-col cols="12" sm="8">
                        <Reporte
                            :ips="ips || {}"
                            :loading="loadingIps"
                            :height="_height"
                            :idBundle="group"
                        />
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import Documentos from "./Documentos.vue";
import Reporte from "./Reporte.vue";
export default {
    components: {
        Documentos,
        Reporte,
    },
    data() {
        return {
            icon: "mdi-folder-open",
            title: "HISTORIA CLINICA",
            apiResource: "/fhir/renhice/documents",
            dialog: false,
            loading: false,

            form: new Form({
                nroDocumento: "27678661",
                page: 1,
                size: 3,
            }),

            action: null,

            items: [],
            hasMore: false,
            group: null,

            ips: null,
            loadingIps: null,
        };
    },

    watch: {
        group(idBundle) {
            if (idBundle) {
                this.getIps(idBundle);
            } else {
                this.atencion = null;
            }
        }
    },

    computed: {
        _height() {
            let isMovil = this.$vuetify.breakpoint.smAndDown;
            let windowHeight = this.$vuetify.breakpoint.height;
            return isMovil ? windowHeight - 70 : 0.8 * windowHeight;
        },
    },

    methods: {
        async open(data) {
            this.dialog = true;
        },

        close() {
            this.dialog = false;
            this.group = null
            this.form.page = 1;
            this.items = [];
            this.hasMore = false;
            this.ips = null;
        },

        onMore() {
            if (this.hasMore) {
                this.form.page++;
                this.getDocuments();
            }
        },

        onSearch() {
            this.group = null
            this.form.page = 1;
            this.items = [];
            this.getDocuments();
        },

        async getDocuments() {
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                };
                const { data } = await this.form.get('/fhir/renhice/documents', {
                    params,
                });

                const docs = data.data?.items || [];
                this.items.push(...docs);
                this.hasMore = data.data?.hasNext || false;
            } catch (error) {
                console.error(error.message);
                this.$toast("error", "Error al cargar los documentos del paciente");
            } finally {
                this.loading = false;
            }
        },

        async getIps(idBundle) {
            this.ips = null;
            try {
                this.loadingIps = true;
                const { data } = await this.form.get(`/fhir/renhice/ips/${idBundle}`);
                this.ips = data.data;
            } catch (error) {
                this.$toast("error", "Error al obtener el resumen del paciente");
            } finally {
                this.loadingIps = false;
            }
        },
    },
};
</script>
