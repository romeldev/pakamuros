import Vue from 'vue';
import { VAutocomplete } from 'vuetify/lib';

const MyAutocomplete = VAutocomplete.extend({
    name: 'MyAutocomplete',

    props: {
        canClear: {
            type: Boolean,
            default: false
        },
    },

    watch: {
        isMenuActive(val) {
            this.lockValue = !val;
            if (val || !this.hasSlot) return;
            // this.lazySearch = null;
        },
        lazySearch(val, oldVal) {
            if ((val == null && !this.canClear) && oldVal != null) {
                this.$nextTick(() => {
                    this.lazySearch = oldVal;
                });
            }
            // if (val == null && oldVal != null) {
            //     this.$nextTick(() => {
            //         this.lazySearch = !this.isMenuActive ? oldVal : val;
            //     });
            // }
        },
    },

    methods: {
        // setSearch() {
        //     this.$nextTick(() => {
        //         if (!this.multiple || !this.internalSearch || !this.isMenuActive) {
        //             console.log('setSearch', this.internalSearch);
        //             // this.internalSearch = !this.selectedItems.length || this.multiple || this.hasSlot ? null : this.getText(this.selectedItem);
        //         }
        //     });
        // },

        // updateSelf() {
        //     if (!this.searchIsDirty && !this.internalValue) return;

        //     if (!this.multiple && !this.valueComparator(this.internalSearch, this.getValue(this.internalValue))) {
        //         console.log('updateSelf', this.internalSearch);
        //         // this.setSearch();
        //     }
        // },
    }
});

Vue.component('MyAutocomplete', MyAutocomplete);
