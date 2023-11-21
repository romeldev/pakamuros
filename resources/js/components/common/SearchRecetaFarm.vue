<template>
    <v-card elevation="0" :max-width="maxWidth">
        <v-card-text>
            <v-row dense>
                <v-col cols="6" md="3">
                    <PacienteField v-model="form.hc" @keydown:enter="getRecords()" @change="getRecords()">
                    </PacienteField>
                </v-col>
                <v-col cols="6" md="3">
                    <v-text-field label="#CUENTA" v-mask="'############'" hide-details="auto" dense outlined
                        v-model="form.IdCuentaAtencion" @keydown.enter="getRecords()" @change="getRecords()">
                    </v-text-field>
                </v-col>
                <v-col cols="6" md="3">
                    <v-autocomplete :items="medicos" label="MEDICO" hide-details="auto" dense outlined
                        v-model="form.medicoId" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" md="3">
                    <v-autocomplete :items="servicios" label="SERVICIO" hide-details="auto" dense outlined
                        v-model="form.servicioId" @change="getRecords()">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" :perPage="4"
                        @click:row="selected($event)">
                        <template #Fecha="{ item }">
                            {{ $moment(item.Fecha).format('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template #Estado="{ item }">
                            <v-chip :color="item.EstadoColor" label outlined small>{{ item.Estado }}</v-chip>
                        </template>
                        <template #FuenteFinanciamiento="{ item }">
                            {{ item.Atencion?.FuenteFinanciamiento }}
                        </template>
                        <template #Paciente="{ item }">
                            {{ item.Atencion?.Paciente }}
                        </template>
                        <template #IdMedico="{ item }">
                            <v-select class="rm-inputline" v-model="item.IdMedico" dense
                                hide-details readonly type="number" :items="medicos"></v-select>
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
export default {
    components: {},
    props: {
        maxWidth: { type: String, default: "70rem" },
        apiUrl: { type: String, default: "/common" },
        returnObject: { type: Boolean, default: false },
    },
    data: () => ({
        loading: false,
        form: new Form({
            hc: null,
            doc: null,
            service: "getRecetaFarm",
            hideFutures: true,
            medicoId: null,
            servicioId: null,
            IdCuentaAtencion: null,
        }),
        headers: [
            {
                text: "#Cuenta",
                align: "start",
                sortable: false,
                value: "IdCuenta",
            },
            { text: "F.Ingreso", value: "Fecha" },
            { text: "F.F", value: "FuenteFinanciamiento" },
            { text: "Estado", value: "Estado" },
            { text: "Servicio", value: "IdServicio" },
            { text: "Medico", value: "IdMedico" },
            { text: "Paciente", value: "Paciente" },
            { text: "", value: "actions", sortable: false, width: "2rem" },
        ],
    }),
    computed: {
        ...mapState({
            "medicos": state => state.repo.maestras.medicos,
            "servicios": state => state.repo.maestras.servicios,
        })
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
        },
        selected(data) {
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

<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>
