<template>
    <div>
        <v-badge
            left
            overlap
            color="error"
            :title="_docsCountText"
            v-if="_showBadge"
        >
            <template #badge>
                <v-icon color="white" small>mdi-bell</v-icon>
            </template>
            <v-btn @click="open" icon :dark="btnDark" title="CONSULTAR REPOSITORIO">
                <v-icon>mdi-folder-account</v-icon>
            </v-btn>
        </v-badge>

        <v-btn @click="open" icon :dark="btnDark" title="CONSULTAR REPOSITORIO" v-else>
            <v-icon>mdi-folder-account</v-icon>
        </v-btn>

        <v-dialog
            v-model="dialog"
            width="900"
            persistent
            :fullscreen="$vuetify.breakpoint.smAndDown"
        >
            <!-- <template v-slot:activator="{ on, attrs }">
                <v-badge
                    left
                    overlap
                    :color="_badgeIcon ? 'error' : ''"
                    :icon="_badgeIcon"
                    :title="_badgeTitle"
                >
                    <v-btn v-bind="attrs" v-on="on" icon :dark="btnDark" title="CONSULTAR REPOSITORIO">
                        <v-icon>mdi-folder-account</v-icon>
                    </v-btn>
                </v-badge>
            </template> -->
            <v-card outlined tile flat>
                <v-card-title>
                    <v-icon left>{{ icon }}</v-icon>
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
                            :disabled="loading || disableInputSearch"
                        ></v-text-field>
                    </div>
                    <v-btn icon color="repositorio" @click="onSearch" :disabled="loading" class="ml-2">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
        
                    <v-chip class="ml-5" label small color="repositorio" dark v-if="_hasDocs">
                        {{ _docsCountText }}
                    </v-chip>
        
                    <v-spacer></v-spacer>
                    <v-btn icon @click="close">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="my-0"></v-divider>
                <v-card-text class="pa-0">
                    <v-row class="ma-0" no-gutters>
                        <v-col cols="12" sm="4">
                            <Docs
                                :items="docs"
                                :loading="loading"
                                :hasMore="hasMore"
                                @click:more="onMore"
                                v-model="doc"
                                :height="_height"
                            />
                        </v-col>
                        <v-col cols="12" sm="8">
                            <Doc
                                :doc="doc || {}"
                                :loading="loadingBundle"
                                :height="_height"
                            />
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
import Docs from "./Docs.vue";
import Doc from "./Doc.vue";
export default {
    props: {
        NroDocumento: {
            type: String,
            default: "",
        },
        btnDark: {
            type: Boolean,
            default: false,
        },

        initDocsCount: {
            type: Boolean,
            default: true,
        },

        showBadgeCount: {
            type: Boolean,
            default: true,
        },
    },
    components: {
        Docs,
        Doc,
    },
    data() {
        return {
            icon: "mdi-folder-open",
            title: "HISTORIA CLÍNICA",
            apiResource: "/fhir/repositorio/documents",
            dialog: false,
            loading: false,

            form: new Form({
                // nroDocumento: "27678661",
                nroDocumento: "",
                page: 1,
                size: 10,
            }),

            action: null,

            doc: null,
            docs: [],
            hasMore: false,

            loadingBundle: null,
            disableInputSearch: false,

            docsCount: null,
            loadingDocsCount: false,
        };
    },

    watch: {
        doc:{
            deep: true,
            handler(value) {
                if(value && !value.bundle) {
                    this.getBundle(value.bundle_id);
                }
            },
        },

        dialog: {
            immediate: true,
            handler(open) {
                if (open && this.NroDocumento) {
                    this.form.nroDocumento = this.NroDocumento;
                    this.disableInputSearch = true;
                    this.onSearch();
                } else {
                    this.form.nroDocumento = "";
                    this.disableInputSearch = false;
                }
            },
        },

        initDocsCount: {
            immediate: true,
            handler(value) {
                if (value && this.NroDocumento) {
                    this.getDocsCount(this.NroDocumento);
                }
            },
        },
    },

    computed: {
        _height() {
            let isMovil = this.$vuetify.breakpoint.smAndDown;
            let windowHeight = this.$vuetify.breakpoint.height;
            return isMovil ? windowHeight - 70 : 0.8 * windowHeight;
        },

        _hasDocs() {
            return this.docsCount != null && this.docsCount > 0;
        },

        _badgeTitle() {
            if (this.showBadgeCount) {
                if(this._hasDocs) {
                    return `${this.docsCount} documentos`;
                }
            }
            return '';
        },

        _badgeIcon() {
            return this.showBadgeCount && this._hasDocs ? "mdi-bell" : '';
        },

        _docsCountText() {
            if(this._hasDocs) {
                return `${this.docsCount} documentos`;
            }
        },

        _showBadge() {
            return this.showBadgeCount && this._hasDocs;
        }
    },

    methods: {
        async open(data) {
            this.dialog = true;

            if(data.nroDocumento) {
                this.form.nroDocumento = data.nroDocumento;
                this.disableInputSearch = true;
            } else {
                this.form.nroDocumento = "";
                this.disableInputSearch = false;
            }
        },

        close() {
            this.dialog = false;
            this.form.page = 1;
            this.doc = null
            this.docs = [];
            this.hasMore = false;
        },

        onMore() {
            if (this.hasMore) {
                this.form.page++;
                this.getDocs();
            }
        },

        onSearch() {
            this.form.page = 1;
            this.doc = null
            this.docs = [];
            this.hasMore = false;
            
            this.getDocs();
        },

        async getDocs() {
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                };
                const { data } = await this.form.get('/repositorio/ips/docs', { params });

                const newItems = data.items.map((item) => {
                    return {
                        ...item,
                        bundle: null,
                    };
                });

                this.docs.push(...newItems);
                this.hasMore = data.has_more;
            } catch (error) {
                console.error(error.message);
                this.$toast("error", "Error al cargar los documentos del paciente");
            } finally {
                this.loading = false;
            }
        },

        async getDocsCount(nroDocumento) {
            try {
                this.loadingDocsCount = true;
                const params = {
                    nroDocumento,
                };
                const { data } = await this.form.get('/repositorio/ips/docs-count', { params });
                this.docsCount = data.total;
            } catch (error) {
                console.error(error.message);
            } finally {
                this.loadingDocsCount = false;
            }
        },

        async getBundle(id) {
            try {
                this.loadingBundle = true;
                const { data } = await this.form.get(`/repositorio/ips/bundle/${id}`);
                const bundle = data.data
                this.doc.bundle = bundle;
            } catch (error) {
                this.$toast("error", "Error al obtener el resumen del paciente");
            } finally {
                this.loadingBundle = false;
            }
        },
    },
};
</script>
