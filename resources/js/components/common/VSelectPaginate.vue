<template>
    <div class="text-center">
        <v-menu v-model="menu" offset-y :top="top" :close-on-content-click="false" :close-on-press-espace="true"
            ref="menu">
            <template v-slot:activator="{ attrs }">
                <v-text-field v-model="valueCmp" class="rm-inputline" hide-details="auto" dense focused ref="prodRef"
                    :placeholder="placeholder" :label="label" :outlined="outlined" :readonly="readonly || !search"
                    :error-messages="errors" :background-color="backgroundColor" v-bind="attrs">
                    <template #prepend>
                        <slot name="prepend"></slot>
                    </template>
                    <template #prepend-inner>
                        <slot name="prependInner"></slot>
                    </template>
                    <template #append>
                        <v-btn v-if="isNull(value)" @click="clickClear()" icon dark color="primary" :disabled="readonly"
                            tabindex="-1">
                            <v-icon>mdi-cloud-search-outline</v-icon>
                        </v-btn>
                        <v-btn v-else icon small dark color="error" @click="clickClear()" :disabled="readonly"
                            tabindex="-1">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </template>
                </v-text-field>
            </template>
            <v-list ref="scrollContainer" class="scrollable-list" dense>
                <slot name="body" v-bind="{ items, selectedItem, clickItem }">
                    <slot name="prepend.item"></slot>
                    <slot name="items" v-bind="{ items, selectedItem, clickItem }">
                        <v-list-item-group v-model="selectedItem" color="primary">
                            <v-list-item v-for="(item, idx) in items" :key="idx" :ref="`item${idx}`" :id="`item${idx}`"
                                :aria-selected="idx == selectedItem" @click="clickItem(item, idx)"
                                :disabled="item.Disabled">
                                {{ itemTextFn ? itemTextFn(item) : item[itemText] }}
                            </v-list-item>
                        </v-list-item-group>
                    </slot>
                </slot>
                <v-list-item v-if="form.busy">
                    <v-progress-linear indeterminate color="green"></v-progress-linear>
                </v-list-item>
                <div v-if="form.page != form.last_page" v-observe-visibility="visibilityChanged"></div>
            </v-list>
        </v-menu>
        <ErrorsMsg :errors="errors" />
    </div>
</template>

<script>

export default {
    model: { prop: "value", event: "input" },
    props: {
        label: { type: String },
        itemValue: { type: String },
        itemTextFn: { type: Function },
        itemText: { type: String, default: 'text' },
        addParams: { type: Object },
        placeholder: { type: String },
        itemText: { type: String, default: 'text' },
        itemValue: { type: String, default: 'value' },
        addParams: { type: Object },
        outlined: { type: Boolean, default: false },
        readonly: { type: Boolean, default: false },
        value: { type: String, default: null },
        search: { type: Boolean, default: false },
        top: { type: Boolean, default: false },
        api: { type: String, required: true },
        service: { type: String },
        backgroundColor: { type: String },
        errors: { type: String / Array },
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
            immediate: true,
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
        hoverItem(idx) {
            this.selectedItem = idx;
            console.log('hoverItem', idx);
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
            }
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
            let temps = {
                'service': this.service,
                ...this.form.data(),
            };
            if (this.itemValue) {
                temps[this.itemValue] = this.value;
            }
            if (this.addParams) {
                temps = { ...temps, ...this.addParams };
            }
            return temps;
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
            try {
                let params = this.getParameters();
                let { data } = await this.form.get(this.api, { params });
                this.form.last_page = data.hasOwnProperty('meta') ? data.meta.last_page : data.last_page;
                if (data.data.length) {
                    this.items.push(...data.data);
                }
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        clickItem(item, idx) {
            this.selectedItem = idx;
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
