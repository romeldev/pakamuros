<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        class="custom-autocomplete"
                        ref="autocomplete"
                        :items="items" clearable
                        item-value="IdReporte"
                        item-text="Descripcion"
                        label="Buscar"
                        v-model="formItem.Reporte"
                        hide-details="auto"
                        :error="formItem.errors.has('Reporte')"
                        :error-messages="formItem.errors.get('Reporte')"
                        return-object
                        @change="addItem"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.Reportes"
                        hide-default-footer
                        disable-filtering
                        disable-pagination
                        disable-sort
                        height="300"
                        class="rounded"
                    >
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn small icon color="red" @click="removeItem(item)" v-if="!readonly">
                                <v-icon small>mdi-delete</v-icon>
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
            formItem: new Form({
                Reporte: null,
            }),

            headers: [
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Módulo', value: 'Modulo', align: 'center' },
                { text: 'Acciones', value: 'actions', align: 'center'}
            ]
        }
    },

    computed: {

        items() {
            const uniqueGroupNames = new Set()
            this.catalogo.forEach(item => uniqueGroupNames.add(item.Modulo))
            const modulos = Array.from(uniqueGroupNames);

            let items = []
            for (const modulo of modulos) {
                items.push({ header: modulo.toUpperCase() })
                this.catalogo.forEach(item => {
                    if (item.Modulo == modulo) {
                        items.push({
                            ...item,
                            name: item.Descripcion,
                            group: item.Modulo,
                        })
                    }
                })
                items.push({ divider: true })
            }
            return items
        }
    },

    methods: {
        removeItem(item) {
            const index = this.form.Reportes.findIndex(x => x.IdReporte==item.IdReporte)
            this.form.Reportes.splice(index, 1)
        },

        resetItemForm() {
            this.formItem.clear()
            this.formItem.reset()
            this.$refs.autocomplete.reset()
        },

        addItem() {
            const item = this.formItem.data()
            const itemFound = this.form.Reportes.find(x => x.IdReporte==item.Reporte.IdReporte)
            if(itemFound) {
                this.$toast('warning', `El reporte "${itemFound.Descripcion}" ya existe.`)
                return
            }

            this.form.Reportes.push({
                IdReporte: item.Reporte.IdReporte,
                Descripcion: item.Reporte.Descripcion,
                Modulo: item.Reporte.Modulo,
            })

            this.resetItemForm()
        },
    }
}
</script>

<style>
    .checkbox-container {
        display: flex;
        flex-direction: row;
        align-items: center;
    }

    .custom-autocomplete >>> .v-divider {
        margin: 0 !important;
        padding: 0 !important;
    }
</style>>
