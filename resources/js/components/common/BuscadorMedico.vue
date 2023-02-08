<template>
    <v-card flat class="d-flex">
        <v-autocomplete dense solo
            :items="[]"
            placeholder="Buscar médico"
            hide-details="auto"
            :loading="isLoading"
            @change="selectItem"
            ref="autocomplete"
            return-object
            :append-outer-icon="showBtnClose? 'mdi-close': ''"
            @click:append-outer="$emit('onClose')"
        >
            <template #append>
                <v-icon>mdi-magnify</v-icon>
            </template>
        </v-autocomplete>
    </v-card>
</template>

<script>

import {mapState} from 'vuex'

export default {

    props: {
        showBtnClose: { type: Boolean, default: false },
    },
    data() {
        return {
            isLoading: false,
            diagnostico: null,

            search: '',

            form: new Form({
                SearchBy: 'all',
                SearchText: null
            }),

            items: [],

            menu: null,

            filterToggle: null,
        }
    },

    computed: {
        // ...mapState({
        //     medicos: state => state.repo.medico.items,
        // }),

        // _items() {
        //     return this.medicos
        //     .filter(item =>  item.Servicio)
        //     .map( item => {

        //         let fullname = item.ApellidoPaterno
        //         if(item.ApellidoMaterno) fullname += ' ' + item.ApellidoMaterno
        //         if(item.Nombres) fullname += ' ' + item.Nombres
        //         if(item.Colegiatura) fullname += ' ' + item.Nombres

        //         return {
        //             ...item,
        //             text: fullname,
        //             value: item.IdMedico
        //         }
        //     })
        // }
    },

    watch: {
        'form.SearchText' (val) {
            if (!val)  return

            this.items = []

            if(val.length < 3) return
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
            this.$emit('selected', {item})
            this.$refs.autocomplete.reset()
        },

        async fetchData() {
            try {
                this.isLoading = true
                const {data} = await this.form.get('/buscar/medicos', {
                    params: { ...this.form.data() }
                })

                this.items = data.data.map(item => {
                    return {
                        ...item,
                        text: item.ApellidosNombres + (item.Colegiatura? ` (${item.Colegiatura})`: ''),
                        value: item.IdMedico
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.isLoading = false
            }
        }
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
