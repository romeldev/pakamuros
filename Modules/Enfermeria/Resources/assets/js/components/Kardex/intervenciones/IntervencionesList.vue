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
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="success" small @click="onSubmit()" :disabled="!altered" :loading="busy">Guardar</v-btn>
        </v-card-actions>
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
        this.fetchMeta();
        this.dataOriginal = JSON.stringify(this.items);
    },
    methods: {
        clickCrud(action, item) {
            this.$emit('clickCrud', action, item);
        },
        onDelete(index) {
            this.$emit('onDelete', index);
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
        async fetchMeta() {
            try {
                let { data } = await this.$fetchCommon('/enfermeria/common', 'metaKardexIntervenciones');
                this.meta = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        changeFrecuencia(idx) {
            this.items[idx].FrecuenciaPersonalizada = null;
        },
        changeTipo(idx) {
            this.items[idx].Producto = null;
            this.items[idx].IdProducto = null;
        },
        async focusDetail(index) {
            await this.$nextTick();
            const insRef = this.$refs[`insRef${index}`];
            Array.isArray(insRef) ? insRef[0].focus() : insRef.focus();
            this.items[index].Producto = null;
        },
        addClearInsumo() {
            let index = this.items.length;
            this.items.push({
                IdProducto: null,
                Producto: null,
                Valor: null,
                New: true,
            });
            this.focusDetail(index);
        },
        rmInsumo(index) {
            this.items.splice(index, 1);
        },
        clearInsumo(index) {
            this.items[index].IdProducto = null;
            this.items[index].Insumo = null;
            this.items[index].Precio = null;
            this.items[index].IdViaAdministracion = null;
            this.items[index].DosisUnitaria = null;
            this.items[index].UnidadMedida = null;
            this.items[index].IdFrecuencia = null;
            this.items[index].FrecuenciaPersonalizada = null;
            this.items[index].DuracionTratamiento = null;
            this.items[index].IdTipoFinanciamiento = this.atencion.IdTipoFinanciamiento
        },
        async handleInsumo(item, index) {
            this.items[index].IdProducto = item.IdProducto;
            this.items[index].Insumo = item.Nombre;
            this.items[index].Precio = item.Precio;
            this.items[index].UnidadMedida = item.FormaFarmaceutica;
            this.items[index].IdTipoFinanciamiento = this.atencion.IdTipoFinanciamiento
            await this.$nextTick();
            const insRef = this.$refs[`cantRef${index}`];
            Array.isArray(insRef) ? insRef[0].focus() : insRef.focus();
        },
        async onSubmit() {
            try {
                this.busy = true;
                let { data } = await axios.post(`/enfermeria/kardex/seguimiento/medicamento/${this.data.IdKardex}`, {
                    Medicamentos: this.items,
                });
                this.data.Medicamentos = JSON.parse(JSON.stringify(data.data));
                this.dataOriginal = JSON.stringify(data.data);
            } catch (error) {
                this.$toast2("error", error);
                if (error.response && error.response.status === 422) {
                    this.errors.set(this.extractErrors(error.response));
                }
            } finally {
                this.busy = false;
            }
        },
        detailError(idx) {
            return this.form.errors.get(`Medicamentos.${idx}.DosisUnitaria`)
                || this.form.errors.get(`Medicamentos.${idx}.IdProducto`)
                || this.form.errors.get(`Medicamentos.${idx}.Cantidad`)
                || this.form.errors.get(`Medicamentos.${idx}.Precio`)
                || this.form.errors.get(`Medicamentos.${idx}.Total`)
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
