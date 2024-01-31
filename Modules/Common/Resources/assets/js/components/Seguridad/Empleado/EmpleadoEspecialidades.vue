<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        class="custom-autocomplete"
                        ref="autocomplete"
                        :items="items"
                        label="Buscar especialidades"
                        hide-details="auto"
                        return-object
                        @change="addItem"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.Especialidades"
                        hide-default-footer
                        disable-filtering
                        disable-pagination
                        disable-sort
                        fixed-header
                        height="150"
                    >
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn small icon @click="removeItem(item)" v-if="!readonly">
                                <v-icon small>mdi-close</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: undefined },
        catalogo: { type: Array, default: () => [] },
        readonly: { type: Boolean },
    },

    data() {
        return {
            headers: [
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center'}
            ]
        }
    },

    computed: {
        items() {
            return this.catalogo
        }
    },

    methods: {
        removeItem(item) {
            const index = this.form.Especialidades.findIndex(x => x.IdEspecialidad==item.IdEspecialidad)
            this.form.Especialidades.splice(index, 1)
        },

        addItem(item) {
            const itemFound = this.form.Especialidades.find(x => x.IdEspecialidad==item.value)
            if(itemFound) {
                this.$toast('warning', `La especialidad "${itemFound.text}" ya esta agregada.`)
                return
            }

            this.form.Especialidades.push({
                IdEspecialidad: item.value,
                Descripcion: item.text,
            })
            this.$refs.autocomplete.reset()
        },
    }
}
</script>