<template>
    <v-card>
        <v-card-subtitle>
            <CDataFilter v-model="form.SeeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" md="3">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field label="N° Cuenta" v-model="form.idCuenta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="9" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <!-- <v-col cols="3" md="2">
                        <v-btn fab small class="primary right" @click="getData()">
                            <v-icon>mdi-magnify</v-icon>
                        </v-btn>
                    </v-col> -->
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions :filters="form"
                @dblclick:row="ticket">
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label small>{{ item.Estado }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" :permissions="permissions">
                        <!-- <template #body.prepend>
                            <v-btn fab x-small color="success" title="TICKET" @click="ticket(item)">
                                <v-icon>mdi-file-document </v-icon>
                            </v-btn>
                        </template> -->
                    </CDataActionsDial>
                </template>
            </CDataTable>
            <CPrintTicket ref="PrintTicket" />
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        title: "OTROS RIESGOS QUIRÚRGICOS",
        icon: "mdi-medication-outline",
        permissions: "CqxRQOtros",
        apiUrl: "/cqx/rq/otro",
        form: new Form({
            SeeMore: true,
            hc: null,
            idCuenta: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        headers: [
            { text: 'N° Cuenta', value: 'IdCuenta', align: 'center' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'N° Archivo', value: 'NroHistoriaClinica', align: 'center' },
            { text: 'Especialidad QX', value: 'EspecialidadQX' },
            { text: 'Diagnóstico', value: 'Diagnostico' },
            { text: 'Procedimiento', value: 'Procedimiento' },
            { text: 'Tipo Riesgo', value: 'TipoRiesgo', align: 'center' },
            { text: 'Estado', value: 'Estado', align: 'center' },
            { text: 'Fecha', value: 'FechaCreacion', align: 'center' },
            { text: 'Acciones', value: 'actions', sortable: false, "width": "1rem", align: 'center' },
        ],
    }),
    computed: {
        ...mapState({
            financiamientos: state => state.farmacia.maestras.meta.financiamientos || [],
        }),
    },
    methods: {
        clearPaciente() {
            this.form.hc = null;
        },
        clearForm() {
            this.form.reset();
            this.getData();
        },
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        ticket(item) {
            let url = `${this.apiUrl}/${item.IdSeguimiento}/ticket`
            this.$refs.PrintTicket.open(url)
        },
        async onPrint(mode) {
            await this.$refs.PrintTicket.onPrint(mode)
        }
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
