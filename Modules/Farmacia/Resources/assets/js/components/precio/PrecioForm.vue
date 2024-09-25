<template>
    <CDataForm dialogWidth="40rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template #title.prepend>
            <span class="headline">
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>
        <template v-slot:body>
            <v-row dense>
                <!-- <v-col cols="6">
                    <v-text-field label="Código" hide-details="auto" dense outlined clearable v-model="form.Codigo"
                        maxlength="50" :readonly="readonly" :loading="form.busy"
                        :error-messages="form.errors.get('Codigo')">
                    </v-text-field>
                </v-col> -->
                <v-col cols="6">
                    <CatalogoBienesInsumosField clearable returnObject ref="catalogoFieldRef"
                        v-model="form.Codigo" :loading="form.busy" :readonly="readonly"
                        :errorMessages="form.errors.get('Codigo') || form.errors.get('IdProducto')"
                        @keydown:enter="searchCatalogo()" @change="searchCatalogo()"
                        @handleItem="handleCatalogo" @click:clear="clearCatalogo()">
                    </CatalogoBienesInsumosField>
                </v-col>
          


                <v-col cols="6">
                    <v-text-field label="Precio Compra" hide-details="auto" dense outlined clearable maxlength="11"
                        v-model="form.PrecioCompra" :readonly="readonly" :loading="form.busy"
                        :error-messages="form.errors.get('PrecioCompra')">
                    </v-text-field>
                </v-col>
                <!-- <v-col cols="12">
                    <v-text-field label="Nombre" hide-details="auto" dense outlined clearable maxlength="11"
                        v-model="form.Nombre" :readonly="readonly" :loading="form.busy"
                        :error-messages="form.errors.get('Nombre')">
                    </v-text-field>
                </v-col> -->
                <!-- <v-col cols="6">
                    <v-checkbox v-model="form.IdEstado" :label="form.IdEstado ? 'ACTIVO' : 'INACTIVO'" dense
                        :color="form.IdEstado ? 'success' : 'error'" class="custom-checkbox" hide-details></v-checkbox>
                </v-col> -->
                <!-- <v-col cols="12">
                    <v-card outlined>
                        <v-card-subtitle class="py-2">
                            REGENERAR SALDOS AUTOMÁTICAMENTE
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <hr class="my-0">
                        <v-card-text>
                            <v-row dense>
                                <v-col cols="6">
                                    <v-autocomplete label="DÍAS" hide-details="auto" dense outlined multiple clearable
                                        v-model="form.RegenerarDias" :items="meta['dias']" :loading="form.busy"
                                        :error-messages="form.errors.get('RegenerarDias')">
                                    </v-autocomplete>
                                </v-col>
                                <v-col cols="6">
                                    <v-row dense>
                                        <v-col cols="12">
                                            <v-text-field label="Hora inicio del proceso" hide-details="auto" dense
                                                outlined clearable type="time" v-model="form.RegenerarHora"
                                                :readonly="readonly" :loading="form.busy" v-mask="'##:##'"
                                                :error-messages="form.errors.get('RegenerarHora')">
                                            </v-text-field>
                                        </v-col>
                                        <v-col cols="12">
                                            <v-autocomplete label="Estado actual" hide-details="auto" dense outlined
                                                disabled v-model="form.RegenerarEstado" :loading="form.busy"
                                                :items="meta['estadosRegeneracion']"
                                                :error-messages="form.errors.get('RegenerarEstado')">
                                            </v-autocomplete>
                                        </v-col>
                                    </v-row>
                                </v-col>
                            </v-row>
                        </v-card-text>
                        <v-card-actions>
                            <v-alert type="error" dense>El sistema no permitirá registrar <b>NI, NS, VENTAS,
                                    INTERVENCIONES SANITARIAS, SALIDA DE DONACIONES</b> hasta que se termine el
                                proceso <b>REGENERAR SALDOS</b></v-alert>
                        </v-card-actions>
                    </v-card>
                </v-col> -->
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions } from "vuex";
import CatalogoBienesInsumosField from './CatalogoBienesInsumosField.vue'



export default {
    components: {
        CatalogoBienesInsumosField,
    },
    data: () => ({
        tab: 'tab-1',
        title: "FORMULARIO PRECIOS HISTÓRICOS",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/precio",
        srv_id: null,
        meta: [],
        form: new Form({
            IdAlmacen: null,
            Descripcion: null,
            IdTipoLocales: null,
            IdTipoSuministro: null,
            IdEstado: true,
            CodigoSISMED: null,
            RegenerarDias: null,
            RegenerarHora: null,
            RegenerarEstado: null,
            Codigo: null,
            Nombre: null,
            PrecioCompra: null,
            // CatalogoBienesInsumosField: []

        }),
    }),
    computed: {
        icon() {
            return this.action === 'create' ? 'mdi-file-plus' : 'mdi-pencil';
        },
        readonly() {
            return this.action === 'read' || this.action === 'delete';
        },
        isCreate() {
            return this.action === 'create';
        },
    },
    mounted() {
        this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.form.IdAlmacen = this.idFarmVentaDefault;
        },
        openForm(action = 'create', data) {
            this.action = action;
            this.dialog = true;
            if (data) {
                this.form.fillMatch(data);
                // this.findVenta(data.MovNumero);
            }
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
            this.tab = 'tab-1';
        },
        clearCatalogo() {
            this.form.Codigo = null;
            this.form.IdProducto = null;
        },
        handleCatalogo(item) {
            this.form.IdProducto = item.IdProducto;
            this.form.Codigo = item.Codigo;
            this.form.Nombre = item.Nombre;
        },
        async searchCatalogo() {
            if (this.isNull(this.form.Codigo) || this.$refs.catalogoFieldRef.searched) return;
            this.clearPaciente();
            await this.$refs.catalogoFieldRef.search()
        },
        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?"))
                    return;
                if (this.action === 'create') {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", data);
                } else if (this.action === 'delete') {
                    let { data } = await this.form.delete(this.apiUrl + '/' + this.form.IdAlmacen);
                    this.$emit("event:success", data);
                } else {
                    let { data } = await this.form.put(this.apiUrl + '/' + this.form.IdAlmacen);
                    this.$emit("event:success", data);
                }
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            }
            catch (error) {
                this.$toast2('error', error);
            }
        },
        async getResources() {
            let { data } = await this.fetchCommon('getMetaDependenciaForm');
            this.meta = data;
        },
    },
}
</script>
<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.pt-0-fix>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}

.fix-check-lbl>>>label {
    margin-bottom: 20px !important;
}

.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}

.custom-radio>>>label {
    margin-bottom: 0 !important;
}

.custom-label {
    margin-left: 30px;
    margin-top: 8px;
    font-size: 16px;
    display: block;
}
</style>
