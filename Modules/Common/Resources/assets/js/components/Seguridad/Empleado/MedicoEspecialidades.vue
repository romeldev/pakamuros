<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        class="custom-autocomplete"
                        ref="autocomplete"
                        :items="departamentosSort"
                        item-value="IdDepartamento"
                        item-text="Nombre"
                        label="Departamento"
                        v-model="formItem.Departamento"
                        hide-details="auto"
                        :error="formItem.errors.has('Departamento')"
                        :error-messages="formItem.errors.get('Departamento')"
                        return-object clearable
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" v-show="!readonly">
                    <v-autocomplete dense outlined
                        class="custom-autocomplete"
                        ref="autocomplete2"
                        :items="especialidades"
                        item-value="IdEspecialidad"
                        item-text="Nombre"
                        label="Especialidad"
                        v-model="formItem.Especialidad"
                        hide-details="auto"
                        :error="formItem.errors.has('Especialidad')"
                        :error-messages="formItem.errors.get('Especialidad')"
                        return-object clearable
                        @change="addItem"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="form.Medico.Especialidades"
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
        departamentos: { type: Array, default: () => [] },
        readonly: { type: Boolean },
    },

    data() {
        return {
            formItem: new Form({
                Departamento: null,
                Especialidad: null,
            }),

            headers: [
                { text: 'Departamento', value: 'Departamento', width: '40%' },
                { text: 'Especialidad', value: 'Descripcion', width: '40%' },
                { text: 'Acciones', value: 'actions', width: '20%', align: 'center' }
            ]
        }
    },

    computed: {
        especialidades() {
            return this.formItem.Departamento?.especialidades || []
        },
        departamentosSort() {
        return [...this.departamentos].sort((a, b) => 
            a.Nombre.localeCompare(b.Nombre, 'es', { sensitivity: 'base' }) // Ordena ignorando mayúsculas/minúsculas y acentos
        );
    },
    },

    methods: {
        removeItem(item) {
            // Verificar si el item existe en el array
            const index = this.form.Medico.Especialidades.findIndex(x => 
                x.IdEspecialidad === item.IdEspecialidad && 
                x.IdDepartamento === item.IdDepartamento
            );
            
            if (index !== -1) {
                this.form.Medico.Especialidades.splice(index, 1);
                this.$toast('success', 'Especialidad eliminada correctamente');
            } else {
                this.$toast('error', 'No se encontró la especialidad para eliminar');
            }
        },

        resetItemForm() {
            this.formItem.clear()
            this.formItem.reset()
            this.$refs.autocomplete.reset()
            this.$refs.autocomplete2.reset()
        },

        addItem() {
            const item = this.formItem.data();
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
                IdDepartamento: item.Departamento.IdDepartamento,
                Departamento: item.Departamento.Nombre, // Agregamos el nombre del departamento
                IdEspecialidad: item.Especialidad.IdEspecialidad,
                Descripcion: item.Especialidad.Nombre,
            });

            this.formItem.Especialidad = null;
            
            // Ordena primero por departamento y luego por especialidad
            this.form.Medico.Especialidades.sort((a, b) => {
                const deptCompare = a.Departamento.localeCompare(b.Departamento);
                return deptCompare !== 0 ? deptCompare : a.Descripcion.localeCompare(b.Descripcion);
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
