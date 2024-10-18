<template>
    <v-card>
        <v-card-subtitle class="py-3">
            <CDataFilter class="pa-2" iconTag="mdi-text-box-check-outline" textTag="REPOSITORIO HC INFORMATIZADAS"
                @click:search="$refs.dataTable.getRecords()" @click:clean="clearFilter()" filter clearable>
                <template #body.append>
                    <v-col cols="6" sm="4" md="3">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="6" sm="4" md="3">
                        <v-text-field label="N° Cuenta" v-model="form.idCuenta" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>

                    <v-col cols="12" sm="4" md="3">
                        <v-autocomplete dense hide-details v-model="form.especialidadId" label="Servicio" outlined
                            :items="especialidades" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="6" sm="4" md="3">
                        <v-autocomplete dense hide-details v-model="form.servicioId" label="Consultorio" outlined
                            :items="servicios" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="6" sm="3" md="3">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="9" sm="3" md="3">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="3" sm="2" md="2" class="text-left">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text class="pa-0">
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
                    <v-btn small icon color="primary" title="Visualizar"
                        :to="{ name: `archivo.informatizado.index`, params: { id: item.IdAtencion } }"
                        style="text-decoration: none;">
                        <v-icon>mdi-arrow-right-bold-circle</v-icon>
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
            { text: 'N° Archivo', value: 'HC', align: 'center' },
            { text: 'Fecha Ingreso', value: 'FechaIngreso', align: 'center' },
            { text: 'N° Cuenta', value: 'Cuenta', align: 'center' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'Profesional de la Salud', value: 'MedicoIngreso' },
            { text: 'Consultorio', value: 'ServicioIngreso' },
            { text: 'Servicio', value: 'Especialidad' },
            { text: 'Fecha Egreso', value: 'FechaEgreso', align: 'center' },
            { text: 'Acciones', value: 'actions', sortable: false, "width": "5rem", align: 'center' },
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
