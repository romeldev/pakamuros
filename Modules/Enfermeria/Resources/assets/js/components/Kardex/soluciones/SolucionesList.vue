<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3 info" x-small @click="$emit('click:crud')" v-if="!readonly">
                <v-icon small left>mdi-plus</v-icon> NUEVO
            </v-btn>

        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="px-0 py-0">
            <v-data-table dense :headers="headers" :items="soluciones" :item-style="setColorRow" disable-sort
                disable-filtering disable-pagination hide-default-footer :loading="loading" :height="calHeight()"
                @click:row="clickRow($event)">
                <template v-slot:[`item.FechaRegistro`]="{ item }">
                    {{ item.FechaRegistro | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.Frecuencia`]="{ item }">
                    <span>
                        {{ item.Frecuencia }}
                    </span>
                    <span v-if="item.IdFrecuencua === 1">
                        {{ item.FrecuenciaPersonalizada }}
                    </span>
                </template>
                <template v-slot:[`item.actions`]="{ index, item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)">
                        <!-- <template #body.append>
                            <v-tooltip bottom>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn @click="$emit('click')" fab x-small color="primary"
                                        v-bind="attrs" v-on="on">
                                        <v-icon>mdi-clipboard-plus-outline</v-icon>
                                    </v-btn>
                                </template>
<span>NUEVO REGISTRO</span>
</v-tooltip>
</template> -->
                    </CDataActionsDial>
                </template>
            </v-data-table>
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
        icon: 'mdi-medication-outline',
        title: 'SOLUCIONES',
        IdSeguimiento: null,
        IdSolucion: null,
        headers: [
            { text: 'ID', value: 'IdSolucion', align: 'start' },
            { text: 'Tipo', value: 'TipoSolucion', align: 'start' },
            { text: 'Solucion', value: 'Solucion', align: 'start' },
            { text: 'Via', value: 'Via', align: 'start' },
            { text: 'Dosis', value: 'DosisUnitaria', align: 'start' },
            { text: 'UM', value: 'UnidadMedida', align: 'start' },
            { text: 'Frecuencia', value: 'Frecuencia', align: 'start' },
            { text: 'Duracion', value: 'DuracionTratamiento', align: 'start' },
            { text: 'F.Registro', value: 'FechaRegistro', align: 'start' },
            { text: '', value: 'actions', align: 'center' },
        ],
        loading: false,
    }),
    computed: {
        ...mapState({
            data: state => state.enfermeria.kardex.form,
            seguimientos: state => state.enfermeria.kardex.form.Seguimientos || [],
            soluciones: state => state.enfermeria.kardex.form.Soluciones || [],
        }),
        seguimiento() {
            return this.seguimientos.find(x => x.IdSeguimiento == this.IdSeguimiento) || {};
        }
    },
    watch: {
        '$route.params.IdSeguimiento': {
            immediate: true,
            handler: function (val, oldVal) {
                this.IdSeguimiento = val
            },
        }
    },
    methods: {
        clickCrud(action, item) {
            this.$emit('clickCrud', action, item);
        },
        onDelete(index) {
            this.$emit('onDelete', index);
        },
        update(event, data) {
            let index = this.soluciones.findIndex(x => x.IdSolucion == data.IdSolucion);
            if (event == 'create') {
                this.soluciones.unshift(data);
            } else if (event == 'edit') {
                this.soluciones[index] = data;
                this.data.Soluciones = JSON.parse(JSON.stringify(this.soluciones));
            } else if (event == 'delete') {
                this.soluciones.splice(index, 1);
            }
        },
        clickRow(row) {
            this.IdSolucion = row.IdSolucion === this.IdSolucion ? null : row.IdSolucion;
            this.$emit('click:row', this.IdSolucion);
        },
        setColorRow(item) {
            return (item.IdSolucion === this.IdSolucion) ? 'background-color: #fde9ef!important;cursor: pointer' : 'cursor: pointer';
        },
        calHeight() {
            let height = (window.innerHeight / 2) - 200;
            return height;
        }
    }

}
</script>
<style scoped>
tr:hover {
    cursor: pointer;
    background-color: #fdf7ec;
}
</style>
