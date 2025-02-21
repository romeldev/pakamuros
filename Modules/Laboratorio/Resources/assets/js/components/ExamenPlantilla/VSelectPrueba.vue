<template>
    <div class="text-center">
        <v-menu v-model="menu" offset-y :top="top" :close-on-content-click="false" :close-on-press-espace="true"
            ref="menu">
            <template v-slot:activator="{ on, attrs }">
                <v-text-field v-model="valueCmp" class="rm-inputline" hide-details="auto" dense focused ref="prodRef"
                    :placeholder="placeholder" :label="label" :outlined="outlined" :readonly="readonly || !search"
                    v-bind="attrs">
                    <template #append>
                        <v-btn v-if="isNull(value)" @click="clickClear()" icon dark color="primary" :disabled="readonly"
                            tabindex="-1">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                        <v-btn v-else icon dark color="error" @click="clickClear()" :disabled="readonly" tabindex="-1">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </template>
                </v-text-field>
            </template>
            <v-list ref="scrollContainer" class="scrollable-list mt-8">
                <v-list-item disabled>
                    <!-- <v-btn text block disabled> -->
                    <v-row no-gutters align="center" dense>
                        <v-col cols="5"><strong>NOMBRE</strong></v-col>
                        <v-col cols="1"><strong>MEDIDA</strong></v-col>
                        <v-spacer></v-spacer>
                        <v-col cols="1"><strong>VALOR REF.</strong></v-col>
                        <v-col cols="1"><strong>TIPO CAMPO</strong></v-col>
                        <v-col cols="4"><strong>OPCIONES</strong></v-col>
                    </v-row>
                    <!-- </v-btn> -->
                </v-list-item>
                <v-list-item-group v-model="selectedItem" color="primary">
                    <v-list-item v-for="(item, idx) in items" :key="idx" :ref="`item${idx}`" :id="`item${idx}`"
                        :aria-selected="idx == selectedItem">
                        <v-row no-gutters align="center" dense @click="clickItem(item, idx)">
                            <v-col cols="5">{{ item.Descripcion }}</v-col>
                            <v-col cols="1">{{ item.Medida }}</v-col>
                            <v-spacer></v-spacer>
                            <v-col cols="1">{{ item.Medida }}</v-col>
                            <v-col cols="1">{{ item.TipoCampoText }}</v-col>
                            <v-col cols="4">{{ item.DatosCombo?.join(', ') }}</v-col>
                        </v-row>
                    </v-list-item>
                </v-list-item-group>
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
        label: { type: String },
        placeholder: { type: String },
        outlined: { type: Boolean, default: false },
        readonly: { type: Boolean, default: false },
        value: { type: String, default: null },
        search: { type: Boolean, default: false },
        top: { type: Boolean, default: false },
        service: { type: String },
    },

    data: () => ({
        menu: false,
        index: null,
        selectedItem: null,
        api: '/lab/plantilla/prueba',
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
    created() {
        window.addEventListener('keydown', this.handleKeyDown);
    },
    beforeDestroy() {
        window.removeEventListener('keydown', this.handleKeyDown);
    },

    methods: {
        handleKeyDown(event) {
            //press down arrow
            if (event.keyCode === 40 && this.items.length > 0) {
                if (this.selectedItem === null) {
                    this.selectedItem = 0;
                } else {
                    this.selectedItem = Math.min(this.selectedItem + 1, this.items.length - 1);
                }
                if (this.selectedItem) {
                    document.getElementById(`item${this.selectedItem}`).scrollIntoView();
                }
                event.preventDefault();
            }
            //press up arrow
            if (event.keyCode === 38 && this.items.length > 0) {
                if (this.selectedItem === null) {
                    this.selectedItem = this.items.length - 1;
                } else {
                    this.selectedItem = Math.max(this.selectedItem - 1, 0);
                }
                if (this.selectedItem) {
                    document.getElementById(`item${this.selectedItem}`).scrollIntoView();
                }
                event.preventDefault();
            }
            //enter event
            if (event.keyCode === 13 && !this.isNull(this.selectedItem)) {
                this.clickItem(this.items[this.selectedItem], this.selectedItem);
                event.preventDefault();
            }
        },
        visibilityChanged(isVisible, entry) {
            if (isVisible) {
                this.getRecords(false);
            }
        },

        async onSearch() {
            if (!(!this.isNull(this.value) && this.search)) {
                this.menu = false;
                return;
            };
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
                'service': this.service,
                'Descripcion': this.form.search,
                ...this.form.data(),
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
            this.form.get(this.api, { params }).then(({ data }) => {
                this.form.last_page = data.meta.last_page;
                if (data.data.length) {
                    this.items.push(...data.data);
                }
            }).finally(() => {
                this.searchTimeout = null;
            });
        },
        clickItem(item, idx) {
            if (item.Disabled) return;
            this.$emit('click:item', item);
            this.selectedItem = null;
            this.menu = false;
        },
        clear() {
            this.form.reset();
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
</style>
