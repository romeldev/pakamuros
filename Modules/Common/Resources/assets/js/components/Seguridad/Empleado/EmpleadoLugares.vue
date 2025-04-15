<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        ref="autocomplete"
                        item-value="IdArea"
                        item-text="Descripcion"
                        :items="areas"
                        label="Área" clearable
                        v-model="formItem.Area"
                        hide-details="auto"
                        :error="formItem.errors.has('Area')"
                        :error-messages="formItem.errors.get('Area')"
                        return-object
                        @change="buscarSubAreas()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        ref="autocomplete2"
                        :items="subAreas"
                        item-value="IdSubArea"
                        item-text="Descripcion"
                        label="Sub Área" clearable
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
                        :items="form.LugaresTrabajo"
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
        areas: { type: Array, default: () => [] },
        readonly: { type: Boolean },
    },

    data() {
        return {
            formItem: new Form({
                Area: null,
                SubArea: null,
            }),

            headers: [
                { text: 'Área', value: 'Area', align: 'center' },
                { text: 'Sub Área', value: 'SubArea' },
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
                    service: 'buscarSubAreasTrabajo',
                    IdArea: this.formItem.Area.IdArea,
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
            const index = this.form.LugaresTrabajo.findIndex(x => x.IdArea==item.IdArea && x.IdSubArea==item.IdSubArea)
            this.form.LugaresTrabajo.splice(index, 1)
        },

        resetItemForm() {
            this.formItem.clear()
            this.formItem.reset()
            this.$refs.autocomplete.reset()
            this.$refs.autocomplete2.reset()
        },

        addItem() {
            const item = this.formItem.data();
            
            // Verificación segura antes de comparar
            if (!item.Especialidad || !item.Especialidad.Nombre) {
                this.$toast('error', 'Especialidad no válida');
                return;
            }

            const itemFound = this.form.Medico.Especialidades.find(x => 
                x.IdEspecialidad === item.Especialidad.IdEspecialidad
            );
            
            if(itemFound) {
                this.$toast('warning', `La especialidad "${itemFound.Descripcion}" ya está agregada.`);
                this.formItem.Especialidad = null;
                this.$refs.autocomplete2.reset();
                return;
            }

            this.form.Medico.Especialidades.push({
                IdDepartamento: item.Departamento?.IdDepartamento || null,
                Departamento: item.Departamento?.Nombre || 'Sin departamento',
                IdEspecialidad: item.Especialidad.IdEspecialidad,
                Descripcion: item.Especialidad.Nombre,
            });

            this.formItem.Especialidad = null;
            
            // Ordenación segura con localeCompare
            this.form.Medico.Especialidades.sort((a, b) => {
                // Primero por departamento (manejo de valores nulos)
                const departamentoA = a.Departamento?.toString()?.toLowerCase() || '';
                const departamentoB = b.Departamento?.toString()?.toLowerCase() || '';
                
                // Luego por especialidad
                const especialidadA = a.Descripcion?.toString()?.toLowerCase() || '';
                const especialidadB = b.Descripcion?.toString()?.toLowerCase() || '';
                
                // Comparación segura
                return departamentoA.localeCompare(departamentoB, 'es', { sensitivity: 'base' }) || 
                    especialidadA.localeCompare(especialidadB, 'es', { sensitivity: 'base' });
            });
            
            this.$refs.autocomplete2.reset();
        }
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
