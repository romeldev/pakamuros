<template>
    <v-autocomplete v-model="selectedItem" :loading="form.busy" :items="items" :search-input.sync="valueCmp" dense
        ref="prodRef" class="mx-4" flat hide-no-data hide-details outlined return-object item-text="Descripcion"
        :filter="customFilter" placeholder="CODIGO|MEDICAMENTO">
        <template #append>
            <v-btn icon dark color="error" @click="clickClear()" :disabled="readonly" tabindex="-1">
                <v-icon>mdi-close</v-icon>
            </v-btn>
        </template>
        <template #append-outer>
            <slot name="append-outer"></slot>
        </template>
        <template #item="{ item }">
            <v-list-item class="row-hover" @mousedown.prevent @click="clickItem(item, null)">
                <v-list-item-content>
                    <div class="d-flex justify-space-between">
                        <span>{{ `${item.Codigo} | ${item.Descripcion}` }}</span>
                        <div>
                            <v-chip label :color="item.SaldoFarm > 0 ? 'success' : 'error'" small>
                                STK: {{ item.SaldoFarm }}
                            </v-chip>
                            <v-chip label :color="item.StockGeneral > 0 ? 'success' : 'error'" small>
                                STK.GEN: {{ item.StockGeneral }}
                            </v-chip>
                            <v-chip label small>
                                S/.{{ item.PrecioDistribucion }}
                            </v-chip>
                        </div>
                    </div>
                </v-list-item-content>
            </v-list-item>
        </template>
        <template #append-item v-if="form.page != form.last_page">
            <v-divider class="mb-2"></v-divider>
            <v-list-item v-if="form.busy" disabled>
                <v-list-item-content>
                    <v-progress-linear indeterminate color="green"></v-progress-linear>
                </v-list-item-content>
            </v-list-item>
            <v-list-item v-else disabled>
                <div v-if="form.page != form.last_page" v-observe-visibility="visibilityChanged"></div>
            </v-list-item>
        </template>
    </v-autocomplete>
</template>

<script>
export default {
    model: { prop: "value", event: "input" },
    props: {
        tipoPrecioNiNs: { default: null },
        title: { type: String, default: 'Producto' },
        readonly: { type: Boolean, default: false },
        value: { type: String, default: null },
        search: { type: Boolean, default: false },
        top: { type: Boolean, default: false },
        IdFarmacia: { type: Number },
    },

    data: () => ({
        menu: false,
        index: null,
        selectedItem: null,
        form: new Form({
            search: null,
            page: 1,
            itemsPerPage: 30,
            last_page: 1,
        }),
        items: [],
        searchTimeout: null,
    }),

    computed: {
        valueCmp: {
            get: function () {
                return this.value;
            },
            set: function (newValue) {
                this.$emit("input", newValue);
            },
        },
    },
    watch: {
        value: {
            handler(value) {
                this.onSearch();
            }
        },
        menu: {
            handler(value) {
                if (!value) {
                    this.clear();
                }
            }
        },
    },

    methods: {
        customFilter(item, queryText, itemText) {
            const text = queryText.toLowerCase();
            return (
                (item.Codigo && item.Codigo.toLowerCase().includes(text)) ||
                (item.Descripcion && item.Descripcion.toLowerCase().includes(text))
            );
        },
        visibilityChanged(isVisible, entry) {
            if (isVisible) {
                this.getRecords(false);
            }
        },

        async onSearch() {
            if (!this.search) return;
            this.menu = true
            this.selectedItem = null;
            this.form.page = 1;
            this.form.search = this.value;
            if (this.isNull(this.value)) {
                this.items = [];
                return;
            }
            if (this.searchTimeout) {
                clearTimeout(this.searchTimeout);
            }
            await this.$nextTick();
            this.searchTimeout = setTimeout(() => {
                this.getRecords();
            }, 300);
        },

        async focus() {
            await this.$nextTick();
            this.$refs.prodRef.focus()
        },
        getParameters() {
            return {
                ...this.form.data(),
                service: "medicamentosNiFarm",
                tipoPrecioNiNs: this.hideStockZero,
                IdFarmacia: this.IdFarmacia,
            };
        },
        async getRecords(reset = true) {
            if (this.form.busy || !this.menu) return;
            if (reset) {
                this.form.page = 1;
                this.form.last_page = 1;
                this.items = [];
            } else {
                this.form.page++;
            }
            let params = this.getParameters();
            this.form.get('/farmacia/common', { params }).then(({ data }) => {
                this.form.last_page = data.meta.last_page;
                if (data.data.length > 0) {
                    this.items.push(...data.data);
                }
            }).finally(() => {
                this.searchTimeout = null;
            });
        },
        clickItem(item, idx) {
            this.$emit('click:item', item);
            this.selectedItem = null;
            this.menu = false;
        },
        clear() {
            this.items = [];
        },
        clickClear() {
            this.valueCmp = null;
            this.selectedItem = null;
            this.$emit('click:clear');
            this.clear();
        },
    }
}
</script>

<style scoped>
/* .rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
} */

.scrollable-list {
    height: 300px;
    /* Ajusta esta altura según tus necesidades */
    overflow-y: auto;
}

.row-selected {
    background-color: #06bffd;
}

.row-hover:hover {
    background-color: #E3F2FD;
}
</style>
