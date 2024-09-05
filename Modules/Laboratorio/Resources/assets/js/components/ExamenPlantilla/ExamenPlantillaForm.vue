<template>
    <CDataForm :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false" :dialog="dialog"
        :action="action" @click:close="closeForm()" @click:submit="submit" fullscreen>
        <template v-slot:body>
            <v-row dense>
                <v-col cols="12">
                    <v-row dense>
                        <v-col cols="12" md="6">
                            <v-text-field label="Nombre" hide-details="auto" v-model="form.Descripcion"
                                :loading="form.busy" :error-messages="form.errors.get('Descripcion')" outlined dense />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select label="ÁREA LABORATORIO" hide-details="auto" :items="meta['areas']"
                                v-model="form.IdAreaLaboratorio" :loading="form.busy"
                                :error-messages="form.errors.get('IdAreaLaboratorio')" outlined dense />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field label="Codito CPT" hide-details="auto" v-model="form.Codigo"
                                :loading="form.busy" :error-messages="form.errors.get('Codigo')" outlined dense />
                        </v-col>
                        <v-col cols="12" md="4">
                            <VueSwitch v-model="form.Activo" labelFalse="INACTIVO" labelTrue="ACTIVO" />
                        </v-col>
                        <v-col cols="12" md="4">
                            <VueSwitch v-model="form.Confidencial" labelFalse="NO" labelTrue="CONFIDENCIAL" />
                        </v-col>
                        <v-col cols="12" md="4">
                            <VueSwitch v-model="form.Automatico" labelFalse="NO" labelTrue="RESULTADO AUTOMATICO" />
                        </v-col>
                        <v-col cols="12" md="6">
                            <v-select label="PERTENECE A" hide-details="auto" :items="_parents" v-model="form.ParentsId"
                                :loading="form.busy" multiple :error-messages="form.errors.get('ParentsId')" outlined
                                dense clearable />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-text-field label="Prioridad" hide-details="auto" v-model="form.Prioridad" v-mask="'###'"
                                :loading="form.busy" :error-messages="form.errors.get('Prioridad')" outlined dense />
                        </v-col>
                        <v-col cols="12" md="3">
                            <v-select label="REPORTE PERSONALIZADO" hide-details="auto" :items="meta['customViews']"
                                v-model="form.CustomView" :loading="form.busy"
                                :error-messages="form.errors.get('CustomView')" outlined dense />
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" v-if="!esPlantilla">
                    <table width="100%">
                        <thead>
                            <tr>
                                <th colspan="8" class="text-center">
                                    <VSelectPrueba outlined v-model="form.PruebaSelected" ref="pruebaLab"
                                        :readonly="readonly" @click:item="handlePruebaLab($event)"
                                        @click:clear="clearPruebaLab()" label="PRUEBA A CARGAR"
                                        :search="isNull(form.IdPruebaSelected)" />
                                </th>
                            </tr>
                            <tr>
                                <th colspan="8" class="text-center">PRUEBAS DE LABORATORIO</th>
                            </tr>
                            <tr>
                                <th width="5%" class="text-center">Orden</th>
                                <th width="5%" class="text-center">Id</th>
                                <th>Nombre</th>
                                <th width="5%" class="text-center">Medida</th>
                                <th width="10%" class="text-center">Valor Referencial</th>
                                <th width="5%" class="text-center">Tipo Campo</th>
                                <th>Datos Seleccionables</th>
                                <th width="2%"></th>
                            </tr>
                        </thead>
                        <draggable v-model="form.Pruebas" tag="tbody">
                            <tr v-for="(prueba, index) in form.Pruebas" :key="index">
                                <td class="text-center">{{ index + 1 }}</td>
                                <td class="text-center">{{ prueba.IdPruebaPlantilla }}</td>
                                <td>{{ prueba.Descripcion }}</td>
                                <td class="text-center">{{ prueba.Medida }}</td>
                                <td class="text-center">
                                    <div v-if="prueba.TieneValorReferencial">{{ getValorReferencial(prueba) }}</div>
                                    <ul type=”A” v-if="prueba.TieneValRefDet">
                                        <li v-for="(vrd, i) in prueba.ValRefDet" :key=i v-text="formatRefDet(vrd)"></li>
                                    </ul>
                                </td>
                                <td class="text-center">{{ prueba.TipoCampoText }}</td>
                                <td>
                                    <v-chip v-for="(row, key) in prueba.DatosCombo" :key="key" class="mr-2"
                                        color="primary" x-small outlined>
                                        {{ row }}
                                    </v-chip>
                                </td>
                                <td class="text-center">
                                    <v-btn icon x-small @click="form.Pruebas.splice(index, 1)" color="error">
                                        <v-icon>mdi-close</v-icon>
                                    </v-btn>
                                </td>
                            </tr>
                        </draggable>
                        <tfoot v-if="form.errors.has('Pruebas')">
                            <tr>
                                <td colspan="8" class="text-center">
                                    <ErrorsMsg :errors="form.errors.get('Pruebas')" />
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import draggable from 'vuedraggable'
import VSelectPrueba from "./VSelectPrueba";
export default {
    components: { draggable, VSelectPrueba },
    data: () => ({
        title: "FORMULARIO DE EXAMEN",
        apiUrl: "/lab/plantilla/examen",
        dialog: false,
        action: "create",
        meta: [],
        esPlantilla: false,
        form: new Form({
            IdExamenPlantilla: null,
            Descripcion: null,
            Codigo: null,
            Activo: true,
            Confidencial: false,
            IdAreaLaboratorio: null,
            ParentsId: [],
            Pruebas: [],
            Child: true,
            Prioridad: 0,
            Automatico: false,
            CustomView: null,
            IdPruebaSelected: null,
            PruebaSelected: null,
        }),
    }),
    computed: {
        readonly() {
            return this.action === 'delete';
        },
        isCreate() {
            return this.action === 'create';
        },
        _parents() {
            if (!this.meta.parents) return [];
            if (!this.isCreate) return this.meta.parents;
            return this.meta.parents.filter(item => !item.disabled);
        }
    },
    mounted() {
        this.getMeta();
    },
    methods: {
        openForm(action = 'create', esPlantilla = true, data) {
            this.dialog = true;
            this.action = action;
            this.esPlantilla = esPlantilla;
            this.form.Child = !esPlantilla;
            if (data) {
                this.form.fill(data);
                this.find(data.IdExamenPlantilla);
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
                this.form.id = this.form.IdExamenPlantilla;
                let { data } = await this.form.req(this.apiUrl, this.action);
                this.$emit("event:success", data);
                this.$toast2('success', "Operación realizada con éxito");
                this.closeForm();
            } catch (error) {
                this.$toast('error', error);
            }
        },
        async getMeta() {
            try {
                let params = { service: 'getMetaCRUDExamenPlantilla' };
                let { data } = await axios.get('/laboratorio/common', { params })
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        getValorReferencial(item) {
            let tipoValorReferencial = item.TipoValorReferencial;
            let _msg = "";
            switch (tipoValorReferencial) {
                case "rango":
                    _msg = `General: ${item.MinimoValorReferencial} A ${item.MaximoValorReferencial}`;
                    return _msg;
                    break;
                case "menorQue":
                    _msg = `General: < ${item.MaximoValorReferencial}`;
                    return _msg;
                    break;
                case "mayorQue":
                    _msg = `General: ${item.MinimoValorReferencial} <`;
                    return _msg;
                    break;

                default:
                    return "";
                    break;
            }
        },
        handlePruebaLab(item) {
            let index = this.form.Pruebas.findIndex(x => x.IdPruebaPlantilla === item.IdPruebaPlantilla);
            if (index === -1) {
                this.form.Pruebas.push(item);
            } else {
                this.$toast2('warning', 'La prueba ya se encuentra en la lista');
            }
        },
        clearPruebaLab() {
            this.form.PruebaSelected = null;
            this.$refs.pruebaLab.focus();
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

table th {
    border: 1px solid #ddd;
}

tr th,
tr td {
    border: 1px solid #ddd;
    padding: 2px;
}

tr:nth-child(even) {
    background-color: #f2f2f2;
}
</style>
