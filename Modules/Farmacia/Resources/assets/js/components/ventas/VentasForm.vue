<template>
    <CDataForm dialogWidth="40rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit" fullscreen>
        <template v-slot:body>
            <v-row dense>
                <v-col cols="3">
                    <v-text-field label="DOCUMENTO" hide-details="auto" dense outlined v-model="form.DocumentoNumero"
                        :error-messages="form.errors.get('DocumentoNumero')">
                    </v-text-field>
                </v-col>
                <v-col cols="3">
                    <v-select label="TIPO DOC" hide-details="auto" dense outlined readonly v-model="form.DocumentoIdtipo" :items="tiposDocumento"
                        :error-messages="form.errors.get('DocumentoTipo')">
                    </v-select>
                </v-col>
                <v-col cols="3">
                    <v-text-field label="N°PREVENTA" hide-details="auto" dense outlined v-model="form.IdPreVenta"
                        :error-messages="form.errors.get('IdPreVenta')">
                    </v-text-field>
                </v-col>
                <v-col cols="3">
                    <v-text-field label="F.REGISTRO" type="datetime-local" hide-details="auto" dense outlined
                        v-model="form.FechaCreacion" :error-messages="form.errors.get('FechaCreacion')">
                    </v-text-field>
                </v-col>
                <v-col cols="3">
                    <v-select label="TIPO VENTA" hide-details="auto" dense outlined v-model="form.TipoVenta"
                        :items="tiposVenta" :error-messages="form.errors.get('TipoVenta')">
                    </v-select>
                </v-col>
                <v-col cols="3">
                    <v-autocomplete label="FARMACIA" hide-details="auto" dense outlined v-model="form.IdAlmacenOrigen"
                        :items="almacenes" :error-messages="form.errors.get('IdAlmacenOrigen')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="3">
                    <v-text-field label="ESTADO" hide-details="auto" dense outlined v-model="form.Estado"
                        :error-messages="form.errors.get('Estado')">
                    </v-text-field>
                </v-col>
                <v-col cols="3">
                    <v-autocomplete label="TIPO RECETA" hide-details="auto" dense outlined v-model="form.IdTipoReceta"
                        :items="tiposRecetas" :error-messages="form.errors.get('IdTipoReceta')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="3">
                    <!-- <PacienteField v-model="form.IdCuentaAtencion"></PacienteField> -->
                    <AtencionField v-model="form.IdCuentaAtencion"></AtencionField>
                    <!-- <SearchNroCuenta :error="form.errors.has('IdCuentaAtencion')" :errorMessages="form.errors.get('IdCuentaAtencion')"
                        ref="nroCuentaRef">
                    </SearchNroCuenta> -->
                </v-col>
                <!-- <v-col cols="12">
                    <v-select :items="meta['digitos']" dense hide-details="auto" label="Digitos" v-model="form.digitos_id"
                        :error-messages="form.errors.get('digitos_id')" :clearable="!readonly" :readonly="readonly" outlined
                        multiple>
                        <template #selection="{ item }">
                            <v-chip v-if="item !== null" :style="`background-color:${item.color}`" small>
                                <div style="background-color:white; border-radius: 10px;">
                                    <strong class="px-1">{{ item.text }}</strong>
                                </div>
                            </v-chip>
                        </template>
                        <template #item="{ item }">
                            <v-list-item-content>
                                <v-list-item-title :style="`background-color:${item.color}`">
                                    <input type="checkbox" :value="item.value" v-model="form.digitos_id"
                                        style="height: 1rem!important; width: 1rem!important;">
                                    <v-chip small>
                                        <strong>{{ item.text }}</strong>
                                    </v-chip>
                                </v-list-item-title>
                            </v-list-item-content>
                        </template>
                    </v-select>
                </v-col> -->
                <!-- <v-col cols="12">
                    <CSlimDataTable :items="servicios_id" :respHeaders="respHeaders" @removed="rmSrv">
                        <template slot="text" slot-scope="{ item }">
                            <v-autocomplete hide-details dense :items="servicios" :value="item" readonly append-icon=""
                                class="rm-inputline"></v-autocomplete>
                        </template>
                    </CSlimDataTable>
                </v-col> -->
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions, mapState } from "vuex";
export default {
    data: () => ({
        title: "VENTAS",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/venta",
        srv_id: null,
        meta: [],
        form: new Form({
            MovNumero: null,
            MovTipo: null,
            TipoVenta: null,
            IdPreVenta: null,
            IdTipoFinanciamiento: null,
            IdPrescriptor: null,
            IdTipoReceta: null,
            IdDiagnostico: null,
            IdCuentaAtencion: null,
            IdServicioPaciente: null,
            IdFuenteFinanciamiento: null,
            IdPaciente: null,
            FechaHoraPrescribe: null,
            IdPaquete: null,
            IdReceta: null,
            /*FarmMovimiento*/
            DocumentoNumero: null,
            DocumentoIdtipo: null,
            FechaCreacion: null,
            IdAlmacenOrigen: null,
            Estado: null,

        }),
        respHeaders: [
            { text: "Servicio", value: "text" },
            { text: "", value: "actions", sortable: false, "width": "3rem" }
        ],
    }),
    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            almacenes: state => state.farmacia.maestras.meta.almacenes || [],
            tiposRecetas: state => state.farmacia.maestras.meta.tiposRecetas || [],
            tiposVenta: state => state.farmacia.maestras.meta.tiposVenta || [],
            tiposDocumento: state => state.farmacia.maestras.meta.tiposDocumento || [],
        }),
    },
    mounted() {
        // this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "archivo/config/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        openForm(action = 'create', data) {
            console.log(action, data);
            this.action = action;
            this.dialog = true;
            if (data) {
                this.form.fill(data);
                // this.find(data.id);
            }
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
        },
        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?")) return;
                let { data } = await this.form.req(this.apiUrl, this.action);
                this.$emit("event:success", data);
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            } catch (error) {
                this.$toast('error', error);
            }
        },
        async getResources() {
            let { data } = await this.fetchCommon('getCRUDArchivero');
            this.meta = data;
        },
        async find(id) {
            let { data } = await this.form.get(`${this.apiUrl}/${id}`);
            this.form.fill(data);
        },

    },
}
</script>
<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>
