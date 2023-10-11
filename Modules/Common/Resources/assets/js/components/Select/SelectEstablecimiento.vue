<template>
    <v-autocomplete
        :dense="dense"
        :outlined="outlined"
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
        :return-object="returnObject"
        :disabled="disabled"
        :readonly="readonly"
    >
        <template #append v-if="!readonly">
            <v-icon>mdi-magnify</v-icon>
        </template>

        <template v-slot:item="data">
            <v-list-item-content>
                <v-list-item-title>{{`${data.item.Codigo} - ${data.item.Nombre}`}}</v-list-item-title>
                <v-list-item-subtitle>{{data.item.Distrito}}</v-list-item-subtitle>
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
        readonly: { type: Boolean },
        value: { type: undefined },
        label: { type: String },
        returnObject: { type: Boolean },
        dense: { type: Boolean },
        outlined: { type: Boolean },
        disabled: { type: Boolean },
        error: { type: Boolean },
        errorMessages: { type: undefined },

        IdTipoReferencia: { type: undefined },
    },

    data() {
        return {
            loading: null,
            items: [],
            timer: null,
            page: 0,
            pageCount: 0,
            search: '',

            apiResource: '/common/select/establecimientos'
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

        async findAndSelect(IdEstablecimiento, IdTipoReferencia) {
            try {
                this.items = []
                this.loading = true
                const params = {IdEstablecimiento, IdTipoReferencia}
                const {data} = await axios.get(`${this.apiResource}`, {params})

                if(data.data.length==1) {
                    const item = data.data[0] || null
                    this.items.push(item)

                    //selecciona el primer elemento del autocomplete
                    this.$nextTick(() => {
                        this.$refs.autocomplete.selectItem(item)
                        this.$emit('input', IdEstablecimiento)
                    })
                }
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
                this.loading = true
                const params = {
                    page: this.page,
                    search: this.search,
                    IdTipoReferencia: this.IdTipoReferencia, // 1: MINSA, 2: NO MINSA
                }
                const {data} = await axios.get(this.apiResource, {params})
                this.items = data.data.map(item => ({
                    ...item,
                    value: item.IdEstablecimiento,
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
