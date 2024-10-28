<template>
    <v-card elevation="0" :max-width="maxWidth" :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card-title>
            Buscar N° de Orden Médica
            <v-spacer></v-spacer>
            <v-fab-transition>
                <v-btn dark fab x-small color="error" tabindex="-1" @click="closeEvent()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-fab-transition>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-3">
            <v-row dense>
                <v-col cols="12" md="4">
                    <PacienteField v-model="form.hc" @keydown:enter="getRecords()" @change="getRecords()">
                    </PacienteField>
                </v-col>
                <v-col cols="12" md="4">
                    <v-text-field label="N° Cuenta" v-mask="'############'" hide-details="auto" dense outlined clearable
                        v-model="form.IdCuenta" @keydown.enter="getRecords()" @change="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="12" md="4">
                    <v-autocomplete :items="medicos" label="Profesional de la Salud" hide-details="auto" dense outlined clearable
                        v-model="form.IdMedico" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" md="4">
                    <v-autocomplete :items="servicios" label="Consultorio" hide-details="auto" dense outlined clearable
                        v-model="form.IdServicio" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" md="4">
                    <v-text-field label="Fecha Inicial" type="date" v-model="form.FechaInicio" hide-details dense outlined
                        clearable @change="getRecords()" @keydown.enter="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="6" md="4">
                    <v-text-field label="Fecha Final" type="date" v-model="form.FechaFin" hide-details dense outlined
                        clearable @change="getRecords()" @keydown.enter="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="6" md="3">
                    <v-checkbox v-model="form.Vigente" label="Vigente" class="fix-check-lbl"
                        @change="getRecords()"></v-checkbox>
                </v-col>
                <v-col cols="6" md="4">
                    <v-autocomplete :items="tiposFinanciamiento" label="Tipo Financiamiento" hide-details="auto" dense outlined
                        clearable v-model="form.IdFTipoF" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="10" md="3">
                    <v-autocomplete :items="recetaEstados" label="Estado" hide-details="auto" dense outlined clearable
                        v-model="form.IdEstado" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                            <v-btn class="primary" fab small @click="getRecords()"><v-icon>mdi-magnify</v-icon></v-btn>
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
            { text: "N° Receta", value: "IdReceta", align: 'center' },
            { text: "N° Cuenta", value: "IdCuenta", align: 'center' },
            { text: "F. Emisión", value: "Fecha", align: 'center' },
            { text: "F. Finac.", value: "FuenteFinanciamiento", align: 'center' },
            { text: "Paciente", value: "Paciente" },
            { text: "Medico", value: "IdMedico", align: 'center' },
            { text: "Servicio", value: "Servicio", align: 'center' },
            { text: "Estado", value: "Estado", align: 'center' },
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
