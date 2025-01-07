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
                            :headers="headerDiagnosticos" :items-per-page="-1" :items="form.Diagnosticos"
                            v-model="selectedDiag" :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectDiagnostico v-model="item.Descripcion" :ref="`diagnostico${index}`"
                                        :readonly="readonly" @click:item="handleDiagnostico($event, index)"
                                        @click:clear="clearDiagnostico(index)" :search="isNull(item.IdDiagnostico)"
                                        :error-messages="form.errors.get(`Diagnosticos.${index}.IdDiagnostico`)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmDiagnostico(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <v-alert v-if="form.errors.has('Diagnosticos')" dense type="error" outlined>
                            {{ form.errors.get('Diagnosticos') }}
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
                                        :disabled="form.Diagnosticos.length == 0" @click="addIntervencion()">
                                        <v-icon>mdi-plus</v-icon>
                                    </v-btn>
                                </template>
                                <span>NUEVA INTERVENCIÓN QUIRÚRGICA</span>
                            </v-tooltip>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <v-data-table dense :headers="headerIntervenciones" :items-per-page="-1"
                            :items="form.Intervenciones" :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectServicio v-model="item.Descripcion" :ref="`intervencion${index}`"
                                        :readonly="readonly" :addParams="srvParams"
                                        @click:clear="clearIntervencion(index)"
                                        @click:item="handleIntervencion($event, index)"
                                        :error-messages="form.errors.get(`Intervenciones.${index}.IdProducto`)"
                                        :search="isNull(item.IdProducto)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.CodigoCIE10="{ item, index }">
                                <v-select :items="form.Diagnosticos" item-text="CodigoCIE10" item-value="CodigoCIE10"
                                    :error-messages="form.errors.get(`Intervenciones.${index}.CodigoCIE10`)"
                                    v-model="item.CodigoCIE10" hide-details="auto" dense>
                                </v-select>
                            </template>
                            <template v-slot:item.tipo="{ item, index }">
                                <v-select :items="meta.tipos_interv"
                                    :error-messages="form.errors.get(`Intervenciones.${index}.tipo`)"
                                    @change="addIntervencion()" v-model="item.tipo" hide-details="auto" dense>
                                </v-select>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmIntervencion(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <v-alert v-if="form.errors.has('Intervenciones')" dense type="error" outlined>
                            {{ form.errors.get('Intervenciones') }}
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
                            :items="form.TratamientosAlt" :footer-props="{ 'items-per-page-options': [-1], }">
                            <template v-slot:item.Descripcion="{ item, index }">
                                <template v-if="item.New">
                                    <VSelectServicio v-model="item.Descripcion" :ref="`TratamientosAlt${index}`"
                                        :readonly="readonly" :addParams="srvParams"
                                        @click:item="handleIntervencionAlt($event, index)"
                                        @click:clear="clearIntervencionAlt(index)" :search="isNull(item.IdProducto)" />
                                </template>
                                <span v-else>{{ item.Descripcion }}</span>
                            </template>
                            <template v-slot:item.CodigoCIE10="{ item, index }">
                                <v-select :items="form.Diagnosticos" item-text="CodigoCIE10" item-value="CodigoCIE10"
                                    :error-messages="form.errors.get(`TratamientosAlt.${index}.CodigoCIE10`)"
                                    v-model="item.CodigoCIE10" hide-details="auto" dense>
                                </v-select>
                            </template>
                            <template v-slot:item.tipo="{ item, index }">
                                <v-select :items="meta.tipos_interv"
                                    :error-messages="form.errors.get(`TratamientosAlt.${index}.tipo`)"
                                    @change="addIntervencionAlt()" v-model="item.tipo" hide-details="auto" dense>
                                </v-select>
                            </template>
                            <template v-slot:item.actions="{ index }">
                                <v-btn icon @click="rmIntervencionAlt(index)" small :disabled="readonly">
                                    <v-icon color="error">mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                        <v-alert v-if="form.errors.has('TratamientosAlt')" dense type="error" outlined>
                            {{ form.errors.get('TratamientosAlt') }}
                        </v-alert>
                    </v-card>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
export default {
    components: {},
    props: {
        readonly: { type: Boolean },
        form: { type: Object },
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
            this.form.Diagnosticos[index].Descripcion = null;
        },
        addDiagnostico() {
            if (this.form.Diagnosticos.find((x) => x.CodigoCIE10 == null)) return;
            let total = this.form.Diagnosticos.length;
            this.form.Diagnosticos.push({
                IdDiagnostico: null,
                CodigoCIE10: null,
                Descripcion: null,
                New: true,
            });
            this.focusDiagnostico(total);
        },
        handleDiagnostico(item, idx) {
            //prevent duplicate
            if (this.form.Diagnosticos.find((x) => x.CodigoCIE10 == item.CodigoCIE10)) return;
            this.form.Diagnosticos[idx].CodigoCIE10 = item.CodigoCIE10;
            this.form.Diagnosticos[idx].Descripcion = item.Descripcion;
            this.form.Diagnosticos[idx].IdDiagnostico = item.IdDiagnostico;
            this.form.Diagnosticos[idx].New = true;
            this.addDiagnostico();
        },
        rmDiagnostico(index) {
            this.form.Diagnosticos.splice(index, 1);
        },
        clearDiagnostico(index) {
            this.form.Diagnosticos[index].IdDiagnostico = null;
            this.form.Diagnosticos[index].CodigoCIE10 = null;
            this.form.Diagnosticos[index].Descripcion = null;
        },
        async focusIntervencion(index) {
            await this.$nextTick();
            this.$refs[`intervencion${index}`].focus();
            this.form.Intervenciones[index].Descripcion = null;
        },
        addIntervencion() {
            if (this.form.Intervenciones.find((x) => x.IdProducto == null)) return;
            let total = this.form.Intervenciones.length;
            this.form.Intervenciones.push({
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
            if (this.form.Intervenciones.find((x) => x.Codigo == item.Codigo))
                return;
            let CodigoCIE10 = this.selectedDiag.length > 0 ? this.selectedDiag[0].CodigoCIE10 : null;
            this.form.Intervenciones[idx].Codigo = item.Codigo;
            this.form.Intervenciones[idx].Descripcion = item.Nombre;
            this.form.Intervenciones[idx].IdProducto = item.IdProducto;
            this.form.Intervenciones[idx].CodigoCIE10 = CodigoCIE10;
            this.form.Intervenciones[idx].New = true;
        },
        rmIntervencion(index) {
            this.form.Intervenciones.splice(index, 1);
        },
        clearIntervencion(index) {
            this.form.Intervenciones[index].IdProducto = null;
            this.form.Intervenciones[index].Codigo = null;
            this.form.Intervenciones[index].CodigoCIE10 = null;
            this.form.Intervenciones[index].Descripcion = null;
        },
        async focusIntervencionAlt(index) {
            await this.$nextTick();
            this.$refs[`TratamientosAlt${index}`].focus();
            this.form.TratamientosAlt[index].Descripcion = null;
        },
        addIntervencionAlt() {
            if (this.form.TratamientosAlt.find((x) => x.IdProducto == null)) return;
            let total = this.form.TratamientosAlt.length;
            this.form.TratamientosAlt.push({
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
            if (this.form.TratamientosAlt.find((x) => x.Codigo == item.Codigo))
                return;
            if (this.form.Intervenciones.find((x) => x.Codigo == item.Codigo))
                return;
            let CodigoCIE10 = this.selectedDiag.length > 0 ? this.selectedDiag[0].CodigoCIE10 : null;
            this.form.TratamientosAlt[idx].Codigo = item.Codigo;
            this.form.TratamientosAlt[idx].Descripcion = item.Nombre;
            this.form.TratamientosAlt[idx].IdProducto = item.IdProducto;
            this.form.TratamientosAlt[idx].CodigoCIE10 = CodigoCIE10;
            this.form.TratamientosAlt[idx].New = true;
        },
        rmIntervencionAlt(index) {
            this.form.TratamientosAlt.splice(index, 1);
        },
        clearIntervencionAlt(index) {
            this.form.TratamientosAlt[index].IdProducto = null;
            this.form.TratamientosAlt[index].Codigo = null;
            this.form.TratamientosAlt[index].CodigoCIE10 = null;
            this.form.TratamientosAlt[index].Descripcion = null;
        },
    },
};
</script>
<style scoped>
.v-radio>>>label {
    margin-bottom: 0 !important;
}
</style>
