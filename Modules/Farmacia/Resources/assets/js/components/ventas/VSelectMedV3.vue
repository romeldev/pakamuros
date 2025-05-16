<template>
    <v-autocomplete v-model="selectedItem" :loading="form.busy" :items="items" :search-input.sync="valueCmp" dense
        ref="prodRef" class="mx-4" flat hide-no-data hide-details return-object item-value="Codigo" item-text="Nombre"
        :readonly="readonly" :filter="customFilter" placeholder="CODIGO|MEDICAMENTO" @blur="handleBlur"
        @update:search-input="handleSearchInput">
        <template v-slot:selection>
            <span v-text="selectedItem"></span>
        </template>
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
                        <span>{{ `${item.Codigo} | ${item.Nombre}` }}</span>
                        <div>
                            <v-chip label :color="item.SaldoFarm > 0 ? 'success' : 'error'" small>
                                STK.FARM: {{ item.SaldoFarm }}
                            </v-chip>
                            <v-chip label :color="item.StockGeneral > 0 ? 'success' : 'error'" small>
                                STK.GEN: {{ item.StockGeneral }}
                            </v-chip>
                            <v-chip label small>
                                S/.{{ item.Precio }}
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
        TienePaquetes: { type: Boolean },
        IdPuntoCarga: { type: Number, default: null },
        IdTipoFinanciamiento: { type: Number },
        IdFarmacia: { type: Number },
        title: { type: String, default: 'Producto' },
        hideStockZero: { type: Boolean, default: false },
        readonly: { type: Boolean, default: false },
        value: { type: String, default: null },
        search: { type: Boolean, default: false },
        top: { type: Boolean, default: false },
    },

    data: () => ({
        menu: false,
        index: null,
        selectedItem: null,
        lastSearch: '',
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
                if (this.isNull(newValue)) return;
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
        valueCmp(newVal, oldVal) {

            if (newVal === null && oldVal) {
                this.$nextTick(() => {
                    console.log('valueCmp watch nextTick:', newVal, oldVal);
                    this.valueCmp = oldVal;
                });
            }
        },
    },

    methods: {
        handleSearchInput(val) {
            console.log('handleSearchInput:', val);
            if (this.isNull(val)) {
                this.$nextTick(() => {
                    this.valueCmp = this.lastSearch;
                });
            }else{
                this.lastSearch = val
            }
        },
        handleBlur() {
            // Restaura el último valor si lo borra Vuetify
            if (this.valueCmp === null || this.valueCmp === '') {
                this.valueCmp = this.lastSearch
            }
        },
        customFilter(item, queryText, itemText) {
            const text = queryText.toLowerCase();
            return (
                (item.Codigo && item.Codigo.toLowerCase().includes(text)) ||
                (item.Nombre && item.Nombre.toLowerCase().includes(text))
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
            // this.selectedItem = null;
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
                service: "catalogoMedicamentos",
                IdPuntoCarga: this.IdPuntoCarga,
                IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                hideStockZero: this.hideStockZero,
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
            this.valueCmp = item.Nombre;
            this.lastSearch = item.Nombre;
            this.menu = false;
        },
        clear() {
            this.items = [];
        },
        clickClear() {
            console.log('clickClear');
            this.valueCmp = null;
            this.selectedItem = null;
            this.$emit('click:clear');
            this.clear();
        },
    }
}
</script>

<style scoped>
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
