<template>
    <v-card flat class="d-flex">
        <v-card width="180" flat class="mr-2">
            <v-select dense solo
                label="Filtrar"
                :items="filters"
                hide-details="auto"
                v-model="form.SearchBy"
                append-icon=""
                prepend-inner-icon="mdi-filter"
                @change="changeSearchBy"
            ></v-select>
        </v-card>

        <v-autocomplete dense solo
            :items="items"
            item-value="IdPaciente"
            item-text="Descripcion"
            placeholder="Buscar paciente"
            hide-details="auto"
            :loading="loading || loadingInfo"
            :search-input.sync="form.SearchText"
            @change="selectItem"
            ref="autocomplete"
            return-object

            @keyup.enter="onSearch"
        >
            <template #append>
                <v-icon>mdi-magnify</v-icon>
            </template>
        </v-autocomplete>
    </v-card>
</template>

<script>

export default {
    data() {
        return {
            loading: false,
            loadingInfo: false,

            form: new Form({
                SearchBy: 'Documento',
                SearchText: '',
            }),

            items: [],

            filters: [
                { value: 'Documento', text: 'Documento', icon: 'mdi-pound' },
                { value: 'Apellidos', text: 'Apellidos', icon: 'mdi-pound' },
                { value: 'Nombres', text: 'Nombres', icon: 'mdi-format-text' },
                { value: 'Historia', text: 'Historia', icon: 'mdi-pound' },
            ],

            filter: {
                value: 'Descripcion',
                text: 'Descripcion',
                icon: 'mdi-format-text'
            },

            menu: null,
        }
    },

    watch: {
        'form.SearchText'(val) {
            // if (!val)  return
            // if(val.length < 3) return
            // this.items = []
            // this.fetchEntriesDebounced()
        }
    },

    methods: {

        onSearch(e) {
            this.fetchData()
        },

        fetchEntriesDebounced() {
            clearTimeout(this._searchTimerId)
            this._searchTimerId = setTimeout(() => {
                this.fetchData()
            }, 500)
        },

        changeSearchBy() {
            this.form.SearchText = ''
            this.items = []
        },

        async selectItem(item) {
            const data = await this.fetchInfo(item.IdPaciente)

            if(!data) return

            this.$emit('selected', data)
            this.$refs.autocomplete.reset()
        },

        async fetchData() {
            try {
                this.loading = true
                const {data} = await this.form.get('/buscar/pacientes', {
                    params: {
                        ...this.form.data(),
                    }
                })

                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async fetchInfo(IdPaciente) {
            try {
                this.loadingInfo = true
                const {data} = await this.form.get(`/emergencia/pacientes/${IdPaciente}`)
                return data.data
            } catch (error) {
                console.error('error', error.message)
                this.$toast('error', "No se pudo obtener la información del paciente")
                return null
            } finally {
                this.loadingInfo = false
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
