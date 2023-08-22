<template>
    <v-autocomplete
        :dense="dense"
        :outlined="outlined"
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
        :disabled="disabled"
    >
        <template #append>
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

            api: '/common/select/establecimientos'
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
                    search: this.search,
                    IdTipoReferencia: this.IdTipoReferencia, // 1: MINSA, 2: NO MINSA
                }
                const {data} = await axios.get(this.api, {params})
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
