<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter iconTag="mdi-text-box-check-outline" textTag="REPOSITORIO HC INFORMATIZADAS"
                @click:search="$refs.dataTable.getRecords()" @click:clean="clearFilter()" filter clearable>
                <template #body.append>
                    <v-col md="2">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N° Cuenta" v-model="form.idCuenta" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details v-model="form.medicoId" label="Médico" outlined :items="medicos"
                            item-value="IdMedico" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details v-model="form.especialidadId" label="Especialidad" outlined
                            :items="especialidades" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details v-model="form.servicioId" label="Servicio" outlined
                            :items="servicios" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch saveQuery :filters="form">

                <template slot="FechaIngreso" slot-scope="{ item }">
                    {{ item.FechaIngreso}} {{ item.HoraIngreso}}
                </template>

                <template slot="FechaEgreso" slot-scope="{ item }">
                    {{ item.FechaEgreso}} {{ item.HoraEgreso}}
                </template>

                <template slot="Paciente" slot-scope="{ item }">
                    {{ item.Paciente | capitalize}}
                </template>

                <template slot="MedicoIngreso" slot-scope="{ item }">
                    {{ item.MedicoIngreso | capitalize}}
                </template>

                <template slot="Especialidad" slot-scope="{ item }">
                    {{ item.Especialidad | capitalize}}
                </template>

                <template #actions="{ item }">
                    <!-- <CDataActions @click="$emit('click:crud', $event, item)"></CDataActions> -->
                    <v-btn fab x-small outlined color="success" title="Visualizar"
                        :to="{ name: `archivo.informatizado.index`, params: { id: item.IdAtencion } }">
                        <v-icon x-small color="success"> mdi-eye </v-icon>
                    </v-btn>
                </template>
            </CDataTable>
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState } from "vuex";
export default {
    props: {
        apiUrl: {
            type: String,
            default: "/archivoclinico/repositorio/informatizado",
        },
    },
    data: () => ({
        showModal: true,
        form: new Form({
            hc: null,
            idCuenta: null,
            medicoId: null,
            especialidadId: null,
            servicioId: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        headers: [
            { text: 'N° Archivo', value: 'HC' },
            { text: 'Fecha Ingreso', value: 'FechaIngreso' },
            { text: 'N° Cuenta', value: 'Cuenta' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'Medico Ingreso', value: 'MedicoIngreso' },
            { text: 'Servicio Ingreso', value: 'ServicioIngreso' },
            { text: 'Especialidad', value: 'Especialidad' },
            { text: 'Fecha Egreso', value: 'FechaEgreso' },
            { text: '', value: 'actions', sortable: false, "width": "5rem" },
        ],
    }),
    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            especialidades: state => state.repo.maestras.especialidades,
            servicios: state => state.repo.maestras.servicios,
        }),
    },
    created() {
        let temp = this.loadQueryFilter(this.form);
        this.form = temp
    },
    methods: {
        clearPaciente() {
            this.form.hc = null;
        },
        clearFilter() {
            this.form.reset();
            this.getData();
        },
        handlePaciente(data) {
            this.form.hc = data.NroHistoriaClinica;
        },
        getData() {
            this.$refs.dataTable.getRecords();
        },
    },
};
</script>
