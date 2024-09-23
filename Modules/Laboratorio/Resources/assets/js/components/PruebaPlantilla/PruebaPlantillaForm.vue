<template>
    <CDataForm :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false" :dialog="dialog"
        :action="action" @click:close="closeForm()" @click:submit="submit" fullscreen>
        <template v-slot:body>
            <v-row dense>
                <v-col cols="12" md="9">
                    <v-row dense>
                        <v-col cols="12" md="8">
                            <v-text-field label="Descripción" hide-details="auto" v-model="form.Descripcion"
                                :loading="form.busy" :error-messages="form.errors.get('Descripcion')" outlined dense />
                        </v-col>
                        <v-col cols="12" md="2">
                            <v-text-field label="Método" hide-details="auto" v-model="form.Metodo" :loading="form.busy"
                                :error-messages="form.errors.get('Metodo')" outlined dense />
                        </v-col>
                        <v-col cols="12" md="2">
                            <VueSwitch labelFalse="Inactivo" labelTrue="Activo" v-model="form.Estado" />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select label="Tipo Respuesta" hide-details="auto" :items="tiposCampo"
                                v-model="form.TipoCampo" :loading="form.busy"
                                :error-messages="form.errors.get('TipoCampo')" outlined dense />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field label="Unidad Medida" hide-details="auto" v-model="form.Medida"
                                :loading="form.busy" :error-messages="form.errors.get('Medida')" outlined dense />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field label="Prioridad" hide-details="auto" v-model="form.Orden"
                                :loading="form.busy" type="number" hint="*El sistema ordenara las pruebas de mayor a menor prioridad
                                        al momento de ingresar resultados" :error-messages="form.errors.get('Orden')"
                                outlined dense />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field label="Codigo Interno" hide-details="auto" v-model="form.CodigoInterno"
                                :loading="form.busy" :error-messages="form.errors.get('CodigoInterno')" outlined dense />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field label="Opciones a mostrar en tipo de respuesta Opciones" hide-details="auto" :disabled="!showOptions"
                                v-model="form.DatosCombo" hint="*Cada opción debe estar separada de una coma"
                                :loading="form.busy" :error-messages="form.errors.get('DatosCombo')" outlined dense />
                        </v-col>
                        <v-col cols="12">
                            <v-text-field
                                label="Clave Interfazado(Identificador compuesto de los parametros que hacen unico una prueba NOMBRE-MEDIDA en el equipo de laboratorio)"
                                hide-details="auto" v-model="form.ClaveInterfazado" :loading="form.busy"
                                :error-messages="form.errors.get('ClaveInterfazado')" min="1" max="50" outlined dense />
                        </v-col>
                        <v-col cols="12" v-if="showReferencial">
                            <v-card outlined elevation="0">
                                <v-card-title>
                                    <span class="headline">VALORES REFERENCIALES</span>
                                </v-card-title>
                                <v-card-text>
                                    <v-row dense>
                                        <v-col cols="12" md="3">
                                            <v-checkbox v-model="form.TieneValorReferencial" class="fix-checkbox"
                                                label="TIENE REFERENCIAL" hide-details @change="showReferencial" />
                                        </v-col>
                                        <v-col cols="12" md="3">
                                            <v-select label="TIPO REFERENCIAL" hide-details="auto"
                                                :items="tiposValorReferencial" v-model="form.TipoValorReferencial"
                                                :loading="form.busy" :disabled="!form.TieneValorReferencial"
                                                :error-messages="form.errors.get('TipoValorReferencial')" outlined
                                                dense />
                                        </v-col>
                                        <v-col cols="12" md="3">
                                            <v-text-field label="MINIMO" type="number" hide-details="auto"
                                                :disabled="disableMinValRef(form.TieneValorReferencial, form.TipoValorReferencial, () => form.MinimoValorReferencial = null)"
                                                v-model="form.MinimoValorReferencial" :loading="form.busy"
                                                :error-messages="form.errors.get('MinimoValorReferencial')" outlined
                                                dense />
                                        </v-col>
                                        <v-col cols="12" md="3">
                                            <v-text-field label="MAXIMO" type="number" hide-details="auto"
                                                :disabled="disableMaxValRef(form.TieneValorReferencial, form.TipoValorReferencial, () => form.MaximoValorReferencial = null)"
                                                v-model="form.MaximoValorReferencial" :loading="form.busy"
                                                :error-messages="form.errors.get('MaximoValorReferencial')" outlined
                                                dense />
                                        </v-col>
                                        <!-- VALORES REFERENCIALES DETALLADOS -->
                                        <v-col cols="12" md="3">
                                            <v-checkbox v-model="form.TieneValRefDet" class="fix-checkbox"
                                                label="TIENE REFERENCIAL DETALLADO" hide-details
                                                @change="showReferencial" />
                                        </v-col>
                                        <v-col cols="12" md="2">
                                            <v-select label="TIPO" hide-details="auto" :items="tiposReferenciales"
                                                v-model="tipoRefDetSelected" :loading="form.busy"
                                                :disabled="!form.TieneValRefDet"
                                                :error-messages="form.errors.get('TipoValorReferencial')" outlined
                                                dense />
                                        </v-col>
                                        <v-col cols="12" md="2">
                                            <v-select label="TIPO REFERENCIAL" hide-details="auto"
                                                :items="tiposValorReferencial" v-model="tipoValRefDetSelected"
                                                :loading="form.busy" :disabled="!form.TieneValRefDet"
                                                :error-messages="form.errors.get('TipoValorReferencial')" outlined
                                                dense />
                                        </v-col>
                                        <v-col cols="12" md="2">
                                            <v-text-field label="MINIMO" type="number" hide-details="auto"
                                                :disabled="disableMinValRef(form.TieneValRefDet, tipoValRefDetSelected, () => minValRefDet = null)"
                                                v-model="minValRefDet" :loading="form.busy"
                                                :error-messages="form.errors.get('minValRefDet')" outlined dense />
                                        </v-col>
                                        <v-col cols="12" md="2">
                                            <v-text-field label="MAXIMO" type="number" hide-details="auto"
                                                :disabled="disableMaxValRef(form.TieneValRefDet, tipoValRefDetSelected, () => maxValRefDet = null)"
                                                v-model="maxValRefDet" :loading="form.busy"
                                                :error-messages="form.errors.get('maxValRefDet')" outlined dense />
                                        </v-col>
                                        <v-col cols="12" md="1">
                                            <v-btn color="success" fab x-small @click="addRefVal"
                                                :disabled="!checkAddRef">+</v-btn>
                                        </v-col>
                                        <v-col cols="12">
                                            <table v-if="form.ValRefDet" width="100%">
                                                <tr v-for="(item, i) in form.ValRefDet" :key="i">
                                                    <td class="text-center">{{ formatRef(item) }}</td>
                                                    <td width="10%" class="text-center">
                                                        <v-btn color="error" class="mr-4" icon x-small
                                                            @click="remRefVal(item.id)" title="ELIMINAR">
                                                            <v-icon>mdi-close</v-icon>
                                                        </v-btn>
                                                    </td>
                                                </tr>
                                            </table>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" md="3">
                    <table>
                        <thead>
                            <tr>
                                <th>*Pruebas similares ya registradas:</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(prue, i) in itemsSimilares" :key="i">
                                <td class="red--text">
                                    {{ `${Math.round(prue.per)}% - ${prue.nombre}` }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import VueSwitch from '../../../../../../../resources/js/components/common/VueSwitch.vue';

export default {
    data: () => ({
        title: "FORMULARIO DE PRUEBA",
        apiUrl: "/lab/plantilla/prueba",
        dialog: false,
        action: "create",
        meta: [],
        form: new Form({
            IdPruebaPlantilla: null,
            Descripcion: null,
            Metodo: null,
            Medida: null,
            Orden: 1,
            Estado: true,
            TieneValorReferencial: false,
            TipoValorReferencial: null,
            MinimoValorReferencial: null,
            MaximoValorReferencial: null,
            TieneValRefDet: false,
            ValRefDet: null,
            TipoCampo: "number",
            DatosCombo: null,
            IdEmpleado: null,
            ClaveInterfazado: null,
            CodigoInterno: null,
        }),
        tipoRefDetSelected: null,
        tipoValRefDetSelected: null,
        minValRefDet: null,
        maxValRefDet: null,
        tiposCampo: [
            { value: "number", text: "Numero" },
            { value: "string", text: "Texto corto" },
            { value: "text", text: "Texto largo" },
            { value: "combo", text: "Opciones" },
        ],
        tiposValorReferencial: [
            { value: "rango", text: "rango" },
            { value: "menorQue", text: "Menor qué" },
            { value: "mayorQue", text: "Mayor qué" },
        ],
        tiposReferenciales: [
            { value: "adulto", text: "Adultos" },
            { value: "hombre", text: "Hombres" },
            { value: "mujer", text: "Mujeres" },
            { value: "neonato", text: "Recien nacidos" },
            { value: "niño", text: "Niños" },
        ]
    }),
    computed: {
        showOptions() {
            if (this.form.TipoCampo === 'combo') return true;
            this.form.DatosCombo = null;
            return false;
        },
        showReferencial() {
            if (this.form.TipoCampo === 'number') return true;
            this.form.TieneValorReferencial = false;
            this.form.TipoValorReferencial = null;
            this.form.MinimoValorReferencial = null;
            this.form.MaximoValorReferencial = null;
            this.form.ValRefDet = null;
            return false;
        },
        checkAddRef() {
            if (!this.form.TieneValRefDet || !this.tipoRefDetSelected) return false;
            const min = parseFloat(this.minValRefDet);
            const max = parseFloat(this.maxValRefDet);
            switch (this.tipoValRefDetSelected) {
                case "rango":
                    if (min < max) return true;
                    else return false;
                case "menorQue":
                    if (max > 0) return true
                    else return false;
                case "mayorQue":
                    if (min) return true;
                    else return false;
                default:
                    return false;
            }
        },
        itemsSimilares() {
            if (!this.meta['pruebas']) return [];
            let _lista = [];
            this.meta['pruebas'].forEach((element) => {
                let per = this.similarity(this.form.Descripcion, element.text);
                per = per * 100;
                if (per > 45) {
                    let _item = { per: per, nombre: element.text };
                    _lista.push(_item);
                }
            });
            _lista.sort(function (a, b) {
                return b.per - a.per;
            });
            return _lista;
        },
    },
    mounted() {
        this.getMeta();
    },
    methods: {
        openForm(action = 'create', data) {
            this.dialog = true;
            this.action = action;
            if (data) {
                this.form.fill(data);
                // this.find(data.IdPrueba);
            }
        },
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
        },
        async find(id) {
            try {
                let { data } = await this.form.get(`${this.apiUrl}/${id}`);
                this.form.fillMatch(data);
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?")) return;
                this.form.id = this.form.IdPruebaPlantilla;
                let { data } = await this.form.req(this.apiUrl, this.action);
                this.$emit("event:success", data);
                this.$toast2('success', "Operación realizada con éxito");
                this.closeForm();
            } catch (error) {
                this.$toast('error', error);
            }
        },
        disableMinValRef(require, tipo, dispatch) {
            if (require && tipo != 'menorQue') return false;
            dispatch();
            return true;
        },
        disableMaxValRef(require, tipo, dispatch) {
            if (require && tipo != 'mayorQue') return false;
            dispatch()
            return true;
        },
        async getMeta() {
            try {
                let params = { service: 'getMetaPruebaPlantilla' };
                let { data } = await axios.get('/laboratorio/common', { params })
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        addRefVal() {
            let temp = {
                id: this.tipoRefDetSelected,
                tipo: this.tipoValRefDetSelected,
                min: this.minValRefDet,
                max: this.maxValRefDet
            }
            if (this.form.ValRefDet == null) {
                this.form.ValRefDet = [temp];
            } else {
                this.form.ValRefDet.push(temp);
            }
            let index = this.tiposReferenciales.findIndex((item) => item.value == this.tipoRefDetSelected);
            if (index >= 0) {
                this.tiposReferenciales.splice(index, 1);
                this.tipoRefDetSelected = this.tipoValRefDetSelected = this.minValRefDet = this.maxValRefDet = null;
            }
        },
        remRefVal(id) {
            let foundIndex = this.form.ValRefDet.findIndex(
                (x) => x.id === id
            );
            if (foundIndex >= 0) {
                this.form.ValRefDet.splice(foundIndex, 1);
                if (this.form.ValRefDet.length === 0) {
                    this.form.ValRefDet = null;
                }
            }
        },
        formatRef(item) {
            let _msg = "";
            switch (item.tipo) {
                case "rango":
                    _msg = `${item.id}: ${item.min} - ${item.max}`;
                    break;
                case "menorQue":
                    _msg = `${item.id}: < ${item.max}`;
                    break;
                case "mayorQue":
                    _msg = `${item.id}: ${item.min} <`;
                    break;

                default:
                    _msg = `error`;
                    break;
            }
            return _msg;
        },
        editDistance(s1, s2) {
            s1 = s1.toLowerCase();
            s2 = s2.toLowerCase();

            var costs = new Array();
            for (var i = 0; i <= s1.length; i++) {
                var lastValue = i;
                for (var j = 0; j <= s2.length; j++) {
                    if (i == 0) costs[j] = j;
                    else {
                        if (j > 0) {
                            var newValue = costs[j - 1];
                            if (s1.charAt(i - 1) != s2.charAt(j - 1))
                                newValue =
                                    Math.min(Math.min(newValue, lastValue), costs[j]) + 1;
                            costs[j - 1] = lastValue;
                            lastValue = newValue;
                        }
                    }
                }
                if (i > 0) costs[s2.length] = lastValue;
            }
            return costs[s2.length];
        },
        similarity(s1, s2) {
            if (this.isNull(s1) || this.isNull(s2)) return 0;
            var longer = s1;
            var shorter = s2;
            if (s1.length < s2.length) {
                longer = s2;
                shorter = s1;
            }
            var longerLength = longer.length;
            if (longerLength == 0) {
                return 1.0;
            }
            return (
                (longerLength - this.editDistance(longer, shorter)) /
                parseFloat(longerLength)
            );
        },
    }
}
</script>
<style scoped>
.fix-checkbox {
    margin-top: 0px !important;
}

table {
    border-collapse: collapse;
    width: 100%;
}

table,
th,
td {
    border: 1px solid rgb(197, 197, 197);
}
</style>
