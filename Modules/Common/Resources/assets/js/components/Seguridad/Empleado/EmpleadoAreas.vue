<template>
    <v-card outlined>
        <v-card-text>
            <v-row dense>
                <!-- Area es donde se vab aguardar el valor de foamr temporal, lo que se envia es IdTipoArea = IdTipoArea //nivelArea -->
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        ref="autocomplete"
                        :items="nivelAreas" clearable
                        item-value="IdTipoArea"
                        item-text="Descripcion"
                        label="Nivel de Área"
                        v-model="formItem.Area"
                        hide-details="auto"
                        :error="formItem.errors.has('Area')"
                        :error-messages="formItem.errors.get('Area')"
                        return-object
                        @change="buscarSubAreas()"
                    ></v-autocomplete>
                </v-col>
                <!-- SubArea es donde se vab aguardar el valor de foamr temporal, lo que se envia es IdNodo = IdNodo //Organigrama -->
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        ref="autocomplete2"
                        :items="subAreas" clearable
                        label="Área Específica"
                        item-value="IdNodo"
                        item-text="Descripcion"
                        v-model="formItem.SubArea"
                        hide-details="auto"
                        :error="formItem.errors.has('SubArea')"
                        :error-messages="formItem.errors.get('SubArea')"
                        return-object
                        @change="addItem"
                        :loading="loadingSubAreas"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.LugaresTrabajoArea"
                        hide-default-footer
                        disable-filtering
                        disable-pagination
                        disable-sort
                        height="150"
                        class="rounded"
                    >
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn small dark icon @click="removeItem(item)" v-if="!readonly">
                                <v-icon color="error" small>mdi-delete</v-icon>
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
        nivelAreas: { type: Array, default: () => [] },
        readonly: { type: Boolean },
    },

    data() {
        return {
            formItem: new Form({
                Area: null,
                SubArea: null,
            }),

            headers: [
                { text: 'Nivel Área', value: 'Area' }, //debe ir lo de formItem
                { text: 'Área Específica', value: 'SubArea' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center'}
            ],

            subAreas: [],
            loadingSubAreas: false,
        }
    },

    computed: {

    },

    methods: {
        async buscarSubAreas() {
            try {
                this.subAreas = []
                this.loadingSubAreas = true
                const params = {
                    service: 'getMetaEmpleadoAreaForm',
                    IdTipoArea: this.formItem.Area.IdTipoArea,
                }
                const {data} = await this.form.get(`/common`, {params})
                this.subAreas = data.subAreas
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingSubAreas = false
            }
        },

        removeItem(item) {
            const index = this.form.LugaresTrabajoArea.findIndex(x => x.IdTipoArea==item.IdTipoArea && x.IdNodo==item.IdNodo)
            this.form.LugaresTrabajoArea.splice(index, 1)
        },

        resetItemForm() {
            this.formItem.clear()
            this.formItem.reset()
            this.$refs.autocomplete.reset()
            this.$refs.autocomplete2.reset()
        },

        addItem() {
            const item = this.formItem.data()
            const itemFound = this.form.LugaresTrabajoArea.find(x => x.IdTipoArea==item.Area.IdTipoArea && x.IdNodo==item.SubArea.IdNodo )
            if(itemFound) {
                this.$toast('warning', `El lugar "${itemFound.SubArea} - ${itemFound.Area}" ya esta agregado.`)
                this.formItem.SubArea = null
                this.$refs.autocomplete2.reset()
                return
            }

            this.form.LugaresTrabajoArea.push({
                IdTipoArea: item.Area.IdTipoArea,
                IdNodo: item.SubArea.IdNodo,
                Area: item.Area.Descripcion,
                SubArea: item.SubArea.Descripcion,
            })

            this.formItem.SubArea = null
            this.$refs.autocomplete2.reset()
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
