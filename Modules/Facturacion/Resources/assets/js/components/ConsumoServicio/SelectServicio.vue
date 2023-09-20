<template>
    <v-autocomplete dense outlined
        ref="input"
        :label="label"
        :items="items"
        :value="value"
        @input="$emit('input', $event)"
        :loading="loading"
        :search-input.sync="search"
        hide-details="auto"
        :error="error"
        :error-messages="errorMessages"
        :return-object="returnObject"
    >
        <template #append>
            <v-icon>mdi-magnify</v-icon>
        </template>

        <template v-slot:item="data">
            <v-list-item-content>
                <v-list-item-title>{{`${data.item.Codigo} - ${data.item.Nombre}`}}</v-list-item-title>
            </v-list-item-content>
        </template>

        <template v-slot:selection="data">
            {{`${data.item.Codigo} - ${data.item.Nombre}`}}
        </template>

        <template #append-item>
            <v-pagination class="mx-auto" dense
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </template>
    </v-autocomplete>
</template>

<script>
export default {
    props: {
        value: { type: undefined },
        label: { type: String },
        returnObject: { type: Boolean },
        error: { type: Boolean },
        errorMessages: { type: undefined },

        IdPuntoCarga: { type: Number },
        IdTipoFinanciamiento: { type: Number },
    },

    data() {
        return {
            loading: null,
            items: [],
            timer: null,
            page: 0,
            pageCount: 0,
            search: '',
        }
    },

    watch: {
        search(value) {
            if(value!==null && value.length > 0) {
                clearTimeout(this.timer)
                this.timer = setTimeout(() => {
                    this.getData()
                }, 500)
            }
        }
    },

    methods: {
        initFocus() {
            this.$nextTick(() => {
                this.$refs.input.focus()
            })
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    page: this.page,

                    IdPuntoCarga: this.IdPuntoCarga,
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                    IdFiltroTipo: 2, // 1: Codigo Servicio, 2: Descripcion Servicio
                    Filtro: this.search,
                    TipoServicioOfrecido: 1, // 0: Solo insumos, 1: Solo CPT, 2: Ambos
                }
                const {data} = await axios.get('/facturacion/ordenes-servicio/buscar/productos', {params})
                this.items = data.data.map(item => ({
                    ...item,
                    value: item.IdProducto,
                    text: this.search,
                }))
                this.pageCount = data.meta.last_page
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar datos')
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
