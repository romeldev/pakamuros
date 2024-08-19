<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>

            <v-btn color="#107D42" dark small @click="print('excel')" :loading="form.busy"
                :disabled="items.length == 0">
                <v-icon left>mdi-microsoft-excel</v-icon>
                EXPORTAR EXCEL
            </v-btn>
            <v-btn color="error" small outlined @click="print('pdf')" :loading="form.busy"
                :disabled="items.length == 0">
                <VueIcon icon="mdi-file-pdf-box" left></VueIcon>
                EXPORTAR PDF
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-row dense class="pa-3">
                <v-col md="2">
                    <v-autocomplete label="Farmacia" :items="meta['almacenes']" v-model="form.almacenId"
                        :loading="form.busy" hide-details="auto" dense outlined
                        :error-messages="form.errors.get('almacenId')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="2">
                    <v-text-field label="Lote" v-model="form.lote" hide-details="auto" dense outlined clearable
                        :loading="form.busy" @keydown.enter="getData()">
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="2">
                    <v-text-field dense hide-details="auto" outlined append-icon="mdi-magnify" :hint="form.Insumo"
                        persistent-hint :loading="form.busy" @keydown.enter="findCodigo()"
                        @click:append="$refs.seleccionfarmref.openModal()" :error-messages="form.errors.get('codigo')"
                        v-model="form.codigo" label="Codigo Insumo">
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="2">
                    <v-text-field label="Dias Vigencia" v-model="form.TiempoVigencia" hide-details="auto" dense outlined
                        clearable :loading="form.busy" @keydown.enter="getData()">
                    </v-text-field>
                </v-col>
            </v-row>
            <v-data-table :headers="headers" :items="items" :options="dataOptions" dense>
                <template v-slot:item.FechaVencimiento="{ item }">
                    {{ $moment(item.FechaVencimiento, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY") }}
                </template>
            </v-data-table>
        </v-card-text>
        <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)">
        </CModalFarmInsumo>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        apiUrl: "/farmacia/reportes/producto-vencido",
        title: "PRODUCTOS VENCIDOS",
        icon: "mdi-swap-vertical",
        items: [],
        dataOptions: { itemsPerPage: -1 },
        form: new Form({
            almacenId: null,
            lote: null,
            codigo: null,
            Insumo: null,
            TiempoVigencia: 15,
        }),
        meta: [],
        headers: [
            { text: 'Almacen', value: 'Almacen' },
            { text: 'Codigo', value: 'Codigo' },
            { text: 'Producto', value: 'Producto' },
            { text: 'Reg.Sanitario', value: 'RegistroSanitario' },
            { text: 'TipoSalida', value: 'TipoSalida' },
            { text: 'Lote', value: 'Lote' },
            { text: 'Cantidad', value: 'Cantidad' },
            { text: 'Precio', value: 'Precio' },
            { text: 'Total', value: 'Total' },
            { text: 'DiasVigente', value: 'TiempoVigencia' },
            { text: 'F.Venc.', value: 'FechaVencimiento' },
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
        this.getData();
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.getData();
        },
        async getData(reset = true) {
            // if (!this.validateForm()) return;
            try {
                this.form.busy = true;
                let { data } = await axios.get(`${this.apiUrl}`, { params: this.form.data() });
                this.items = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async getResources() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('getListKardex');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        print(formato) {
            // if (!this.validateForm()) return;
            let params = QueryString.stringify(this.form.data());
            let url = `${this.apiUrl}/export/${formato}?${params}`;
            window.open(url, '_blank');
        },
        selectedInsumo(item) {
            this.form.codigo = item.Codigo;
            this.form.Insumo = item.Nombre;
        },
        validateForm() {
            let valid = true;
            this.form.errors.clear();
            if (this.isNull(this.form.almacenId, true)) {
                this.form.errors.set('almacenId', 'Seleccione una farmacia');
                valid = false;
            }
            if (this.isNull(this.form.codigo, true)) {
                this.form.errors.set('codigo', 'Seleccione un insumo');
                valid = false;
            }
            if (this.isNull(this.form.fechaInicio, true)) {
                this.form.errors.set('fechaInicio', 'Seleccione una fecha de inicio');
                valid = false;
            }
            if (this.isNull(this.form.fechaFin, true)) {
                this.form.errors.set('fechaFin', 'Seleccione una fecha de fin');
                valid = false;
            }
            if (this.form.fechaInicio > this.form.fechaFin) {
                this.form.errors.set('fechaInicio', 'La fecha de inicio no puede ser mayor a la fecha de fin');
                valid = false;
            }
            return valid;
        },

        async findCodigo() {
            this.form.Insumo = null;
            let codigo = this.form.codigo;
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
