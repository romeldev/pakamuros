<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
            <v-btn-toggle rounded v-if="!readonly">
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn small icon rounded @click="addClearInsumo()" :disabled="busy" v-bind="attrs" v-on="on">
                            <v-icon color="primary">mdi-plus</v-icon>
                        </v-btn>
                    </template>
                    <span>NUEVO MEDICAMENTO</span>
                </v-tooltip>
                <v-tooltip bottom>
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn small icon rounded @click="$refs.receta.open(atencion.IdAtencion)" :disabled="busy"
                            v-bind="attrs" v-on="on">
                            <v-icon color="warning">mdi-magnify</v-icon>
                        </v-btn>
                    </template>
                    <span>CARGAR MEDICAMENTO DE RECETA</span>
                </v-tooltip>
            </v-btn-toggle>
            <RecetasModal ref="receta" @click:item="handleInsumoReceta" />

        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="px-0 py-0">
            <v-data-table dense :headers="headers" :items="items" :item-style="setColorRow" disable-sort
                disable-filtering disable-pagination hide-default-footer :loading="busy" :height="calHeight()"
                @click:row="clickRow($event)">
                <template v-slot:[`item.Insumo`]="{ index }">
                    <VSelectMedicamento v-if="items[index].New" v-model="items[index].Insumo" :ref="`insRef${index}`"
                        class="rm-inputline" :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento" top
                        :readonly="busy || !isNull(items[index].IdMedicamento)"
                        @click:item="handleInsumo($event, index)" @click:clear="clearInsumo(index)"
                        :search="isNull(items[index].IdInsumo)"
                        :errors="errors.get(`Medicamentos.${index}.IdInsumo`)" />
                    <span v-else>{{ items[index].Insumo }}</span>
                </template>
                <template v-slot:[`item.Via`]="{ index }">
                    <v-autocomplete dense :items="meta.vias" v-if="items[index].New" :ref="`viaRef${index}`"
                        v-model="items[index].IdViaAdministracion" class="rm-inputline" hide-details="auto"
                        :error-messages="errors.get(`Medicamentos.${index}.IdViaAdministracion`)" :readonly="busy">
                    </v-autocomplete>
                    <span v-else>{{ items[index].Via }}</span>
                </template>
                <template v-slot:[`item.DosisUnitaria`]="{ index }">
                    <v-text-field dense type="number" v-if="items[index].New" v-model="items[index].DosisUnitaria"
                        hide-details="auto" class="rm-inputline"
                        :error-messages="errors.get(`Medicamentos.${index}.DosisUnitaria`)" />
                    <span v-else>{{ items[index].DosisUnitaria }}</span>
                </template>
                <template v-slot:[`item.UnidadMedida`]="{ index }">
                    <v-text-field dense v-if="items[index].New" v-model="items[index].UnidadMedida" hide-details="auto"
                        tabindex="-1" class="rm-inputline"
                        :error-messages="errors.get(`Medicamentos.${index}.UnidadMedida`)" />
                    <span v-else>{{ items[index].UnidadMedida }}</span>
                </template>
                <template v-slot:[`item.Frecuencia`]="{ index }">
                    <v-autocomplete dense :items="meta.frecuencias" v-if="items[index].New"
                        v-model="items[index].IdFrecuencia" class="rm-inputline" hide-details="auto"
                        :error="errors.has('IdFrecuencia')" @change="changeFrecuencia(index)"
                        :error-messages="errors.get(`Medicamentos.${index}.IdFrecuencia`)" :readonly="busy">
                    </v-autocomplete>
                    <span v-else>{{ items[index].Frecuencia }}</span>
                    <v-text-field v-if="items[index].IdFrecuencia === 1 && items[index].New" dense
                        v-model="items[index].FrecuenciaPersonalizada" hide-details="auto"
                        :error="errors.has('FrecuenciaPersonalizada')" class="rm-inputline"
                        :error-messages="errors.get(`Medicamentos.${index}.FrecuenciaPersonalizada`)" />
                    <span v-if="items[index].IdFrecuencia === 1 && !items[index].New">{{
                        items[index].FrecuenciaPersonalizada }}</span>
                </template>
                <template v-slot:[`item.DuracionTratamiento`]="{ index }">
                    <v-text-field dense v-if="items[index].New" v-model="items[index].DuracionTratamiento"
                        hide-details="auto" class="rm-inputline" :error="errors.has('DuracionTratamiento')"
                        :error-messages="errors.get(`Medicamentos.${index}.DuracionTratamiento`)" />
                    <span v-else>{{ items[index].DuracionTratamiento }}</span>
                </template>
                <template v-slot:[`item.actions`]="{ index }">
                    <v-btn icon small @click="rmInsumo(index)" :disabled="busy || readonly">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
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
    props: {
        readonly: { type: Boolean, default: false },
    },
    components: {
        VSelectMedicamento,
        RecetasModal
    },
    data: () => ({
        icon: 'mdi-pill',
        title: 'MEDICAMENTOS',
        IdSeguimiento: null,
        IdMedicamento: null,
        busy: false,
        errors: new Errors(),
        meta: new Object(),
        dataOriginal: null,
        headers: [
            { text: 'Insumo', value: 'Insumo' },
            { text: 'Via', value: 'Via', width: '13%' },
            { text: 'Dosis', value: 'DosisUnitaria', width: '10%' },
            { text: 'UM', value: 'UnidadMedida', width: '7%' },
            { text: 'Frecuencia', value: 'Frecuencia', width: '13%' },
            { text: 'Duracion', value: 'DuracionTratamiento', width: '13%' },
            { text: '', value: 'actions', align: 'center', width: '5%' },
        ],
    }),
    computed: {
        ...mapState({
            data: state => state.enfermeria.kardex.form,
            atencion: (state) => state.enfermeria.kardex.form.Atencion,
            seguimientos: state => state.enfermeria.kardex.form.Seguimientos || [],
            items: state => state.enfermeria.kardex.form.Medicamentos || [],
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
            this.IdMedicamento = row.IdMedicamento === this.IdMedicamento ? null : row.IdMedicamento;
            this.$emit('click:row', this.IdMedicamento);
        },
        setColorRow(item) {
            return (item.IdMedicamento === this.IdMedicamento) ? 'background-color: #fde9ef!important;cursor: pointer;' : 'cursor: pointer';
        },
        calHeight() {
            let height = (window.innerHeight / 2) - 200;
            return height;
        },
        async fetchMeta() {
            try {
                let { data } = await this.$fetchCommon('/enfermeria/common', 'metaKardexMedicamentos');
                this.meta = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        changeFrecuencia(idx) {
            this.items[idx].FrecuenciaPersonalizada = null;
        },
        async focusDetail(index) {
            await this.$nextTick();
            const insRef = this.$refs[`insRef${index}`];
            Array.isArray(insRef) ? insRef[0].focus() : insRef.focus();
            this.items[index].Insumo = null;
        },
        addClearInsumo() {
            let index = this.items.length;
            this.items.push({
                IdInsumo: null,
                Insumo: null,
                Cantidad: null,
                Unidad: null,
                New: true,
            });
            this.focusDetail(index);
        },
        rmInsumo(index) {
            this.items.splice(index, 1);
        },
        clearInsumo(index) {
            this.items[index].IdInsumo = null;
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
            this.items[index].IdInsumo = item.IdProducto;
            this.items[index].Insumo = item.Nombre;
            this.items[index].Precio = item.Precio;
            this.items[index].UnidadMedida = item.FormaFarmaceutica;
            this.items[index].IdTipoFinanciamiento = this.atencion.IdTipoFinanciamiento
            // await this.$nextTick();
            // const insRef = this.$refs[`viaRef${index}`];
            // Array.isArray(insRef) ? insRef[0].focus() : insRef.focus();
        },
        async handleInsumoReceta(item) {
            this.items.push({
                IdInsumo: item.IdProducto,
                Insumo: item.Nombre,
                Precio: item.Precio,
                UnidadMedida: item.UnidadMedida,
                IdViaAdministracion: item.IdViaAdministracion,
                DosisUnitaria: item.DosisUnitaria,
                IdFrecuencia: item.IdFrecuencia,
                FrecuenciaPersonalizada: item.Observaciones,
                DuracionTratamiento: item.DuracionTratamiento,
                IdTipoFinanciamiento: this.atencion.IdTipoFinanciamiento,
                New: true,
            });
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
