<template>
    <div class="mt-5">
        <v-autocomplete dense solo
            @scroll="checkScroll"

            :items="items"
            placeholder="Buscar Diagnostico"
            hide-details="auto"
            :loading="isLoading"
            :search-input.sync="search"
            @change="selectItem"
            ref="autocomplete"
            return-object
            append-icon="mdi-magnify"
        >
            <!-- <template #prepend>
                <select v-model="form.BuscarPor" @change="changeSearchBy()">
                    <option value="Codigo">Codigo</option>
                    <option value="Descripcion">Descripcion</option>
                </select>
            </template> -->
        </v-autocomplete>


        <v-autocomplete ref="autocomplete2"
            @click="checkIfScrolledToBottom"
            :items="items2"
        >
            <!-- contenido de autocomplete -->
        </v-autocomplete>
    </div>
</template>

<script>
export default {
    data() {
        return {
            isLoading: false,
            diagnostico: null,

            search: '',
            textSearch: '',

            form: new Form({
                BuscarPor: 'Descripcion', // Codigo, Descripcion
                Texto: null
            }),

            items: [],

            items2: [
                'Uno',
                'Dos',
                'Tres',
                'Cuatro',
                'Cinco',
                'Seis',
                'Siete',
                'Ocho',
                'Nueve',
                'Diez',
            ]
        }
    },

    watch: {
        search (val) {
            if (!val)  return

            this.items = []
            this.fetchEntriesDebounced()
        }
    },

    mounted() {
        // console.log('mounted', this.$refs.autocomplete2.$refs.menu)

        this.$nextTick(() => {
            const menu = this.$refs.autocomplete2.$refs.menu
            menu.$el.addEventListener('scroll', this.checkIfScrolledToBottom)
        })
    },

    methods: {

        checkIfScrolledToBottom() {

            console.log('aui...')
            const menu = this.$refs.autocomplete.$refs.menu
            const isAtBottom = menu.scrollHeight - menu.clientHeight <= menu.scrollTop + 1

            if (isAtBottom) {
                // Haz algo aquí cuando se haya alcanzado el final del scroll
                console.log('algo aqui')
            }
        },

        checkScroll(event) {
            const el = event.target;

            console.log('checkScroll', el)

            if (el.scrollTop + el.clientHeight >= el.scrollHeight) {
                console.log("Final del scroll alcanzado");
            }
        },
        
        fetchEntriesDebounced() {
            clearTimeout(this._searchTimerId)
            this._searchTimerId = setTimeout(() => {
                this.fetchData()
            }, 500)
        },

        changeSearchBy() {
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
                const data = await this.form.get('/buscar/diagnosticos', {
                    params: {
                        searchText: this.search,
                        searchBy: this.form.BuscarPor
                    }
                })

                this.items = data.data.map(item => {
                    return {
                        ...item,
                        text: `${item.Codigo} - ${item.Descripcion}`,
                        value: item.IdDiagnostico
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

</style>
