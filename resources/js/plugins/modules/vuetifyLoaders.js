import Vue from 'vue';
import { VAutocomplete } from 'vuetify/lib';

const MyAutocomplete = VAutocomplete.extend({
    name: 'MyAutocomplete',

    watch: {
        isMenuActive(val) {
            if (val || !this.hasSlot) return;
            // this.lazySearch = null;
        },
        lazySearch(val, oldVal) {
            if (val == null && oldVal != null) {
                this.$nextTick(() => {
                    this.lazySearch = oldVal;
                });
            }
        },
    },

    methods: {
        setSearch() {
            this.$nextTick(() => {
                if (!this.multiple || !this.internalSearch || !this.isMenuActive) {
                    // this.internalSearch = !this.selectedItems.length || this.multiple || this.hasSlot ? null : this.getText(this.selectedItem);
                }
            });
        },

        updateSelf() {
            if (!this.searchIsDirty && !this.internalValue) return;

            if (!this.multiple && !this.valueComparator(this.internalSearch, this.getValue(this.internalValue))) {
                // this.setSearch();
            }
        },
    }
});

Vue.component('MyAutocomplete', MyAutocomplete);
