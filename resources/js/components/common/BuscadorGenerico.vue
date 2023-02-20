<template>
    <v-card flat class="d-flex">
        <v-menu
            v-model="menu"
            :close-on-content-click="false"
            nudge-width="360"
        >
            <template v-slot:activator="{ on, attrs }">
                <v-btn
                    color="indigo"
                    dark
                    v-bind="attrs"
                    v-on="on"
                >
                    <v-icon>{{searchIcon}}</v-icon>
                </v-btn>
            </template>

            <v-card eager>
                <v-card-title>
                    <!-- <v-select dense solo
                        :items="filters"
                        :placeholder="placeholder"
                        hide-details="auto"
                        v-model="form.searchBy"
                        class="pb-2"
                        v-if="filters.length>0"
                    ></v-select> -->

                    <v-text-field dense solo
                        :placeholder="placeholder"
                        hide-details="auto"
                        append-icon="mdi-magnify"
                        v-model="form.searchText"
                        @keyup.enter="onSearch(true)"
                        ref="searchText"
                    ></v-text-field>
                </v-card-title>

                <v-divider class="my-0"></v-divider>

                <v-card-text class="pa-0">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        mobile-breakpoint="0"
                        @click:row="selectItem"
                        :loading="searching"
                    >
                        <template v-slot:[`item.selector`]="{ item }" >
                            <v-btn @click="$emit('click:select', {item} )" icon small>
                                <v-icon small>mdi-cursor-pointer</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-card-text>

                <v-card-actions>
                    <v-pagination class="mx-auto"
                        v-model="form.page"
                        :length="pageCount"
                        total-visible="7"
                        @input="onSearch()"
                    ></v-pagination>
                </v-card-actions>
            </v-card>
        </v-menu>


    </v-card>
</template>

<script>

export default {
    props: {
        searchIcon: { type: String, default: 'mdi-magnify' },
        placeholder: { type: String, default: 'Buscador' },
        filters: { type: Array, default: () => [] },
        headers: { type: Array, default: () => [] },
        api: { type: String },

        searchByDefault: { type: Boolean, default: false },
    },
    data() {
        return {
            menu: null,

            searching: false,

            form: new Form({
                searchBy: 'Descripcion', // Codigo, Descripcion
                searchText: null,
                page: 1,
            }),

            pageCount: null,

            items: [],
        }
    },

    watch: {
        menu (val) {
            if (val==false) {
                this.closeForm()
            }else {
                this.openForm()
            }
        }
    },


    methods: {
        openForm() {
            this.form.clear()
            // this.form.reset()
            if(!this.form.searchBy) {
                this.form.searchBy = this.searchByDefault
            }

            this.$nextTick(() => {
                this.$refs.searchText.focus()
            })

        },

        closeForm() {
            this.$refs.searchText.blur()
            this.form.clear()
            // this.form.reset()
            this.form.searchText = null
            this.items = []
            this.pageCount = 0
        },

        selectItem(item) {
            this.$emit('selected', {item})
            this.closeForm()
        },

        async onSearch(resetPage=false) {

            if(this.menu==false) return

            if(resetPage) {
                this.form.page = 1
            }

            try {
                this.$refs.searchText.blur()

                this.searching = true
                this.pageCount = 0
                // this.items = []
                const params = { ...this.form.data() }
                const {data} = await this.form.get(this.api, {params})
                // console.log(data.data)

                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.searching = false
            }
        },
    }
}
</script>

<style>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }

    /* work with scoped */
    /* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
</style>
