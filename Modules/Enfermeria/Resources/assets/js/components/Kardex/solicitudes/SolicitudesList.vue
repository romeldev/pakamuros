<template>
    <v-card :loading="form.busy">
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <VueSwitch class="mt-1 ml-2" labelTrue="SOLO EJECUTADOS EN EL SEGUIMIENTO" v-model="AdminEnSeguimiento" />
            <v-spacer></v-spacer>
            <v-btn v-if="!readonly" rounded class="ml-3 info" x-small
                @click="$emit('click:crud', 'create', { IdSeguimiento: IdSeguimiento })">
                <v-icon small left>mdi-plus</v-icon> NUEVO
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-data-table dense :headers="headers" :items="administraciones" disable-sort disable-filtering
                        disable-pagination hide-default-footer :loading="form.busy">
                        <template v-slot:[`item.Estado`]="{ item }">
                            <v-chip x-small rounded :color="item.EstadoColor">
                                {{ item.Estado }}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.FechaHoraRegistro`]="{ item }">
                            {{ item.FechaHoraRegistro | moment('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template v-slot:[`item.FechaHoraInicio`]="{ item }">
                            {{ item.FechaHoraInicio | moment('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template v-slot:[`item.FechaHoraFin`]="{ item }">
                            {{ item.FechaHoraFin | moment('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template v-slot:[`item.actions`]="{ item }">
                            <CDataActionsDial @click="$emit('click:crud', $event, item)" :hidde-edit="readonly"
                                :hidde-delete="readonly" />
                        </template>
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>
<script>
import { mapState } from 'vuex';
export default {
    props: {
        readonly: { type: Boolean, default: false },
    },
    data: () => ({
        icon: 'mdi-table',
        title: "EXAMENES DE AYUDA AL DIAGNOSTICO",
        IdSeguimiento: null,
        AdminEnSeguimiento: true,
        form: new Form({
            TipoSolucion: null,
        }),
        headers: [
            { text: 'ID', value: 'IdSolicitudEjecutada', align: 'start' },
            { text: 'N°Seg.', value: 'IdSeguimiento', align: 'start' },
            { text: 'PuntoCarga', value: 'PuntoCarga', align: 'start' },
            { text: 'Item', value: 'Producto', align: 'start' },
            { text: 'Estado', value: 'Estado', align: 'start' },
            { text: 'Turno', value: 'Turno', align: 'start' },
            { text: 'F.Administración', value: 'FechaHoraEjecucion', align: 'start' },
            { text: 'F.Registro', value: 'FechaHoraRegistro', align: 'start' },
            { text: '', value: 'actions', align: 'center' },
        ]
    }),
    computed: {
        ...mapState({
            data: state => state.enfermeria.kardex.form,
            seguimientos: state => state.enfermeria.kardex.form.Seguimientos || [],
        }),
        seguimiento() {
            return this.seguimientos.find(x => x.IdSeguimiento == this.IdSeguimiento) || {};
        },
        administraciones() {
            let filters = this.seguimiento.SolicitudesEjecutadas;
            if (!this.AdminEnSeguimiento) filters = this.seguimientos.map(x => x.SolicitudesEjecutadas).flat();
            return filters;
        },

    },
    watch: {
        '$route.params.IdSeguimiento': {
            immediate: true,
            handler: function (val) {
                this.IdSeguimiento = val
            },
        }
    },
    methods: {
        update(event, data) {
            let index = this.seguimiento.SolicitudesEjecutadas.findIndex(x => x.IdSolicitudEjecutada == data.IdSolicitudEjecutada);
            if (event == 'create') {
                this.seguimiento.SolicitudesEjecutadas.unshift(data);
            } else if (event == 'edit') {
                this.seguimiento.SolicitudesEjecutadas[index] = data;
                this.seguimiento.SolicitudesEjecutadas = JSON.parse(JSON.stringify(this.seguimiento.SolicitudesEjecutadas));
            } else if (event == 'delete') {
                this.seguimiento.SolicitudesEjecutadas.splice(index, 1);
            }
        },
        calHeight() {
            let height = (window.innerHeight / 2) + 130;
            return height;
        }
    }
}
</script>

<style scoped>
table {
    border-collapse: collapse;
    width: 100%;
}

th,
td {
    border: 1px solid #E6AF47;
    padding: 2px;
    text-align: center !important;
}

th {
    background-color: #f2f2f2;
    position: sticky;
    top: 0;
}

/* tr:nth-child(even) {
    background-color: #f2f2f2;
} */

tr:hover #selected {
    background-color: #fdf7ec;
}

.text-center {
    text-align: center !important;
}

.matched {
    background-color: #90CAF9 !important;
}

tr.matched>td {
    background-color: #90CAF9 !important;
}

td {
    text-align: center;
}

td:last-child {
    text-align: left;
}


.calHeight {
    height: calc(80vh - 150px);
    overflow-y: auto;
}
</style>
