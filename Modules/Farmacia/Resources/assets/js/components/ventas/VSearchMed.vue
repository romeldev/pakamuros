<template>
    <div class="text-center">
        <v-menu v-model="menu" offset-y :close-on-content-click="false" :close-on-press-espace="true">
            <template v-slot:activator="{ on, attrs }">
                <v-text-field v-model="valueCmp" class="rm-inputline" hide-details="auto" dense focused ref="prodRef"
                    :background-color="true ? 'blue lighten-5' : 'error lighten-4'" :readonly="readonly" v-bind="attrs">
                    <template #append>
                        <v-btn icon color="error" @click="clickClear()" :disabled="readonly">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </template>
                </v-text-field>
            </template>
            <v-list ref="scrollContainer" class="scrollable-list" dense>
                <v-list-item disabled>
                    <!-- <v-btn text block disabled> -->
                    <v-row no-gutters align="center" dense>
                        <v-col cols="1"><strong>CODIGO</strong></v-col>
                        <v-col cols="8"><strong>PRODUCTO</strong></v-col>
                        <v-spacer></v-spacer>
                        <v-col cols="1"><strong>STOCK</strong><br><strong>FARM</strong></v-col>
                        <v-col cols="1"><strong>STOCK</strong><br><strong>GEN.</strong></v-col>
                        <v-col cols="1"><strong>PRECIO</strong></v-col>
                    </v-row>
                    <!-- </v-btn> -->
                </v-list-item>
                <v-list-item v-for="(item, idx) in items" :key="idx">
                    <v-row no-gutters align="center" dense @click="clickItem(item, idx)" :ref="`item${idx}`"
                        :id="`itemId${idx}`" :class="idx == index ? 'row-selected' : ''">
                        <v-col cols="1">{{ item.Codigo }}</v-col>
                        <v-col cols="8">{{ item.Nombre }}</v-col>
                        <v-spacer></v-spacer>
                        <v-col cols="1">
                            <v-chip label class="mr-1" :color="item.SaldoFarm > 0 ? 'success' : 'error'" small>
                                {{ item.SaldoFarm }}
                            </v-chip>
                        </v-col>
                        <v-col cols="1">
                            <v-chip label class="mr-1" :color="item.StockGeneral > 0 ? 'success' : 'error'" small>
                                {{ item.StockGeneral }}
                            </v-chip>
                        </v-col>
                        <v-col cols="1"> S/.{{ item.Precio }}</v-col>
                    </v-row>
                </v-list-item>
                <v-list-item v-if="form.busy">
                    <v-progress-linear indeterminate color="green"></v-progress-linear>
                </v-list-item>
                <div v-if="form.page != form.last_page" v-observe-visibility="visibilityChanged"></div>
            </v-list>
        </v-menu>
    </div>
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
    },

    data: () => ({
        menu: false,
        index: null,
        form: new Form({
            search: null,
            page: 1,
            itemsPerPage: 30,
            last_page: 1,
        }),
        items: [],
        productoHeaders: [
            { value: 'Codigo', text: 'Codigo' },
            { value: 'Nombre', text: 'Descripcion' },
            { value: 'SaldoFarm', text: 'Stock Farm', align: 'right' },
            { value: 'StockGeneral', text: 'Stock General', align: 'right' },
            { value: 'Precio', text: 'Precio', align: 'right' },
        ],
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
    // created() {
    //     window.addEventListener('keydown', this.handleKeyDown);
    // },
    // beforeDestroy() {
    //     window.removeEventListener('keydown', this.handleKeyDown);
    // },

    methods: {
        buscarDiagnostico() {

        },
        // handleKeyDown(event) {
        //     //press down arrow
        //     if (event.keyCode === 40 && this.items.length > 0) {
        //         if (this.index === null) {
        //             this.index = 0;
        //             //click first item
        //             let doc = document.getElementById('itemId0');
        //             doc.click();
        //             doc.focus();
        //             console.log(doc)
        //         } else {
        //             this.index = Math.min(this.index + 1, this.items.length - 1);
        //         }
        //         event.preventDefault();
        //     }
        //     //press up arrow
        //     if (event.keyCode === 38 && this.items.length > 0) {
        //         if (this.index === null) {
        //             this.index = this.items.length - 1;
        //         } else {
        //             this.index = Math.max(this.index - 1, 0);
        //         }
        //         event.preventDefault();
        //     }
        //     console.log(this.index)
        // },
        visibilityChanged(isVisible, entry) {
            if (isVisible) {
                this.getRecords(false);
            }
        },

        async onSearch() {
            if (!this.search) return;
            this.menu = true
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
            this.form.get('/buscarV2/catalogo/medicamentos', { params }).then(({ data }) => {
                this.form.last_page = data.meta.last_page;
                console.log('last_page', data.meta.last_page)
                if (data.data.length) {
                    this.items.push(...data.data);
                }
            }).finally(() => {
                this.searchTimeout = null;
            });
        },
        clickItem(item, idx) {
            // this.index = idx;
            this.$emit('click:item', item);
            this.menu = false;
        },
        clear() {
            this.form.reset();
            this.items = [];
        },
        clickClear() {
            this.valueCmp = null;
            this.$emit('click:clear');
            this.clear();
        },
    }
}
</script>

<style scoped>

.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.scrollable-list {
    max-height: 300px;
    /* Ajusta esta altura según tus necesidades */
    overflow-y: auto;
}

.row-selected {
    background-color: #06bffd;
}
</style>
