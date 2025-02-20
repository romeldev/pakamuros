<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left small>{{icon}}</v-icon>
            {{ title }}
            <!-- <v-btn x-small rounded class="primary ml-3" depressed @click="openBuscarProcedimientos" v-if="readonly==false">
                Nuevo
            </v-btn> -->

            <BuscadorServMed class="ml-3"
                :TienePaquetes="false"
                :IdPuntoCarga="-2"
                :IdTipoFinanciamiento="2"
                @click:row="handleBuscarProcedimientos"
                v-if="readonly==false"
                style="height: 15PX; min-height: 15PX;"
            />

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
                height="300px"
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
                <template v-slot:[`item.CodigoCPMS`]="{ item, index }" >
                    <input v-model="item.CodigoCPMS"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.CodigoCPMS`)
                        }"
                        :title="form.errors.get(`${formKey}.${index}.CodigoCPMS`)"
                        :readonly="readonly"
                    />
                </template>
                <template v-slot:[`item.CodigoDx`]="{ item, index }" >
                    <select v-model="item.CodigoDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.CodigoDx`)
                        }"
                        :disabled="readonly"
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
                <template v-slot:[`item.Resultado`]="{ item, index }" >
                    <input v-model="item.Resultado"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.Resultado`)
                        }"
                        :readonly="readonly"
                    />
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
                <template v-slot:[`item.CantidadEjecutada`]="{ item, index }" >
                    <input v-model="item.CantidadEjecutada"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`${formKey}.${index}.CantidadEjecutada`)
                        }"
                        :title="form.errors.get(`${formKey}.${index}.CantidadEjecutada`)"
                        :readonly="readonly"
                    />
                </template>
                <template v-slot:[`item.Actions`]="{ item, index }" >
                    <v-btn small icon :disabled="readonly">
                        <v-icon color="error" @click="removeItem(item, index)" small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
            <error-message :message="form.errors.get(`${formKey}`)" />
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        diagnosticos: { type: Array, default: () => [] },

        form: { type: Object },
        formKey: { type: String },

        readonly: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-needle',
            title: 'PROCEDIMIENTOS',

            headers: [
                // { text: 'TIPO', value: 'Tipo' },
                { text: 'Código', value: 'Codigo', align: 'center', width: 100 },
                { text: 'CPMS', value: 'CodigoCPMS', align: 'center', width: 100 },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'IND', value: 'CantidadPrescrita', align: 'center', width: 80 },
                { text: 'EJE', value: 'CantidadEjecutada', align: 'center', width: 80 },
                { text: 'RES', value: 'Resultado', align: 'center', width: 120 },
                { text: 'Codigo Dx', value: 'CodigoDx', align: 'center' },
                { text: 'TP', value: 'IdTipoPersonal', align: 'center' },
                { text: 'E', value: 'IdEspecialidad', align: 'center' },
                // { text: 'NumeroDx', value: 'NumeroDx', align: 'center', width: 100 },
                { text: 'Acciones', value: 'Actions', width: 60, align: 'center' },
            ],
        }
    },

    methods: {
        removeItem(item, index) {
            // const index = this.items.findIndex(x => x.Codigo == item.Codigo)
            this.items.splice(index, 1)
        },

        openBuscarProcedimientos() {
            this.$refs.BuscarProcedimientos.open()
        },

        handleBuscarProcedimientos({item}) {
            const found = this.items.find(x => x.Codigo === item.Codigo)
            if(found) {
                this.$toast('warning', `El procedimiento ${found.Descripcion} ya esta agregado.`)
                return
            }
            // console.log(this.form.Responsable)
            this.items.push({
                Codigo: item.CodigoCpt,
                CantidadPrescrita: null,
                CantidadEjecutada: null,
                PrecioUnitario: item.Precio,
                Descripcion: item.Nombre,
                CodigoDx: null,
                CodigoCPMS: item.Codigo,
                Resultado: null,

                IdTipoDocProf: this.form.Responsable.IdTipoDocumento,
                NroDocProf: this.form.Responsable.NumeroDocumento,
                IdTipoPersonal: this.form.Responsable.IdTipoPersonal,
                IdEspecialidad: this.form.Responsable.IdEspecialidad,
            })
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
        background-color: #D7D7D7 !important;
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
