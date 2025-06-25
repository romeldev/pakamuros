<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- COMORBILIDADES -->
                <v-col cols="12">
                    <v-card outlined>
                        <v-card-subtitle class="d-flex py-2">
                            <!-- <v-icon left>{{ icon }}</v-icon> -->
                            <b class="mt-1">COMORBILIDADES</b>
                            <v-tooltip bottom>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn small color="primary" class="ml-3" v-bind="attrs" v-on="on" icon
                                        @click="addDiagnostico()">
                                        <v-icon>mdi-plus</v-icon>
                                    </v-btn>
                                </template>
                                <span>NUEVA COMORBILIDADES</span>
                            </v-tooltip>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <v-data-table dense show-select single-select item-key="CodigoCIE10"
                            :headers="headerDiagnosticos" :items-per-page="-1" :items="form.Comorbilidades"
                            v-model="selectedDiag" :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectDiagnostico v-model="item.Descripcion" :ref="`comorbilidad${index}`"
                                        :readonly="readonly" @click:item="handleDiagnostico($event, index)"
                                        :error-messages="form.errors.get(`Comorbilidades.${index}.IdDiagnostico`)"
                                        @click:clear="clearDiagnostico(index)" :search="isNull(item.IdDiagnostico)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmDiagnostico(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <v-alert v-if="form.errors.has('Comorbilidades')" dense type="error" outlined>
                            {{ form.errors.get('Comorbilidades') }}
                        </v-alert>
                    </v-card>
                </v-col>
                <!-- COMPLICACIONES -->
                <v-col cols="12" md="6">
                    <v-card outlined>
                        <v-card-subtitle class="d-flex py-2">
                            <CCrudAutocomplete dense clearable label="COMPLICACIONES" v-model="form.ComplicacionesIds"
                                outlined :items="meta['complicaciones']" @click:crud="$refs.complicacionForm.openForm()"
                                multiple rows="4" :errorMessages="form.errors.get('ComplicacionesIds')" hiddeSelected>
                            </CCrudAutocomplete>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <table width="100%">
                            <tbody>
                                <tr v-for="(id, index) in form.ComplicacionesIds" :key="id">
                                    <td width="95%">
                                        <v-autocomplete hide-details dense :items="meta['complicaciones']" :value="id"
                                            readonly append-icon="" class="rm-inputline mx-2"></v-autocomplete>
                                    </td>
                                    <td>
                                        <v-btn icon @click="rmComplicacion(index)">
                                            <v-icon color="red">mdi-close</v-icon>
                                        </v-btn>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </v-card>
                </v-col>
                <v-col cols="12" md="6">
                    <v-card outlined>
                        <v-card-subtitle class="d-flex py-2">
                            <CCrudAutocomplete dense clearable label="CONSECUENCIAS DE NO TRATAMIENTO"
                                v-model="form.ConsecuenciasIds" outlined :items="meta['consecuencias']" hiddeSelected
                                @click:crud="$refs.consecuenciaForm.openForm()" multiple rows="4"
                                :errorMessages="form.errors.get('ConsecuenciasIds')">
                            </CCrudAutocomplete>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <table width="100%">
                            <tbody>
                                <tr v-for="(id, index) in form.ConsecuenciasIds" :key="id">
                                    <td width="95%">
                                        <v-autocomplete hide-details dense :items="meta['consecuencias']" :value="id"
                                            readonly append-icon="" class="rm-inputline mx-2"></v-autocomplete>
                                    </td>
                                    <td>
                                        <v-btn icon @click="rmConsecuencia(index)">
                                            <v-icon color="red">mdi-close</v-icon>
                                        </v-btn>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </v-card>
                </v-col>
            </v-row>
        </v-card-text>
        <ComplicacionForm ref="complicacionForm" @event:success="fetchMeta()"
            @complicacion-creada="cargarComplicaciones">
        </ComplicacionForm>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
import ComplicacionForm from './ComplicacionForm.vue';
export default {
    components: {
        ComplicacionForm
    },
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
        meta: { type: Object / Array, default: () => ({ tipos_interv: [] }) },
    },
    data: () => ({
        selectedDiag: [],
        headerDiagnosticos: [
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
        complicacionesHeader: [
            { text: "Codigo", value: "Codigo", sortable: false, width: "4rem" },
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
        ],
    }),
    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),
        serv_dest() {
            if (this.servicios) {
                return this.servicios.filter(x => [2, 3, 4].includes(x.IdTipoServicio));
            }
            return [];
        },
        srvParams() {
            return {
                ptsCarga: "7,8,10,506,507,553,555,556,570,622",
                IdTipoFinanciamiento: this.form.IdTipoFinanciamiento,
            };
        }
    },
    methods: {
        async cargarComplicaciones(nuevaComplicacion) {
            // Verifica si ya está en el array por ID
            const existe = this.meta.complicaciones.some(item => item.value === nuevaComplicacion.id);
            if (!existe) {
                this.meta.complicaciones.push({
                    value: nuevaComplicacion.id,
                    text: nuevaComplicacion.tipo_complicacion.descripcion + ' - ' + nuevaComplicacion.descripcion
                });
            }
        },
        async addDiagnostico() {
            if (this.form.Comorbilidades.find((x) => x.CodigoCIE10 == null)) return;
            let total = this.form.Comorbilidades.length;
            this.form.Comorbilidades.push({
                IdDiagnostico: null,
                CodigoCIE10: null,
                Descripcion: null,
                New: true,
            });
            this.focusDiagnostico(total);
        },
        async focusDiagnostico(index) {
            await this.$nextTick();
            this.$refs[`comorbilidad${index}`].focus();
            this.form.Comorbilidades[index].Descripcion = null;
        },
        handleDiagnostico(item, idx) {
            //prevent duplicate
            if (this.form.Comorbilidades.find((x) => x.CodigoCIE10 == item.CodigoCIE10))
                return;
            this.form.Comorbilidades[idx].CodigoCIE10 = item.CodigoCIE10;
            this.form.Comorbilidades[idx].Descripcion = item.Descripcion;
            this.form.Comorbilidades[idx].IdDiagnostico = item.IdDiagnostico;
            this.form.Comorbilidades[idx].New = true;
            this.addDiagnostico();
        },
        rmDiagnostico(index) {
            this.form.Comorbilidades.splice(index, 1);
        },
        clearDiagnostico(index) {
            this.form.Comorbilidades[index].IdDiagnostico = null;
            this.form.Comorbilidades[index].CodigoCIE10 = null;
            this.form.Comorbilidades[index].Descripcion = null;
        },
        rmComplicacion(index) {
            this.form.ComplicacionesIds.splice(index, 1);
        },
        rmConsecuencia(index) {
            this.form.ConsecuenciasIds.splice(index, 1);
        },
    },
};
</script>
<style scoped>
.v-radio>>>label {
    margin-bottom: 0 !important;
}

.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>
