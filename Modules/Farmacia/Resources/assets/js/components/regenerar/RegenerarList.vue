<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>

            <v-btn color="primary" small outlined @click="$emit('click:crud')">
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" md="6">
                    <v-row dense class="pa-3">
                        <v-col cols="12">
                            <v-autocomplete label="Farmacia" :items="meta['farmacias']" v-model="form.IdAlmacenes"
                                multiple :loading="form.busy" hide-details="auto" dense outlined clearable
                                :error-messages="form.errors.get('IdAlmacenes')">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense hide-details="auto" outlined append-icon="mdi-magnify"
                                :hint="form.Insumo" persistent-hint :loading="form.busy" @keydown.enter="findCodigo()"
                                @click:append="$refs.seleccionfarmref.openModal()"
                                :error-messages="form.errors.get('codigo')" v-model="form.Codigo" label="Codigo Insumo">
                            </v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-btn block @click="initProcess" color="primary" :loading="form.busy">
                                INICIAR REGENERACIÓN
                            </v-btn>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" md="6" class="text-center">
                    <v-progress-circular :size="100" color="teal" indeterminate v-if="form.busy">
                    </v-progress-circular>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-text>
            <v-data-table :headers="headers" :items="items">
                <template v-slot:item.Estado="{ item }">
                    <v-chip small :color="item.EstadoColor" label outlined>{{ item.Estado }}</v-chip>
                </template>
            </v-data-table>
        </v-card-text>
        <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)" withMov>
        </CModalFarmInsumo>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        apiUrl: "/farmacia/tools/regenerar",
        title: "FARMACIA-REGENERAR-SALDOS",
        icon: "mdi-swap-vertical",
        items: [],
        form: new Form({
            IdAlmacenes: [],
            Codigo: null,
            Insumo: null,
        }),
        meta: [],
        headers: [
            { text: 'Almacen', value: 'Almacen' },
            { text: 'Estado', value: 'Estado' },
            { text: 'Usuario', value: 'Usuario' },
            { text: 'FechaInicio', value: 'FechaInicio' },
            { text: 'FechaFin', value: 'FechaFin' },
        ],
    }),
    computed: {
        headersComp() {
            let headers = this.headers;
            return headers;
        },
    },
    created() {
        this.getResources();
        this.getItems();
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.getData();
        },
        async initProcess(reset = true) {
            if (!this.validateForm()) return;
            try {
                this.form.busy = true;
                let { data } = await this.form.post(this.apiUrl);
                this.$toast2('success', 'Proceso realizado exitosamente');
                this.getItems();
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async getResources() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('listRegenerar');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async getItems() {
            try {
                this.form.busy = true;
                let { data } = await axios.get(this.apiUrl)
                this.items = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        selectedInsumo(item) {
            this.form.Codigo = item.Codigo;
            this.form.Insumo = item.Nombre;
        },
        validateForm() {
            let valid = true;
            this.form.errors.clear();
            if (this.isNull(this.form.IdAlmacen, true) && this.form.IdAlmacenes.length == 0) {
                this.form.errors.set('IdAlmacen', 'Seleccione una farmacia');
                valid = false;
            }
            return valid;
        },

        async findCodigo() {
            this.form.Insumo = null;
            let codigo = this.form.Codigo;
            if (!codigo) return;
            this.$refs.seleccionfarmref.filters.Codigo = codigo;
            await this.$refs.seleccionfarmref.getRecordsByFilter(true);
            await this.getData();
        },
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
