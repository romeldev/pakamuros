<template>
    <v-card flat class="d-flex">
        <v-autocomplete dense solo
            :items="items"
            placeholder="Buscar"
            hide-details="auto"
            :loading="loading"
            @change="selectItem"
            ref="autocomplete"
            return-object
            class="select-prepend"
            :search-input.sync="form.search"
            @keydown.enter.stop="getData()"

        >
            <template #prepend>
                <v-btn-toggle dense
                    mandatory
                    v-model="searchBy"
                    @change="changeFilter"
                >
                    <v-btn value="Paquete" title="Paquete">
                        <v-icon>mdi-package</v-icon>
                    </v-btn>

                    <v-btn value="Producto" title="Producto">
                        <v-icon>mdi-cube-outline</v-icon>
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
        IdPuntoCarga: { type: Number, default: null },
    },

    data() {
        return {
            loading: false,
            diagnostico: null,

            searchBy: 'Producto', // Producto, Paquete
            form: new Form({
                search: null,
            }),

            items: [],

            menu: null,

            filterToggle: null,
        }
    },

    methods: {
        changeFilter() {
            this.search = ''
            this.items = []
        },

        selectItem(item){
            console.log('selectItem', item)
        },

        async getData() {
            try {
                this.loading = true

                const url = this.searchBy=='Paquete'? '/buscarV2/catalogo/paquetes': '/buscarV2/catalogo/servicios'
                const params = {
                    ...this.form.data(),
                    IdPuntoCarga: this.IdPuntoCarga,
                }

                const {data} = await this.form.get(url, {params})

                this.items = data.data.map(item => {
                    return {
                        ...item,
                        value: item.IdProducto,
                        text: item.Nombre,
                    }
                })

                console.log(this.items)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style scoped>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }

    /* work with scoped */
    /* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
</style>
