<template>
    <v-card flat class="d-flex">
        <v-autocomplete dense outlined :items="items" :placeholder="placeholder" hide-details="auto" :loading="form.busy"
            :search-input.sync="search" @change="selectItem" ref="autocomplete" return-object class="select-prepend"
            :append-outer-icon="showBtnClose ? 'mdi-close' : ''" @click:append-outer="$emit('onClose')">
            <template #prepend>
                <v-btn-toggle dense mandatory v-model="form.BuscarPor" @change="changeFilter">
                    <v-btn value="Codigo">
                        <v-icon small>mdi-pound</v-icon>
                    </v-btn>

                    <v-btn value="Descripcion">
                        <v-icon small>mdi-format-text</v-icon>
                    </v-btn>
                </v-btn-toggle>

            </template>
            <template #append>
                <v-icon>mdi-magnify</v-icon>
            </template>
        </v-autocomplete>
    </v-card>
</template>

<script>

export default {

    props: {
        showBtnClose: { type: Boolean, default: false },
        placeholder: { type: String, default: 'Buscar intervención' },
        ptsCarga: { type: String },
        IdTipoFinanciamiento: { type: Number/String, default: null },
    },
    data() {
        return {
            search: '',
            form: new Form({
                BuscarPor: 'Descripcion', // Codigo, Descripcion
                Texto: null
            }),
            items: [],
            menu: null,
            filterToggle: null,
        }
    },

    watch: {
        search(val) {
            if (!val) return

            this.items = []

            if (val.length < 3) return
            this.fetchEntriesDebounced()
        }
    },


    methods: {

        fetchEntriesDebounced() {
            clearTimeout(this._searchTimerId)
            this._searchTimerId = setTimeout(() => {
                this.fetchData()
            }, 500)
        },

        changeFilter() {
            this.search = ''
            this.items = []
        },

        selectItem(item) {
            this.$emit('selected', { item })
            this.$refs.autocomplete.reset()
        },

        async fetchData() {
            try {
                const data = await this.form.get('/cqx/common', {
                    params: {
                        service: 'buscarCatalogoServicios',
                        searchText: this.search,
                        searchBy: this.form.BuscarPor,
                        ptsCarga: this.ptsCarga,
                        IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                    }
                })

                this.items = data.data.map(item => {
                    return {
                        ...item,
                        text: `${item.Codigo} - ${item.Nombre}`,
                        value: item.IdProducto
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            }
        }
    }
}
</script>

<style>
.select-prepend>.v-input__prepend-outer {
    margin-top: 0px !important;
}

/* work with scoped */
/* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
</style>
