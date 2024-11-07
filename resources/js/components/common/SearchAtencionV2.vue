<template>
    <v-card elevation="0" :max-width="maxWidth" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card-title>
            <v-icon left >mdi-account-search</v-icon>
            Buscar Atención
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="closeEvent()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-1" style="max-height: 60vh; overflow-y: auto;">
            <v-row dense>
                <v-col cols="12" sm="12" md="8">
                    <v-row dense>
                        <v-col cols="4">
                            <v-select :items="searchOpts" v-model="tipoFiltro" dense hide-details outlined single-line>
                            </v-select>
                        </v-col>
                        <v-col cols="8">
                            <v-text-field label="Buscar filtro" v-mask="mask" hide-details="auto" dense outlined
                                v-model="valorFiltro" @keydown.enter="getRecords()" @change="getRecords()" clearable>
                            </v-text-field>
                        </v-col>
                    </v-row>
                    <!-- <PacienteField v-model="form.hc" @keydown:enter="getRecords()" @change="getRecords()">
                    </PacienteField> -->
                </v-col>
                <v-col cols="12" sm="5" md="4">
                    <v-autocomplete :items="medicos" label="Profesional de la Salud" hide-details="auto" dense outlined clearable
                        v-model="form.medicoId" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="10" sm="5" md="6">
                    <v-autocomplete :items="servicios" label="Consultorio" hide-details="auto" dense outlined clearable
                        v-model="form.servicioId" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn class="primary" fab small @click="getRecords()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :perPage="6"
                        @dblclick:row="selected($event)">
                        <template #FechaHoraIngreso="{ item }">
                            {{ $moment(item.FechaHoraIngreso).format('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template #EstadoCuenta="{ item }">
                            <v-chip :color="item.EstadoCuentaColor" label outlined small>{{ item.EstadoCuenta }}</v-chip>
                        </template>

                        <template #Paciente="{ item }">
                            {{ item.Paciente?.ApellidosNombres | capitalize }}
                        </template>

                        <template slot="ServicioIngreso" slot-scope="{ item }">
                            {{ item.ServicioIngreso | capitalize}}
                        </template>

                        <template slot="MedicoIngreso" slot-scope="{ item }">
                            {{ item.MedicoIngreso | capitalize}}
                        </template>

                        <template #NroHistoriaClinica="{ item }">
                            {{ item.Paciente?.NroHistoriaClinica }}
                        </template>

                        <template #NroDocumento="{ item }">
                            {{ item.Paciente?.NroDocumento }}
                        </template>

                        <template #actions="{ item }">
                            <v-btn @click="selected(item)" color="primary" dark fab x-small
                                :disabled="disableSelectFunction ? disableSelectFunction(item) : false">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </CDataTable>
                </v-col>
            </v-row>
            <!-- <v-fab-transition>
                <v-btn color="error" fab x-small top right absolute tabindex="-1"
                    style="margin-top: 20px; margin-right: -10px" @click="closeEvent()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-fab-transition> -->
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';
export default {
    components: {},
    props: {
        maxWidth: { type: String, default: "70rem" },
        apiUrl: { type: String, default: "/common" },
        disableSelectFunction: { default: null },
        returnObject: { type: Boolean, default: false },
    },
    data: () => ({
        loading: false,
        tipoFiltro: 'doc',
        valorFiltro: null,
        form: new Form({
            hc: null,
            doc: null,
            apellidos: null,
            service: "getAtencionesV2",
            hideFutures: true,
            medicoId: null,
            servicioId: null,
            IdCuentaAtencion: null,
        }),
        headers: [
            {
                text: "N° Cuenta",
                align: "center",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            { text: "Fecha Ingreso", value: "FechaHoraIngreso", align: 'center' },
            { text: "Tipo Financiamiento", value: "FuenteFinanciamiento", align: 'center' },
            { text: "Estado", value: "EstadoCuenta", align: 'center' },
            { text: "Consultorio", value: "ServicioIngreso", align: 'center' },
            { text: "Profesional de la Salud", value: "MedicoIngreso" },
            { text: "Paciente", value: "Paciente" },
            { text: "N° Archivo", value: "NroHistoriaClinica", align: 'center' },
            { text: "N° Documento", value: "NroDocumento", align: 'center' },
            { text: "Acciones", value: "actions", sortable: false, width: "2rem", align: 'center' },
        ],
        searchOpts: [
            { text: "N° Documento", value: "doc" },
            { text: "N° Archivo", value: "hc" },
            { text: "Cuenta", value: "cuenta" },
            { text: "Apellidos", value: "apellidos" },
        ]
    }),
    computed: {
        ...mapState({
            "medicos": state => state.repo.maestras.medicos,
            "servicios": state => state.repo.maestras.servicios,
        }),
        mask() {
            return this.tipoFiltro == 'apellidos' ? null : '############';
        }
    },
    watch: {
        tipoFiltro(val) {
            this.valorFiltro = null;
        },
        valorFiltro(val) {
            this.form.hc = null;
            this.form.doc = null;
            this.form.IdCuentaAtencion = null;
            this.form.apellidos = null;
            switch (this.tipoFiltro) {
                case "doc":
                    this.form.doc = val;
                    break;
                case "hc":
                    this.form.hc = val;
                    break;
                case "cuenta":
                    this.form.IdCuentaAtencion = val;
                    break;
                case "apellidos":
                    this.form.apellidos = val;
                    break;
            }
        }
    },
    methods: {
        closeEvent() {
            this.clear();
            this.$emit("click:close");
        },
        clear() {
            this.form.reset();
            this.form.clear();
            this.$refs.dataTable.clear();
            this.tipoFiltro = 'doc';
            this.valorFiltro = null;
        },
        selected(data) {
            if (this.disableSelectFunction && this.disableSelectFunction(data)) return;
            if (this.returnObject) {
                this.$emit("selected", data);
            } else {
                this.$emit("selected", data.IdCuentaAtencion);
            }
            this.clear();
        },
        getRecords() {
            this.$refs.dataTable.getRecords();
        },
    },
};
</script>
