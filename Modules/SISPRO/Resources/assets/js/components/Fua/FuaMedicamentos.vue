<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
            </v-card-subtitle>

            <v-card-text class="px-0 py-0">
                <v-data-table dense
                    :headers="headers"
                    :items="form[formKey]"
                    disable-sort
                    disable-filtering
                    disable-pagination
                    hide-default-footer
                    :loading="loading"
                    height="150px"
                >
                    <template v-slot:[`item.Codigo`]="{ item, index }" >
                        <input v-model="item.Codigo"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`${formKey}.${index}.Codigo`)
                            }"
                            :title="form.errors.get(`${formKey}.${index}.Codigo`)"
                            :readonly="readonly"
                        />
                    </template>
                    <template v-slot:[`item.CodigoDx`]="{ item, index }" >
                        <select v-model="item.CodigoDx"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`${formKey}.${index}.CodigoDx`)
                            }"
                            :title="form.errors.get(`${formKey}.${index}.CodigoDx`)"
                            :readonly="readonly"
                        >
                            <option v-for="(item, key) in diagnosticos"
                                :key="key"
                                :value="item.CodigoDx"
                                :title="item.Descripcion"
                            >
                                {{ item.CodigoDx }}
                            </option>
                        </select>
                    </template>
                    <template v-slot:[`item.CantidadPrescrita`]="{ item, index }" >
                        <input v-model="item.CantidadPrescrita"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`${formKey}.${index}.CantidadPrescrita`)
                            }"
                            :title="form.errors.get(`${formKey}.${index}.CantidadPrescrita`)"
                            :readonly="readonly"
                        />
                    </template>
                    <template v-slot:[`item.CantidadEntregada`]="{ item, index }" >
                        <input v-model="item.CantidadEntregada"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`${formKey}.${index}.CantidadEntregada`)
                            }"
                            :title="form.errors.get(`${formKey}.${index}.CantidadEntregada`)"
                            :readonly="readonly"
                        />
                    </template>

                    <template v-slot:[`item.Actions`]="{ item, index }" >
                        <v-btn small icon v-if="!readonly">
                            <v-icon @click="removeItem(item, index)" color="error" small>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>
        <error-message :message="form.errors.get(`${formKey}`)" class="ml-2 mt-2" />
    </div>
</template>

<script>

export default {

    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        diagnosticos: { type: Array, default: () => [] },
        form: { type: Object },
        formKey: { type: String },
        readonly: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'MEDICAMENTOS',

            headers: [
                { text: 'Código', value: 'Codigo', align: 'center', width: 100 },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'C. Prescrita', value: 'CantidadPrescrita', align: 'center', width: 100 },
                { text: 'C. Entregada', value: 'CantidadEntregada', align: 'center', width: 100 },
                { text: 'CódigoDx', value: 'CodigoDx', align: 'center', width: 100 },
                { text: 'Acciones', value: 'Actions', width: 60, align: 'center' },
            ],
        }
    },

    methods: {
        removeItem(item, index) {
            // const index = this.items.findIndex(x => x.Codigo == item.Codigo)
            this.items.splice(index, 1)
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
