<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter iconTag="mdi-clipboard-text-clock-outline" textTag="CITAS ASIGNADAS"
                @click:search="$refs.dataTable.getRecords()" filter crud>
                <template #crud>
                        <v-spacer></v-spacer>
                        <v-col cols="auto">
                            <v-btn color="success" small @click="$emit('click:crud')" :loading="form.busy">
                                <v-icon left small>mdi-calendar-refresh</v-icon>
                                Regenerar Citas
                            </v-btn>
                            <v-btn v-if="!haveGestion" color="primary" small  @click="abrir_gestion"
                                :loading="form.busy">
                                <!-- <v-icon>mdi-plus</v-icon> -->
                                + Aperturar Citas
                            </v-btn>
                            <v-btn v-else color="error" small  @click="cerrar_gestion" :loading="form.busy">
                                <!-- <v-icon>mdi-minus</v-icon> -->
                                - Cerrar Citas
                            </v-btn>
                        </v-col>
                </template>
                <template #body.append>
                        <v-col cols="6" sm="6" md="3">
                            <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                            </PacienteField>
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-select dense hide-details="auto" clearable label="Estado" v-model="form.estado_id" outlined
                                :items="meta['estados']">
                            </v-select>
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-autocomplete dense hide-details="auto" clearable label="Consultorio" v-model="form.servicio_id"
                                outlined :items="servicios">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="6" sm="6" md="3">
                            <v-select dense hide-details="auto" clearable label="Archivador" v-model="form.empleado_id"
                                outlined :items="meta['archiveros']">
                            </v-select>
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-select :items="meta['digitos']" dense hide-details="auto" label="Digitos"
                                v-model="form.digitos_id" clearable outlined multiple>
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
                        </v-col>
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense hide-details="auto" clearable type="date" label="Fecha Cita"
                                v-model="form.fecha_cita" outlined>
                            </v-text-field>
                        </v-col>
                        <v-col cols="10" sm="10" md="3">
                            <v-select dense hide-details="auto" clearable label="Turno" v-model="form.turno" outlined
                                :items="meta['turnos']">
                            </v-select>
                        </v-col>

                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" :filters="form" sortBy="fecha_cita"
                sort-desc>

                <template slot="ubicacion" slot-scope="{ item }">
                    {{ item.ubicacion | capitalize}}
                </template>

                <template slot="servicio" slot-scope="{ item }">
                    {{ item.servicio | capitalize}}
                </template>

                <template slot="paciente" slot-scope="{ item }">
                    {{ item.paciente | capitalize}}
                </template>

                <template slot="fecha_cita" slot-scope="{ item }">
                    {{ $moment(item.fecha_cita, "YYYY-MM-DD HH:mm").format('DD/MM/YYYY HH:mm') }}
                </template>

                <template slot="updated_at" slot-scope="{ item }">
                    {{ $moment(item.updated_at).format('DD/MM/YYYY HH:mm') }}
                </template>

                <template #estado_busqueda="{ item }">
                    <v-chip x-small :color="item.estado_color">{{ item.estado_busqueda }}</v-chip>
                </template>
                <template #actions="{ item }">
                    <v-menu bottom offset-y v-if="haveGestion">
                        <template v-slot:activator="{ on, attrs }">
                            <!-- <v-btn class="ma-0" v-bind="attrs" v-on="on" color="primary" x-small :loading="form.busy">
                                ACCIONES
                                <v-icon right>
                                    mdi-arrow-down-drop-circle-outline
                                </v-icon></v-btn> -->
                                <v-btn icon small :loading="form.busy"
                                    v-bind="attrs"
                                    v-on="on"
                                >
                                    <v-icon small>mdi-cog</v-icon>
                                </v-btn>
                        </template>
                        <v-list dense>
                            <template v-for="(row, index) in meta['estados']">
                                <v-list-item @click="update(item, row.value)" :key="index"
                                    v-if="item.estado_busqueda_id !== row.value">
                                    <v-list-item-title>
                                        <v-icon left x-small :color="row.color"> mdi-alert-decagram </v-icon>
                                        {{ row.text }}
                                    </v-list-item-title>
                                </v-list-item>
                            </template>
                        </v-list>
                    </v-menu>
                </template>
            </CDataTable>
            <CitaAsignadaMotivoSelect ref="motivoForm"></CitaAsignadaMotivoSelect>
        </v-card-text>
    </v-card>
</template>

