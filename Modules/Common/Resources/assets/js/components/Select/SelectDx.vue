<template>
    <v-autocomplete dense outlined
        ref="autocomplete"
        label="Buscar"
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
        :readonly="readonly"
        :clearable="clearable"
    >
        <template #append>
            <v-icon>mdi-magnify</v-icon>
        </template>

        <template v-slot:item="data">
            <v-list-item-content>
                <v-list-item-title>{{ truncateText(`${data.item.Codigo} - ${data.item.Descripcion}`, 150) }}</v-list-item-title>
            </v-list-item-content>
        </template>

        <template v-slot:selection="data">
            {{`${data.item.Codigo} - ${data.item.Descripcion}`}}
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
        value: { type: undefined },
        returnObject: { type: Boolean },
        error: { type: undefined },
        errorMessages: { type: undefined },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
        disabled: { type: Boolean },
        IdFuenteFinanciamiento: { type: Number },
        itemsPerPage: { type: Number, default: 10 },
    },

    data() {
        return {
            apiResource: '/buscarV2/diagnosticos',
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
            console.log('pasar el cursor')
            this.$nextTick(() => {
                this.$refs.autocomplete.focus()
            })
        },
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

        reset() {
            this.search = ''
            // this.page = 0
            // this.items = []
            // this.pageCount = 0

            this.$nextTick(() => {
                this.$refs.autocomplete.reset()
            })
        },

        async findAndSelect(IdDiagnostico) {
            try {
                this.items = []
                this.loading = true
                const params = { IdDiagnostico }
                const {data} = await axios.get(`${this.apiResource}`, {params})

                if(data.data.length==1) {
                    const item = data.data[0] || null
                    this.items.push(item)

                    //selecciona el primer elemento del autocomplete
                    this.$nextTick(() => {
                        this.$refs.autocomplete.selectItem(item)
                        this.$emit('input', IdDiagnostico)
                    })
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar y seleccionar el diagnóstico')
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
                    IdFuenteFinanciamiento: this.IdFuenteFinanciamiento,
                }
                const {data} = await axios.get(this.apiResource, {params})
                this.items = data.data.map(item => ({
                    ...item,
                    value: item.IdDiagnostico,
                    text: this.search,
                }))

                this.pageCount = data.data.length==0? 0: data.meta.last_page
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
