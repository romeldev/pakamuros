<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined clearable
                        class="custom-autocomplete"
                        ref="autocomplete"
                        :items="items"
                        label="Buscar"
                        v-model="formItem.Item"
                        hide-details="auto"
                        :error="formItem.errors.has('Item')"
                        :error-messages="formItem.errors.get('Item')"
                        return-object
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" class="d-flex mt-2" v-if="!readonly">
                    <div>
                        <label class="mr-2">
                            <input type="checkbox" v-model="formItem.Agregar"> Agregar
                        </label>
                        <label class="mr-2">
                            <input type="checkbox" v-model="formItem.Modificar"> Modificar
                        </label>
                        <label class="mr-2">
                            <input type="checkbox" v-model="formItem.Consultar"> Consultar
                        </label>
                        <label class="mr-2">
                            <input type="checkbox" v-model="formItem.Eliminar"> Eliminar
                        </label>
                    </div>

                    <v-btn style="width: 24px; height: 24px;" fab dark color="primary" class="ml-1" @click="addItem()">
                        <v-icon small>mdi-plus</v-icon>
                    </v-btn>
                    <!-- <v-btn small icon color="red" @click="resetItemForm()">
                        <v-icon small>mdi-close</v-icon>
                    </v-btn> -->
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.Modulos"
                        hide-default-footer
                        disable-filtering
                        disable-pagination
                        disable-sort
                        class="rounded"
                        height="300"
                    >
                        <template v-slot:[`item.Agregar`]="{ item }" >
                            <v-checkbox dense class="mt-0 text-canter"
                                v-model="item.Agregar"
                                hide-details="auto"
                                :readonly="readonly"
                            ></v-checkbox>
                        </template>
                        <template v-slot:[`item.Modificar`]="{ item }" >
                            <v-checkbox dense class="mt-0 text-canter"
                                v-model="item.Modificar"
                                hide-details="auto"
                                :readonly="readonly"
                            ></v-checkbox>
                        </template>
                        <template v-slot:[`item.Consultar`]="{ item }" >
                            <v-checkbox dense class="mt-0 text-canter"
                                v-model="item.Consultar"
                                hide-details="auto"
                                :readonly="readonly"
                            ></v-checkbox>
                        </template>
                        <template v-slot:[`item.Eliminar`]="{ item }" >
                            <v-checkbox dense class="mt-0 text-canter"
                                v-model="item.Eliminar"
                                hide-details="auto"
                                :readonly="readonly"
                            ></v-checkbox>
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon small color="error" @click="removeItem(item)" v-if="!readonly">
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
                Item: null,
                Agregar: false,
                Modificar: false,
                Consultar: false,
                Eliminar: false,
            }),

            headers: [
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Módulo', value: 'Modulo' },
                { text: 'Agregar', value: 'Agregar', align: 'center' },
                { text: 'Modificar', value: 'Modificar', align: 'center' },
                { text: 'Consultar', value: 'Consultar', align: 'center' },
                { text: 'Eliminar', value: 'Eliminar', align: 'center' },
                { text: 'Acciones', value: 'actions', sortable: false, align: 'center'}
            ]
        }
    },

    computed: {
        items() {

            return this.catalogo.map(item => {
                return {
                    ...item,
                    value: item.IdListItem,
                    text: `${item.Modulo} - ${item.Descripcion}`,
                }
            })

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
            const index = this.form.Modulos.findIndex(x => x.IdListItem == item.IdListItem)
            this.form.Modulos.splice(index, 1)
        },

        validateFormItem(){
            this.formItem.clear()
            if(this.formItem.Item==null) {
                this.formItem.errors.set('Item', 'Seleccione un rol')
            }

            return !this.formItem.errors.any()
        },

        resetItemForm() {
            this.formItem.clear()
            this.formItem.reset()
            this.$refs.autocomplete.reset()
        },

        addItem() {
            if(this.validateFormItem()==false) return

            const item = this.formItem.data()

            const found = this.form.Modulos.find(x => x.IdListItem == item.Item.IdListItem)

            if(found) {
                this.$toast('warning', 'El permiso ya está agregado.')
                return
            }

            console.log('agregars')

            this.form.Modulos.push({
                IdListItem: item.Item.IdListItem,
                Descripcion: item.Item.Descripcion,
                Modulo: item.Item.Modulo,
                Agregar: item.Agregar,
                Modificar: item.Modificar,
                Consultar: item.Consultar,
                Eliminar: item.Eliminar,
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
