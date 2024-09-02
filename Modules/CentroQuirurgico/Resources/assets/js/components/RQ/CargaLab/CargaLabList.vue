<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter v-model="form.SeeMore" :iconTag="icon" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" clearable :crud="$can(permissions, 'A')" @click:create="$emit('click:crud')">
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>

            <v-data-table :headers="headers" :items="items" dense>
            </v-data-table>
            <!-- <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions :filters="form"
                @dblclick:row="ticket">
                <template #Estado="{ item }">
                    <v-chip :color="item.EstadoColor" label small>{{ item.Estado }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)" :permissions="permissions">
                    </CDataActionsDial>
                </template>
            </CDataTable> -->
            <CPrintTicket ref="PrintTicket" />
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        title: "GESTIÓN CARGA LABORATORIO",
        icon: "mdi-cogs",
        permissions: "CqxRQCargaLab",
        apiUrl: "/cqx/rq/otro",
        form: new Form({
            SeeMore: false,
        }),
        headers: [
            { text: 'N° Cuenta', value: 'IdCuenta' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'N° Archivo', value: 'NroHistoriaClinica' },
            { text: 'EspecialidadQX', value: 'EspecialidadQX' },
            { text: 'Diagnostico', value: 'Diagnostico' },
            { text: 'Procedimiento', value: 'Procedimiento' },
            { text: 'TipoRiesgo', value: 'TipoRiesgo' },
            { text: 'Estado', value: 'Estado' },
            { text: 'Fecha', value: 'FechaCreacion' },
            { text: '', value: 'actions', sortable: false, "width": "1rem" },
        ],
        items: [],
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
        async getData() {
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
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>