<script>
import CitaAsignadaMotivoSelect from "./CitaAsignadaMotivoSelect";
import { mapActions, mapState } from "vuex";
export default {
    components: {
        CitaAsignadaMotivoSelect,
    },
    props: {
        apiUrl: {
            type: String,
            default: "/archivoclinico/cita-asignada",
        },
    },
    data: () => ({
        meta: [],
        form: new Form({
            digitos_id: [],
            gestion_id: null,
            fecha_cita: Moment().format("YYYY-MM-DD"),
            hc: null,
            estado_id: null,
            empleado_id: null,
            servicio_id: null,
            turno: null,
        }),
        headers: [
            { text: 'Ubicación', value: 'ubicacion', 'sortable': true },
            { text: 'N° Cuenta', value: 'atencion_cuenta_id', 'sortable': true, align: 'center' },
            { text: 'N° Archivo', value: 'hc', 'sortable': true, align: 'center' },
            { text: 'Dígito', value: 'digito_hc', 'sortable': true, align: 'center' },
            { text: 'Consultorio', value: 'servicio', 'sortable': true, align: 'center' },
            { text: 'Paciente', value: 'paciente', 'sortable': true },
            { text: 'Archivador', value: 'empleado', 'sortable': true },
            { text: 'Fecha Cita', value: 'fecha_cita', 'sortable': true, align: 'center' },
            { text: 'Obs.', value: 'motivoHcNoUbicada', 'sortable': true, align: 'center' },
            { text: 'Estado', value: 'estado_busqueda', 'sortable': true, align: 'center' },
            { text: 'Fecha Actualización', value: 'updated_at', align: 'center' },
            { text: 'Acciones', value: 'actions', sortable: false, align: 'center' },
        ],
    }),
    computed: {
        ...mapState({
            "servicios": (state) => state.repo.maestras.servicios,
        }),
        haveGestion() {
            return this.form.gestion_id !== null;
        },
    },
    async created() {
        this.form.busy = true;
        // await this.fetchDigitosAsignados();
        await this.getMetas();
        // await this.fetchGestionArchivos();
        this.getRecords();
        this.form.busy = false;
        this.connectSocket();
    },
    beforeDestroy() {
        Echo.leave("archivoclinico");
    },
    methods: {
        ...mapActions({
            fetchCommon: "archivo/config/FETCH_TO_COMMON",
        }),
        getRecords() {
            this.$refs.dataTable.getRecords();
        },
        handlePaciente(data) {
            this.form.hc = data.NroHistoriaClinica;
        },
        handlerChangeCuenta(data) {
            this.form.hc = data.NroHistoriaClinica;
        },
        clearPaciente() {
            this.form.hc = null;
        },
        async getMetas() {
            let { data } = await this.fetchCommon('getMetaCitaAsignadaList');
            this.form.digitos_id = data.digitos_asignados || [];
            this.form.gestion_id = data.gestion?.id || null;
            delete (data.digitos_asignados);
            delete (data.gestion);
            this.meta = data;
        },
        async abrir_gestion() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('abrir_gestion');
                this.form.gestion_id = data.id;
            } finally {
                this.form.busy = false;
            }
        },
        async cerrar_gestion() {
            try {
                this.form.busy = true;
                await this.fetchCommon('cerrar_gestion');
                this.form.gestion_id = null;
            } finally {
                this.form.busy = false;
            }
        },
        async update(item, estadoId) {
            let form = new Form(item);
            if (estadoId === 3) {
                let motivo_id = await this.$refs.motivoForm.openForm();
                if (motivo_id === null) return;
                form.motivo_hc_no_ubicada_id = motivo_id;
            }
            form.estado_busqueda_id = estadoId;
            form.gestion_id = this.form.gestion_id;
            this.form.busy = true;
            try {
                let { data } = await form.req(this.apiUrl, 'edit');
            } catch (error) {
                this.$toast('error', error)
            } finally {
                this.form.busy = false;
            }
        },
        connectSocket() {
            Echo.private('archivoclinico').listen(".citaasignada", (e) => {
                this.displayEvent(e);
            });
        },
        displayEvent({ citaAsignada, action, digitoId }) {
            if (this.form.digitos_id.length > 0 && !this.form.digitos_id.includes(digitoId)) return;
            if (this.form.fecha_cita && this.form.fecha_cita !== citaAsignada.fecha_cita_db) return;
            if (this.form.estado_id && this.form.estado_id !== citaAsignada.estado_busqueda_id) return;
            if (this.form.empleado_id && this.form.empleado_id !== citaAsignada.empleado_id) return;
            if (this.form.turno) {
                let turno = this.meta['turnos'].find((item) => item.value === citaAsignada.turno);
                var horaCitaFormulario = new Date('2023-06-15T' + turno['hora']);
                var horaCitaAsignada = new Date('2023-06-15T' + citaAsignada.hora_cita);
                if (this.form.turno === 'M') {
                    if (horaCitaAsignada > horaCitaFormulario) return;
                } else {
                    if (horaCitaAsignada < horaCitaFormulario) return;
                }
            };
            switch (action) {
                case "create":
                    this.$refs.dataTable?.records.push(citaAsignada)
                    this.$toast('success', 'Se asigno una nueva cita con N° Cuenta: ' + citaAsignada.atencion_cuenta_id);
                    break;
                case "update":
                    let index = this.$refs.dataTable?.records.findIndex((item) => item.id === citaAsignada.id);
                    if (index !== -1) {
                        this.$refs.dataTable?.records.splice(index, 1, citaAsignada);
                        this.$toast('warning', 'Se actualizo una cita con N° Cuenta: ' + citaAsignada.atencion_cuenta_id);
                        // this.$set(this.records, index, item);
                    }
                    break;
                default:
                    break;
            }
        },
    },
};
</script>
