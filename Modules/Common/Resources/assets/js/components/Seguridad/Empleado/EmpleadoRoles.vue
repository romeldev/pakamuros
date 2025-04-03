<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        class="custom-autocomplete"
                        ref="autocomplete"
                        :items="items"
                        label="Buscar"
                        v-model="formItem.Rol"
                        hide-details="auto" clearable
                        :error="formItem.errors.has('Rol')"
                        :error-messages="formItem.errors.get('Rol')"
                        return-object
                        @change="addItem"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.Roles"
                        hide-default-footer
                        disable-filtering
                        disable-pagination
                        disable-sort
                        height="150"
                    >
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn fab x-small text @click="removeItem(item)" v-if="!readonly">
                                <v-icon color="error">mdi-delete</v-icon>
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
                Rol: null,
            }),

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
            const index = this.form.Roles.findIndex(x => x.IdRol==item.IdRol)
            this.form.Roles.splice(index, 1)
        },

        resetItemForm() {
            this.formItem.clear()
            this.formItem.reset()
            this.$refs.autocomplete.reset()
        },

        addItem() {
            const item = this.formItem.data()
            const itemFound = this.form.Roles.find(x => x.IdRol==item.Rol.value)
            if(itemFound) {
                this.$toast('warning', `El rol "${itemFound.Descripcion}" ya esta agregado.`)
                this.resetItemForm()
                return
            }

            this.form.Roles.push({
                IdRol: item.Rol.value,
                Descripcion: item.Rol.text,
            })
            // Ordena alfabéticamente (A-Z)
            this.form.Roles.sort((a, b) => a.Descripcion.localeCompare(b.Descripcion));
            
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
