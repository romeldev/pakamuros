<template>
    <v-dialog v-model="dialog" width="90rem" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="form.busy">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12">
                        <v-text-field dense outlined label="Solucion" v-model="form.Solucion" hide-details="auto"
                            :error="form.errors.has('Solucion')" :error-messages="form.errors.get('Solucion')" />
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-autocomplete dense outlined label="Via Administración" :items="meta.vias"
                            v-model="form.IdViaAdministracion" hide-details="auto"
                            :error="form.errors.has('IdViaAdministracion')"
                            :error-messages="form.errors.get('IdViaAdministracion')" :readonly="form.busy">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-text-field dense outlined type="number" label="Dosis" v-model="form.DosisUnitaria"
                            hide-details="auto" :error="form.errors.has('DosisUnitaria')"
                            :error-messages="form.errors.get('DosisUnitaria')" />
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-text-field dense outlined label="Unidad Medida" v-model="form.UnidadMedida"
                            hide-details="auto" :error="form.errors.has('UnidadMedida')"
                            :error-messages="form.errors.get('UnidadMedida')" />
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-autocomplete dense outlined label="Frecuencia" :items="meta.frecuencias"
                            v-model="form.IdFrecuencia" hide-details="auto" :error="form.errors.has('IdFrecuencia')"
                            @change="changeFrecuencia" :error-messages="form.errors.get('IdFrecuencia')"
                            :readonly="form.busy">
                        </v-autocomplete>
                    </v-col>
                    <v-col v-if="form.IdFrecuencia === 1" cols="12" md="8">
                        <v-text-field dense outlined label="Frecuencia Personalizada"
                            v-model="form.FrecuenciaPersonalizada" hide-details="auto"
                            :error="form.errors.has('FrecuenciaPersonalizada')"
                            :error-messages="form.errors.get('FrecuenciaPersonalizada')" />
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-text-field dense outlined label="Duración" v-model="form.DuracionTratamiento"
                            hide-details="auto" :error="form.errors.has('DuracionTratamiento')"
                            :error-messages="form.errors.get('DuracionTratamiento')" />
                    </v-col>
                    <v-col cols="12">
                        <table width="100%">
                            <thead>
                                <tr>
                                    <th colspan="4">
                                        <h5>INSUMOS QUE COMPONEN LA SOLUCIÓN</h5>
                                    </th>
                                    <th class="text-right">
                                        <v-btn x-small color="primary" rounded @click="addClearInsumo()"
                                            :disabled="form.busy">
                                            <v-icon left>mdi-plus</v-icon>
                                            Nuevo
                                        </v-btn>
                                    </th>
                                </tr>
                                <tr>
                                    <th width="60%">Insumo</th>
                                    <th width="10%">Unidad</th>
                                    <th width="10%">Cantidad</th>
                                    <th width="10%">Precio</th>
                                    <th width="10%">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in form.Insumos" :key="index">
                                    <td>
                                        <VSelectMedicamento v-model="form.Insumos[index].Insumo"
                                            :ref="`insRef${index}`" :IdTipoFinanciamiento="1" top :readonly="form.busy"
                                            @click:item="handleInsumo($event, index)" @click:clear="clearInsumo(index)"
                                            :search="isNull(form.Insumos[index].IdInsumo)" />
                                    </td>
                                    <td>
                                        <v-text-field dense outlined v-model="form.Insumos[index].Unidad"
                                            hide-details="auto" tabindex="-1" />
                                    </td>
                                    <td>
                                        <v-text-field dense outlined type="number" @keydown.enter="addClearInsumo()"
                                            :ref="`cantRef${index}`" v-model="form.Insumos[index].Cantidad"
                                            hide-details="auto" :error="form.errors.has(`Insumos.${index}.Cantidad`)"
                                            :error-messages="form.errors.get(`Insumos.${index}.Cantidad`)" />
                                    </td>
                                    <td>
                                        <v-text-field dense outlined v-model="form.Insumos[index].Precio"
                                            hide-details="auto" :readonly="true" tabindex="-1" />
                                    </td>
                                    <td>
                                        <v-btn icon small @click="clearInsumo(index)" :disabled="form.busy">
                                            <v-icon>mdi-close</v-icon>
                                        </v-btn>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="form.busy">CREAR</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'"
                    :loading="form.busy">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="form.busy">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import VSelectMedicamento from '../VSelectMedicamento.vue';
export default {
    components: {
        VSelectMedicamento
    },
    data: () => ({
        icon: 'mdi-table',
        title: 'SOLUCIONES',
        action: 'create',
        dialog: false,
        apiResource: '/enfermeria/kardex',
        meta: new Object(),
        form: new Form({
            IdSolucion: null,
            IdSeguimiento: null,
            Solucion: null,
            IdViaAdministracion: null,
            DosisUnitaria: null,
            UnidadMedida: null,
            IdFrecuencia: null,
            DuracionTratamiento: null,
            Insumos: [],
        })
    }),
    created() {
        this.fetchMeta();
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        open(action = "create", data) {
            this.action = action;
            this.dialog = true;
            if (data) {
                this.form.fillMatch(data);
                this.find(data.IdSeguimiento);
            }
        },
        close() {
            this.clear();
            this.dialog = false;
        },
        async submit() {
            try {
                if (
                    this.action === "delete" &&
                    !confirm("¿Está seguro de eliminar este registro?")
                )
                    return;
                if (this.action === "create") {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", data, this.action);
                } else if (this.action === "delete") {
                    let { data } = await this.form.delete(
                        `${this.apiUrl}/${this.form.IdSeguimiento}`
                    );
                    this.$emit("event:success", data, this.action);
                } else if (this.action === "edit") {
                    let { data } = await this.form.put(
                        `${this.apiUrl}/${this.form.IdSeguimiento}`
                    );
                    this.$emit("event:success", data, this.action);
                }
                this.$toast("success", "Operación realizada con éxito");
                this.close();
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async find(id) {
            try {
                let { data } = await this.form.get(`${this.apiUrl}/${id}`);
                this.form.fillMatch(data);
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async fetchMeta() {
            try {
                let { data } = await this.$fetchCommon('/enfermeria/common', 'metaKardexSoluciones');
                this.meta = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        changeFrecuencia() {
            this.form.FrecuenciaPersonalizada = null;
        },
        async focusDetail(index) {
            await this.$nextTick();
            const insRef = this.$refs[`insRef${index}`];
            Array.isArray(insRef) ? insRef[0].focus() : insRef.focus();
            this.form.Insumos[index].Insumo = null;
        },
        addClearInsumo() {
            let index = this.form.Insumos.length;
            this.form.Insumos.push({
                IdInsumo: null,
                Insumo: null,
                Cantidad: null,
                Unidad: null,
            });
            this.focusDetail(index);
        },
        clearInsumo(index) {
            this.form.Insumos[index].IdInsumo = null;
            this.form.Insumos[index].Insumo = null;
            this.form.Insumos[index].Precio = null;
            this.form.Insumos[index].Cantidad = null;
            this.form.Insumos[index].Unidad = null;
        },
        async handleInsumo(item, index) {
            this.form.Insumos[index].IdInsumo = item.IdProducto;
            this.form.Insumos[index].Insumo = item.Nombre;
            this.form.Insumos[index].Precio = item.Precio;
            this.form.Insumos[index].Cantidad = null;
            this.form.Insumos[index].Unidad = item.FormaFarmaceutica;
            await this.$nextTick();
            const insRef = this.$refs[`cantRef${index}`];
            Array.isArray(insRef) ? insRef[0].focus() : insRef.focus();
        },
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
