<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
            <v-btn rounded class="ml-3 info" x-small @click="$emit('click:crud')">
                <v-icon small left>mdi-plus</v-icon> NUEVO
            </v-btn>

        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="px-0 py-0">
            <v-data-table dense :headers="headers" :items="items" :item-style="setColorRow" disable-sort
                disable-filtering disable-pagination hide-default-footer :loading="busy" :height="calHeight()"
                @click:row="clickRow($event)">
                <template v-slot:[`item.Tipo`]="{ item }">
                    <template v-if="item.IdTipo != 8">
                        {{ item.Tipo }}
                    </template>
                    <template v-else>
                        {{ item.Producto }}
                    </template>
                </template>
                <template v-slot:[`item.actions`]="{ item }">
                    <CDataActionsDial @click="$emit('click:crud', $event, item)"></CDataActionsDial>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';
import VSelectMedicamento from '../VSelectMedicamento.vue';
import RecetasModal from '../RecetasFamModal.vue';
import { Errors } from 'vform';
export default {
    components: {
        VSelectMedicamento,
        RecetasModal
    },
    props: {
        readonly: { type: Boolean, default: false },
    },
    data: () => ({
        icon: 'mdi-account-injury',
        title: 'INTERVENCIONES DE  ENFERMERÍA',
        IdSeguimiento: null,
        IdIntervencion: null,
        busy: false,
        errors: new Errors(),
        meta: new Object(),
        dataOriginal: null,
        headers: [
            { text: 'Intervención', value: 'Tipo' },
            { text: 'Frecuencia', value: 'Frecuencia', width: '13%' },
            { text: 'Valor', value: 'Resultado', width: '13%' },
            { text: '', value: 'actions', align: 'center', width: '5%' },
        ],
    }),
    computed: {
        ...mapState({
            data: state => state.enfermeria.kardex.form,
            atencion: (state) => state.enfermeria.kardex.form.Atencion,
            seguimientos: state => state.enfermeria.kardex.form.Seguimientos || [],
            items: state => state.enfermeria.kardex.form.Intervenciones || [],
        }),
        seguimiento() {
            return this.seguimientos.find(x => x.IdSeguimiento == this.IdSeguimiento) || {};
        },
        altered() {
            return this.dataOriginal != JSON.stringify(this.items);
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
    mounted() {
        this.dataOriginal = JSON.stringify(this.items);
    },
    methods: {
        clickCrud(action, item) {
            this.$emit('clickCrud', action, item);
        },
        clickRow(row) {
            this.IdIntervencion = row.IdIntervencion === this.IdIntervencion ? null : row.IdIntervencion;
            this.$emit('click:row', this.IdIntervencion);
        },
        setColorRow(item) {
            return (item.IdIntervencion === this.IdIntervencion) ? 'background-color: #fdf7ec!important;cursor: pointer;' : 'cursor: pointer';
        },
        calHeight() {
            let height = (window.innerHeight / 2) - 200;
            return height;
        },
        update(event, data) {
            let index = this.items.findIndex(x => x.IdIntervencion == data.IdIntervencion);
            if (event == 'create') {
                this.items.unshift(data);
            } else if (event == 'edit') {
                this.items[index] = data;
                this.data.Intervenciones = JSON.parse(JSON.stringify(this.items));
            } else if (event == 'delete') {
                this.items.splice(index, 1);
            }
        },
    }

}
</script>

<style scoped>
tr:hover {
    cursor: pointer !important;
    background-color: #fdf7ec;
}

.rm-inputline {
    background-color: #fde9ef;
}
</style>
