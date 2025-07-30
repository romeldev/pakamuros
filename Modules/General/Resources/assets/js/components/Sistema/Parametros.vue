<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
            <v-text-field dense outlined
                v-model="search"
                append-icon="mdi-magnify"
                label="Buscar"
                hide-details
            ></v-text-field>
        </v-card-subtitle>
        <div style="max-height: 50vh; overflow-y: auto;">
        <v-data-table dense
            :headers="headers"
            :items="items"
            :search="search"
            disable-sort
        >
            <template v-slot:[`item.Valor`]="props">
                <v-edit-dialog
                    @open="openValor(props.item)"
                    @save="saveValor"
                >
                    <span class="fixed-width-span">{{ props.item.Valor }}</span>
                    <template v-slot:input>
                        <v-text-field
                            v-model="form.Valor"
                            label="Editar"
                            single-line
                            counter
                        ></v-text-field>
                    </template>
                </v-edit-dialog>
            </template>
        </v-data-table>
        </div>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            title: 'PARÁMETROS',
            saving: false,
            items: [],
            search: '',
            form: new Form({
                IdParametro: null,
                Clave: null,
                Valor: null,
            }),

            headers: [
                { text: 'ID', value: 'IdParametro', width: 50  },
                { text: 'Clave', value: 'Clave'  },
                { text: 'Valor', value: 'Valor', width: 300 },
            ],
        }
    },

    mounted() {
        this.getData()
    },

    methods: {

        openValor(item) {
            const itemTmp = JSON.parse(JSON.stringify(item))
            this.form.fill(itemTmp)
        },

        saveValor() {
            this.onSave()
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await axios.get('/common/sistema/parametros')
                this.items = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al obtener los datos')
            } finally {
                this.loading = false
            }
        },

        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/common/sistema/parametros/${this.form.IdParametro}`)
                const index = this.items.findIndex(item => item.IdParametro === this.form.IdParametro)
                this.items.splice(index, 1, data.data)
                this.$toast('success', `Parametro ${data.data.Clave} guardado!`)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style scoped>
.fixed-width-span {
  display: inline-block;
  width: 200px; /* Puedes ajustar este valor según tus necesidades */
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
</style>
