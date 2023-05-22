<template>

<div>
    <v-autocomplete solo eager
        v-model="ubigeo"
        item-value="IdDistrito"
        item-text="NombreDistrito"
        :items="items"
        :loading="loading"
        :search-input.sync="search"
        hide-no-data
        hide-selected
        @change="handleChange('select', $emit)"
        return-object
        hide-details="auto"
        ref="autocomplete2"
        append-icon="mdi-close"
        @click:append="handleChange('close', null)"
    >
        <template v-slot:item="{item}">
            <template>
                <v-list-item-content>
                <v-list-item-title>{{ item.NombreDistrito }}</v-list-item-title>
                <v-list-item-subtitle>{{ item.NombreProvincia }} - {{ item.NombreDepartamento }}  </v-list-item-subtitle>
                </v-list-item-content>
            </template>
        </template>
    </v-autocomplete>
</div>
</template>

<script>
export default {
    data() {
        return {
            items: [],

            search: null,

            ubigeo: null,

            loading: false,
        }
    },

    watch: {
        search(value) {
            if( value &&  value.length > 3) {
                this.buscar()
            }
        }
    },

    methods: {

        handleChange(action) {
            this.$emit('change', {action, ubigeo: this.ubigeo})
            this.$refs.autocomplete2.reset()
        },

        async buscar() {
            if( this.loading ) return

            try {
                this.loading = true
                const params = { search: this.search }
                const {data} = await axios.get('/buscar/ubigeo', {params})
                this.items = data.data
            } catch (error) {
                console.log('my-error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
