<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-card outlined>
                        <v-card-subtitle class="d-flex py-2">
                            <!-- <v-icon left>{{ icon }}</v-icon> -->
                            <b class="mt-1">DIAGNOSTICOS</b>
                            <v-tooltip bottom>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn small color="primary" class="ml-3" v-bind="attrs" v-on="on" icon
                                        @click="addDiagnostico()">
                                        <v-icon>mdi-plus</v-icon>
                                    </v-btn>
                                </template>
                                <span>NUEVO DIAGNOSTICO</span>
                            </v-tooltip>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <v-data-table dense show-select single-select item-key="CodigoCIE10"
                            :headers="headerDiagnosticos" :items-per-page="-1" :items="form.diagnosticos"
                            v-model="selectedDiag" :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectDiagnostico v-model="item.Descripcion" :ref="`diagnostico${index}`"
                                        :readonly="readonly" @click:item="handleDiagnostico($event, index)"
                                        @click:clear="clearDiagnostico(index)" :search="isNull(item.IdDiagnostico)"
                                        :error-messages="form.errors.get(`diagnosticos.${index}.IdDiagnostico`)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmDiagnostico(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <v-alert v-if="form.errors.has('diagnosticos')" dense type="error" outlined>
                            {{ form.errors.get('diagnosticos') }}
                        </v-alert>
                    </v-card>
                </v-col>
                <v-col cols="12">
                    <v-card outlined>
                        <v-card-subtitle class="d-flex py-2">
                            <b class="mt-1">INTERVENCIÓN QUIRÚRGICA</b>
                            <v-tooltip bottom>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn small color="primary" class="ml-3" v-bind="attrs" v-on="on" icon
                                        :disabled="form.diagnosticos.length == 0" @click="addIntervencion()">
                                        <v-icon>mdi-plus</v-icon>
                                    </v-btn>
                                </template>
                                <span>NUEVA INTERVENCIÓN QUIRÚRGICA</span>
                            </v-tooltip>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <v-data-table dense :headers="headerIntervenciones" :items-per-page="-1"
                            :items="form.intervenciones" :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectServicio v-model="item.Descripcion" :ref="`intervencion${index}`"
                                        :readonly="readonly" :addParams="srvParams"
                                        @click:clear="clearIntervencion(index)"
                                        @click:item="handleIntervencion($event, index)"
                                        :error-messages="form.errors.get(`intervenciones.${index}.IdProducto`)"
                                        :search="isNull(item.IdProducto)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.CodigoCIE10="{ item, index }">
                                <v-select :items="form.diagnosticos" item-text="CodigoCIE10" item-value="CodigoCIE10"
                                    :error-messages="form.errors.get(`intervenciones.${index}.CodigoCIE10`)"
                                    v-model="item.CodigoCIE10" hide-details="auto" dense>
                                </v-select>
                            </template>
                            <template v-slot:item.tipo="{ item, index }">
                                <v-select :items="meta.tipos_interv"
                                    :error-messages="form.errors.get(`intervenciones.${index}.tipo`)"
                                    @change="addIntervencion()" v-model="item.tipo" hide-details="auto" dense>
                                </v-select>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmIntervencion(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <v-alert v-if="form.errors.has('intervenciones')" dense type="error" outlined>
                            {{ form.errors.get('intervenciones') }}
                        </v-alert>
                    </v-card>
                </v-col>
                <v-col cols="12">
                    <v-card outlined>
                        <v-card-subtitle class="d-flex py-2">
                            <b class="mt-1">TRATAMIENTO QUIRÚRGICO ALTERNATIVO</b>
                            <v-tooltip bottom>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn small color="primary" class="ml-3" v-bind="attrs" v-on="on" icon
                                        @click="addIntervencionAlt()">
                                        <v-icon>mdi-plus</v-icon>
                                    </v-btn>
                                </template>
                                <span>NUEVO TRATAMIENTO QUIRÚRGICO ALTERNATIVO</span>
                            </v-tooltip>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <v-data-table dense :headers="headerIntervenciones" :items-per-page="-1"
                            :items="form.tratamientos_alt" :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectServicio v-model="item.Descripcion" :ref="`tratamientos_alt${index}`"
                                        :readonly="readonly" :addParams="srvParams"
                                        @click:item="handleIntervencionAlt($event, index)"
                                        @click:clear="clearIntervencionAlt(index)" :search="isNull(item.IdProducto)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.CodigoCIE10="{ item, index }">
                                <v-select :items="form.diagnosticos" item-text="CodigoCIE10" item-value="CodigoCIE10"
                                    :error-messages="form.errors.get(`tratamientos_alt.${index}.CodigoCIE10`)"
                                    v-model="item.CodigoCIE10" hide-details="auto" dense>
                                </v-select>
                            </template>
                            <template v-slot:item.tipo="{ item, index }">
                                <v-select :items="meta.tipos_interv"
                                    :error-messages="form.errors.get(`tratamientos_alt.${index}.tipo`)"
                                    @change="addIntervencionAlt()" v-model="item.tipo" hide-details="auto" dense>
                                </v-select>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmIntervencionAlt(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <v-alert v-if="form.errors.has('tratamientos_alt')" dense type="error" outlined>
                            {{ form.errors.get('tratamientos_alt') }}
                        </v-alert>
                    </v-card>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { clear, error } from "toastr";
import { mapState } from "vuex";
export default {
    components: {},
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
        paciente: { type: Object },
        meta: { type: Object / Array, default: () => ({ tipos_interv: [] }) },
    },
    data: () => ({
        selectedDiag: [],
        headerDiagnosticos: [
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
            { text: "Diagnostico", value: "Descripcion", sortable: false },
            { text: "", value: "actions", sortable: false, width: "5rem" },
        ],
        headerIntervenciones: [
            { text: "Codigo", value: "Codigo", sortable: false, width: "4rem" },
            { text: "Nombre", value: "Descripcion", sortable: false },
            { text: "CIE10", value: "CodigoCIE10", sortable: false, width: "8rem" },
            { text: "Tipo", value: "tipo", sortable: false, width: "4rem" },
            { text: "", value: "actions", sortable: false, width: "5rem" },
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
        async focusDiagnostico(index) {
            await this.$nextTick();
            this.$refs[`diagnostico${index}`].focus();
            this.form.diagnosticos[index].Descripcion = null;
        },
        addDiagnostico() {
            let total = this.form.comorbilidades.length;
            this.form.diagnosticos.push({
                IdDiagnostico: null,
                CodigoCIE10: null,
                Descripcion: null,
                New: true,
            });
            this.focusDiagnostic(total);
        },
        handleDiagnostico(item, idx) {
            //prevent duplicate
            if (this.form.diagnosticos.find((x) => x.CodigoCIE10 == item.CodigoCIE10))
                return;
            this.form.diagnosticos[idx].CodigoCIE10 = item.CodigoCIE10;
            this.form.diagnosticos[idx].Descripcion = item.Descripcion;
            this.form.diagnosticos[idx].IdDiagnostico = item.IdDiagnostico;
            this.form.diagnosticos[idx].New = true;
            this.addDiagnostico();
        },
        rmDiagnostico(index) {
            this.form.diagnosticos.splice(index, 1);
        },
        clearDiagnostico(index) {
            this.form.diagnosticos[index].IdDiagnostico = null;
            this.form.diagnosticos[index].CodigoCIE10 = null;
            this.form.diagnosticos[index].Descripcion = null;
        },
        async focusIntervencion(index) {
            await this.$nextTick();
            this.$refs[`intervencion${index}`].focus();
            this.form.intervencion[index].Descripcion = null;
        },
        addIntervencion() {
            let total = this.form.intervenciones.length;
            this.form.intervenciones.push({
                IdProducto: null,
                Codigo: null,
                CodigoCIE10: null,
                Descripcion: null,
                New: true,
            });
            this.focusIntervencion(total);
        },
        handleIntervencion(item, idx) {
            //prevent duplicate
            if (this.form.intervenciones.find((x) => x.Codigo == item.Codigo))
                return;
            let CodigoCIE10 = this.selectedDiag.length > 0 ? this.selectedDiag[0].CodigoCIE10 : null;
            this.form.intervenciones[idx].Codigo = item.Codigo;
            this.form.intervenciones[idx].Descripcion = item.Nombre;
            this.form.intervenciones[idx].IdProducto = item.IdProducto;
            this.form.intervenciones[idx].CodigoCIE10 = CodigoCIE10;
            this.form.intervenciones[idx].New = true;
        },
        rmIntervencion(index) {
            this.form.intervenciones.splice(index, 1);
        },
        clearIntervencion(index) {
            this.form.intervenciones[index].IdProducto = null;
            this.form.intervenciones[index].Codigo = null;
            this.form.intervenciones[index].CodigoCIE10 = null;
            this.form.intervenciones[index].Descripcion = null;
        },
        async focusIntervencionAlt(index) {
            await this.$nextTick();
            this.$refs[`tratamientos_alt${index}`].focus();
            this.form.tratamientos_alt[index].Descripcion = null;
        },
        addIntervencionAlt() {
            let total = this.form.tratamientos_alt.length;
            this.form.tratamientos_alt.push({
                IdProducto: null,
                Codigo: null,
                CodigoCIE10: null,
                Descripcion: null,
                New: true,
            });
            this.focusIntervencionAlt(total);
        },
        handleIntervencionAlt(item, idx) {
            //prevent duplicate
            if (this.form.tratamientos_alt.find((x) => x.Codigo == item.Codigo))
                return;
            if (this.form.intervenciones.find((x) => x.Codigo == item.Codigo))
                return;
            let CodigoCIE10 = this.selectedDiag.length > 0 ? this.selectedDiag[0].CodigoCIE10 : null;
            this.form.tratamientos_alt[idx].Codigo = item.Codigo;
            this.form.tratamientos_alt[idx].Descripcion = item.Nombre;
            this.form.tratamientos_alt[idx].IdProducto = item.IdProducto;
            this.form.tratamientos_alt[idx].CodigoCIE10 = CodigoCIE10;
            this.form.tratamientos_alt[idx].New = true;
        },
        rmIntervencionAlt(index) {
            this.form.tratamientos_alt.splice(index, 1);
        },
        clearIntervencionAlt(index) {
            this.form.tratamientos_alt[index].IdProducto = null;
            this.form.tratamientos_alt[index].Codigo = null;
            this.form.tratamientos_alt[index].CodigoCIE10 = null;
            this.form.tratamientos_alt[index].Descripcion = null;
        },
    },
};
</script>
<style scoped>
.v-radio>>>label {
    margin-bottom: 0 !important;
}
</style>
