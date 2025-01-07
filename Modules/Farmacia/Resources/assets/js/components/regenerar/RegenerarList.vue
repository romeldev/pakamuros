<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn @click="getData()" color="primary" text>
                <v-icon left>mdi-magnify</v-icon>
                BUSCAR
            </v-btn>
            <v-spacer></v-spacer>

            <v-btn color="primary" small outlined @click="$emit('click:crud')">
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense class="pa-3">
                <v-col cols="12" md="3">
                    <v-autocomplete label="Farmacia" :items="meta['farmacias']" v-model="form.IdAlmacenes" multiple
                        :loading="form.busy" hide-details="auto" dense outlined clearable
                        :error-messages="form.errors.get('IdAlmacenes')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="3">
                    <v-text-field dense hide-details="auto" outlined append-icon="mdi-magnify" :hint="form.Insumo"
                        persistent-hint :loading="form.busy" @keydown.enter="findCodigo()"
                        @click:append="$refs.seleccionfarmref.openModal()" :error-messages="form.errors.get('codigo')"
                        v-model="form.Codigo" label="Codigo Insumo">
                    </v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-text>
            <v-data-table :headers="headers" :items="items">
                <template v-slot:item.Estado="{ item }">
                    <!-- <v-chip small :color="item.EstadoColor" label outlined>{{ item.Estado }}</v-chip> -->
                    <v-progress-linear v-if="!isNull(item.Porcentaje)" v-model="item.Porcentaje"
                        :color="colorPorcentaje(item.Porcentaje)" height="20">
                        <template v-slot:default="{ value }">
                            <strong>{{ Math.ceil(value) }}%</strong>
                        </template>
                    </v-progress-linear>
                </template>
                <template v-slot:item.actions="{ item }">
                    <CDataActionsDial @click="triggerEvent($event, item)" hiddeEdit hiddeDelete>
                        <template #body.prepend>
                            <v-btn v-if="item.PuedeRegenerar" fab x-small color="warning" title="CONTINUAR PROCESO"
                                @click="triggerEvent('edit', item)">
                                <v-icon>mdi-reload-alert </v-icon>
                            </v-btn>
                        </template>
                    </CDataActionsDial>
                </template>
            </v-data-table>
        </v-card-text>
        <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)" withMov>
        </CModalFarmInsumo>
        <RegenerarShow ref="show" />
    </v-card>
</template>

<script>
import { mapState, mapActions } from "vuex";
import RegenerarShow from "./RegenerarShow.vue";
export default {
    components: {
        RegenerarShow,
    },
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
            { text: '', value: 'actions', width: '5px' },
        ],
    }),
    created() {
        this.getResources();
        this.getData();
        this.connectSocket();
    },
    beforeDestroy() {
        Echo.leave("farmacia");
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        connectSocket() {
            Echo.private("farmacia").listen(".regenerar", (e) => {
                this.echoAction(e);
            });
        },
        clearForm() {
            this.form.reset();
            this.getData();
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
        buildParams() {
            return {
                ...this.form.data(),
            };
        },
        async getData() {
            try {
                this.form.busy = true;
                let { data } = await axios.get(this.apiUrl, { params: this.buildParams() })
                this.items = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async continuarProceso(item) {
            try {
                this.form.busy = true;
                let { data } = await axios.get(this.apiUrl, { params: this.buildParams() })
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
        async findCodigo() {
            this.form.Insumo = null;
            let codigo = this.form.Codigo;
            if (!codigo) return;
            this.$refs.seleccionfarmref.filters.Codigo = codigo;
            await this.$refs.seleccionfarmref.getRecordsByFilter(true);
            await this.getData();
        },
        colorPorcentaje(porcentaje) {
            if (porcentaje >= 100) {
                return 'success';
            } else if (porcentaje >= 50) {
                return 'warning';
            } else {
                return 'error';
            }
        },
        echoAction({ registro, accion, total, actual, item = null }) {
            switch (accion) {
                case 'C':
                    registro.Estado = 'Procesando';
                    registro.EstadoColor = 'error';
                    registro.Porcentaje = (actual / total) * 100;
                    this.items.unshift(registro);
                    this.$toast2('warning', `Se inicio una regeneracion : ${actual}/${total}`);
                    break;
                case 'A':
                    var idx = this.items.findIndex((x) => x.id == registro.id);
                    if (idx >= 0) {
                        registro.Porcentaje = (actual / total) * 100;
                        registro.PuedeRegenerar = false;
                        this.items.splice(idx, 1, registro);
                    }
                    let msg = `${registro.Almacen} EN PROGRESO: ${actual}/${total}`;
                    msg += item ? ` (${item})` : '';
                    this.$toast2('warning', msg, { preventDuplicates: false });
                    break;
                case 'F':
                    var idx = this.items.findIndex((x) => x.id == registro.id);
                    if (idx >= 0) {
                        registro.Porcentaje = (actual / total) * 100;
                        registro.PuedeRegenerar = false;
                        this.items.splice(idx, 1, registro);
                        this.$toast2('success', `Se completo una regeneracion: ${actual}/${total}`);
                    }
                    break;
            }
        },
        triggerEvent(action, item) {
            switch (action) {
                case 'read':
                    this.$refs.show.openForm(item);
                    break;
                case 'edit':
                    this.$refs.show.openForm(item, action);
                    break;
            }
        }
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
