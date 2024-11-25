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
        returnObject: { type: Boolean },
        error: { type: undefined },
        errorMessages: { type: undefined },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
        disabled: { type: Boolean },
        IdTipoActividad: { type: Number},
    },

    data() {
        return {
            apiResource: '/his/buscar/actividad',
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
            //console.log('pasar el cursor')
            this.$nextTick(() => {
                this.$refs.autocomplete.focus()
            })
        },

        reset() {
            this.search = ''
            this.items = []
            this.page = 0
            this.pageCount = 0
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
                    IdTipoActividad: this.IdTipoActividad,
                }
                const {data} = await axios.get(this.apiResource, {params})
                this.items = data.data.map(item => ({
                    ...item,
                    value: item.Codigo,
                    text: this.search,
                }))
                console.log('item::'+JSON.stringify(this.items))
                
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
