<template>
    <v-autocomplete dense outlined
        ref="autocomplete"
        :label="label"
        :items="items"
        :value="value"
        @input="$emit('input', $event)"
        :loading="loading"
        :search-input.sync="search"
        hide-details="auto"
        :error="error"
        :error-messages="errorMessages"
        @change="$emit('change', $event)"
        :return-object="returnObject"
        :readonly="readonly" :clearable="clearable"
    >
        <template #append>
            <v-icon>mdi-magnify</v-icon>
        </template>

        <template v-slot:item="data">
            <v-list-item-content>
                <v-list-item-title>{{ truncateText(`${data.item.Codigo} - ${data.item.Nombre}`, 150) }}</v-list-item-title>
            </v-list-item-content>
        </template>

        <template v-slot:selection="data">
            {{`${data.item.Codigo} - ${data.item.Nombre}`}}
        </template>

        <template #append-item>
            <v-pagination class="mx-auto" dense
                v-model="page"
                :length="pageCount"
                total-visible="6"
                @input="getData(false)"
            ></v-pagination>
        </template>
    </v-autocomplete>
</template>

<script>
export default {
    props: {
        label: { type: String, default: 'Buscar' },
        value: { type: undefined },
        error: { type: Boolean },
        errorMessages: { type: Array },
        returnObject: { type: Boolean },
        readonly: {type: Boolean},
        clearable: {type: Boolean},
        IdPuntoCarga: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdServicioIngreso: { type: Number},
        itemsPerPage: { type: Number, default: 10 },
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
                }, 1000)
            }
        }
    },

    methods: {
        truncateText(text, maxLength) {
            if (!text) return '';
            if (text.length <= maxLength) return text;
            
            // Truncar conservando palabras completas
            const truncated = text.substr(0, maxLength);
            const lastSpace = truncated.lastIndexOf(' ');
            
            return lastSpace > 0 
                ? truncated.substr(0, lastSpace) + '...' 
                : truncated + '...';
        },
        initFocus() {
            this.$nextTick(() => {
                this.$refs.autocomplete.focus()
            })
        },

        async findAndSelect(id) {
            try {
                this.items = []
                this.loading = true
                const {data} = await axios.get(`/common/select/procedimientos?findId=${id}`)
                this.items.push(data.data)


                //selecciona el primer elemento del autocomplete
                this.$nextTick(() => {
                    this.$refs.autocomplete.selectItem(this.items[0])
                    this.$emit('input', id)
                })
                
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar y seleccionar el procedimientos')
            } finally {
                this.loading = false
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.items = []
                this.pageCount = 0
                this.loading = true
                const params = {
                    search: this.search,
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                    IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                    IdPuntoCarga: this.IdPuntoCarga,
                    IdServicioIngreso: this.IdServicioIngreso,
                }
                const {data} = await axios.get('/common/select/procedimientos', {params})
                this.items = data.data.map(item => ({
                    ...item,
                    value: item.IdProducto,
                    text: this.search,
                }))
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar el catalogo de procedimientos')
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
