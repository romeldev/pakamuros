<template>
    <v-card :loading="form.busy">
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ titleCmp }}</b>
            <VueSwitch class="mt-1 ml-2" labelTrue="SOLO ADMINISTRADO EN EL SEGUIMIENTO" v-model="AdminEnSeguimiento" />
            <v-spacer></v-spacer>
            <v-btn @click="$emit('click:crud', 'create', { IdSolucion: IdSolucion, IdSeguimiento: IdSeguimiento })"
                rounded class="ml-3 info" x-small v-if="!readonly">
                <v-icon small left>mdi-plus</v-icon> NUEVO
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-data-table dense :headers="headers" :items="administraciones" disable-sort disable-filtering
                        disable-pagination hide-default-footer :loading="form.busy" :height="calHeight()">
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
                            <CDataActionsDial @click="$emit('click:crud', $event, item)" :disabled="disabledCrud(item)"
                                :hidde-edit="readonly" :hidde-delete="readonly" />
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
        apiUrl: '/enfermeria/kardex/seguimiento/solucion',
        IdSeguimiento: null,
        AdminEnSeguimiento: true,
        IdSolucion: null,
        form: new Form({
            TipoSolucion: null,
        }),
        headers: [
            { text: 'ID', value: 'IdSolucionAdministracion', align: 'start' },
            { text: 'N°Seg.', value: 'IdSeguimiento', align: 'start' },
            { text: 'Estado', value: 'Estado', align: 'start' },
            { text: 'Turno', value: 'Turno', align: 'start' },
            { text: 'F.Registro', value: 'FechaHoraRegistro', align: 'start' },
            { text: 'F.Inicio', value: 'FechaHoraInicio', align: 'start' },
            { text: 'F.Fin', value: 'FechaHoraFin', align: 'start' },
            { text: '', value: 'actions', align: 'center' },
        ]
    }),
    computed: {
        ...mapState({
            data: state => state.enfermeria.kardex.form,
            seguimientos: state => state.enfermeria.kardex.form.Seguimientos || [],
            soluciones: state => state.enfermeria.kardex.form.Soluciones || [],
        }),
        titleCmp() {
            if (this.isNull(this.IdSolucion)) return 'ADMINISTRACIÓNES DE SOLUCIÓNES';
            return `ADMINISTRACIÓNES DE SOLUCIÓN (${this.solucion.Solucion?.toUpperCase()})`;
        },
        seguimiento() {
            return this.seguimientos.find(x => x.IdSeguimiento == this.IdSeguimiento) || {};
        },
        solucion() {
            return this.soluciones.find(x => x.IdSolucion == this.IdSolucion) || {};
        },
        administraciones() {
            let filters = this.seguimiento.SolucionAdministraciones;
            if (!this.AdminEnSeguimiento) filters = this.seguimientos.map(x => x.SolucionAdministraciones).flat();
            if (this.isNull(this.IdSolucion)) return filters;
            return filters.filter(x => x.IdSolucion == this.IdSolucion);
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
        async find(id) {
            try {
                let { data } = await this.form.get(`${this.apiUrl}/${id}`);
                this.form.fillMatch(data);
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        update(event, data) {
            let index = this.seguimiento.SolucionAdministraciones.findIndex(x => x.IdSolucionAdministracion == data.IdSolucionAdministracion);
            if (event == 'create') {
                this.seguimiento.SolucionAdministraciones.unshift(data);
            } else if (event == 'edit') {
                this.seguimiento.SolucionAdministraciones[index] = data;
                this.seguimiento.SolucionAdministraciones = JSON.parse(JSON.stringify(this.seguimiento.SolucionAdministraciones));
            } else if (event == 'delete') {
                this.seguimiento.SolucionAdministraciones.splice(index, 1);
            }
        },
        calHeight() {
            let height = (window.innerHeight / 2) - 200;
            return height;
        },
        disabledCrud(item) {
            return item.IdSeguimiento != this.IdSeguimiento;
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
</style>
