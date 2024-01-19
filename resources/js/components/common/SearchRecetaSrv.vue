<template>
    <v-card elevation="0" :max-width="maxWidth">
        <v-card-text>
            <v-row dense>
                <v-col cols="6" md="3">
                    <PacienteField v-model="form.hc" @keydown:enter="getRecords()" @change="getRecords()">
                    </PacienteField>
                </v-col>
                <v-col cols="6" md="3">
                    <v-text-field label="#CUENTA" v-mask="'############'" hide-details="auto" dense outlined clearable
                        v-model="form.IdCuenta" @keydown.enter="getRecords()" @change="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="6" md="3">
                    <v-autocomplete :items="medicos" label="MEDICO" hide-details="auto" dense outlined clearable
                        v-model="form.IdMedico" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" md="3">
                    <v-autocomplete :items="servicios" label="SERVICIO" hide-details="auto" dense outlined clearable
                        v-model="form.IdServicio" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" md="3">
                    <v-text-field label="FECHA INICIAL" type="date" v-model="form.FechaInicio" hide-details dense outlined
                        clearable @change="getRecords()" @keydown.enter="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="6" md="3">
                    <v-text-field label="FECHA FINAL" type="date" v-model="form.FechaFin" hide-details dense outlined
                        clearable @change="getRecords()" @keydown.enter="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="6" md="3">
                    <v-checkbox v-model="form.Vigente" label="Vigente" class="fix-check-lbl"
                        @change="getRecords()"></v-checkbox>
                </v-col>
                <v-col cols="6" md="3">
                    <v-autocomplete :items="tiposFinanciamiento" label="Tipo Financ." hide-details="auto" dense outlined
                        clearable v-model="form.IdFTipoF" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" md="3">
                    <v-autocomplete :items="recetaEstados" label="Estado" hide-details="auto" dense outlined clearable
                        v-model="form.IdEstado" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :perPage="4"
                        @dblclick:row="selected($event)">
                        <template #Fecha="{ item }">
                            {{ $moment(item.Fecha).format('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template #Estado="{ item }">
                            <v-chip :color="item.EstadoColor" label outlined small>
                                <v-icon left :color="item.Vigente ? 'success' : 'error'"
                                    :title="item.Vigente ? 'Vigente' : 'Vencido'">
                                    {{ item.Vigente ? 'mdi-check-circle' : 'mdi-alert-octagram' }}
                                </v-icon>
                                {{ item.Estado }}
                            </v-chip>
                        </template>
                        <template #FuenteFinanciamiento="{ item }">
                            {{ item.Atencion?.FuenteFinanciamiento }}
                        </template>
                        <template #Paciente="{ item }">
                            {{ item.Atencion?.Paciente }}
                        </template>
                        <template #IdMedico="{ item }">
                            {{ searchMedico(item.IdMedico) }}
                        </template>
                        <template #actions="{ item }">
                            <v-btn @click="selected(item)" x-small icon outlined color="primary">
                                <v-icon>mdi-plus-circle-outline</v-icon>
                            </v-btn>
                        </template>
                    </CDataTable>
                </v-col>
            </v-row>
            <v-fab-transition>
                <v-btn color="error" fab small dark top right absolute tabindex="-1"
                    style="margin-top: 20px; margin-right: -10px" @click="closeEvent()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-fab-transition>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';
import moment from 'moment';
export default {
    components: {},
    props: {
        maxWidth: { type: String, default: "70rem" },
        apiUrl: { type: String, default: "/common" },
        returnObject: { type: Boolean, default: false },
        onlyVigente: { type: Boolean, default: false },
        puntoCarga: { type: [String, Number, Array], default: () => [] },
    },
    data: () => ({
        loading: false,
        form: new Form({
            hc: null,
            service: "getRecetaSrv",
            IdMedico: null,
            IdServicio: null,
            IdCuenta: null,
            IdEstado: 1,
            IdFTipoF: null,
            FechaInicio: moment().startOf("month").format("YYYY-MM-DD"),
            FechaFin: moment().format("YYYY-MM-DD"),
            Vigente: null,
            PuntosCarga: [],
        }),
        headers: [
            { text: "#Receta", value: "IdReceta" },
            { text: "#Cuenta", value: "IdCuenta" },
            { text: "F.Emisión", value: "Fecha" },
            { text: "F.F", value: "FuenteFinanciamiento" },
            { text: "Paciente", value: "Paciente" },
            { text: "Medico", value: "IdMedico" },
            { text: "Servicio", value: "Servicio" },
            { text: "Estado", value: "Estado" },
            // { text: "", value: "actions", sortable: false, width: "2rem" },
        ],
    }),
    computed: {
        ...mapState({
            "medicos": state => state.repo.maestras.medicos,
            "servicios": state => state.repo.maestras.servicios,
            "tiposFinanciamiento": state => state.repo.maestras.tiposFinanciamiento,
            "recetaEstados": state => state.farmacia.maestras.meta.recetaEstados || [],
        }),
        puntoCargaCmp(){
            return this.puntoCarga instanceof Array ? this.puntoCarga : [this.puntoCarga];
        }
    },
    created() {
        this.form.PuntosCarga = this.puntoCargaCmp;
    },
    methods: {
        closeEvent() {
            this.clear();
            this.$emit("click:close");
        },
        searchMedico(IdMedico) {
            return this.medicos.find(x => x.IdMedico == IdMedico)?.text || "";
        },
        clear() {
            this.form.reset();
            this.form.clear();
            this.$refs.dataTable.clear();
            this.form.PuntosCarga = this.puntoCargaCmp;
        },
        selected(data) {
            // if (this.onlyVigente && !data.Vigente) {
            //     this.$toast2('warning', `Esta receta tiene fecha de vigencia ${this.$moment(data.FechaVigencia, 'YYYY-MM-DD HH:mm').format('DD-MM-YYYY')}`)
            //     return
            // }
            if (this.returnObject) {
                this.$emit("selected", data);
            } else {
                this.$emit("selected", data.IdReceta);
            }
            this.clear();
        },
        getRecords() {
            this.$refs.dataTable.getRecords();
        },
    },
};
</script>

<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
