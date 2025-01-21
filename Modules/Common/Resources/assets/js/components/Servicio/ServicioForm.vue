<template>
    <v-dialog v-model="dialog" width="800" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined :loading="loading">
        <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="12" md="12">
                        <v-autocomplete :loading="loadingMeta" :items="meta.tipoServicioOptions" label="Tipo de Servicio"
                            hide-details="auto" v-model="form.IdTipoServicio"
                            :error="form.errors.has('IdTipoServicio')" :clearable="clearable" :readonly="readonly"
                            :error-messages="form.errors.get('IdTipoServicio')"
                            dense outlined>
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-autocomplete :loading="loadingMeta" :items="meta.departamentosHospitalOptions"
                            label="Departamento" hide-details="auto" v-model="form.IdDepartamento"
                            :error="form.errors.has('IdDepartamento')" :clearable="clearable" :readonly="readonly"
                            :error-messages="form.errors.get('IdDepartamento')"
                            dense outlined>
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="6" sm="6" md="6">
                        <v-autocomplete :loading="loadingMeta" :items="_upsDepartamentoOptions" label="Ups"
                            hide-details="auto" v-model="form.IdUps"
                            :error="form.errors.has('IdUps')" :clearable="clearable" :readonly="readonly"
                            :error-messages="form.errors.get('IdUps')"
                            dense outlined>
                            <template v-slot:item="{ item }">
                                <strong>{{ item.CodigoSuSalud }} - {{ item.text }}</strong>
                            </template>
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="12" md="6">
                        <v-autocomplete :loading="loadingMeta" :items="_servicioCatalogoOptions" label="Categoría de Servicio"
                            hide-details="auto" v-model="form.IdServicioCatalogo"
                            :error="form.errors.has('IdServicioCatalogo')" :clearable="clearable" :readonly="readonly"
                            :error-messages="form.errors.get('IdServicioCatalogo')"
                            dense outlined>
                        </v-autocomplete>
                    </v-col>
                    <!-- Nombre del nuevo campo IdUpsHis -->
                    <v-col class="d-flex" cols="12" md="6">
                        <v-autocomplete :loading="loadingMeta" :items="meta.UpsHis" label="UPS HIS"
                            hide-details="auto" v-model="form.IdUpsHis"
                            :error="form.errors.has('IdUpsHis')"
                            :error-messages="form.errors.get('IdUpsHis')"
                            :item-value="'value'"
                            :item-text="'text'"
                            dense outlined>
                        </v-autocomplete>
                    </v-col>
                    <!-- Nombre de Servicio -->
                    <v-col cols="12" md="12">
                        <v-text-field dense outlined type="text" :label="'Nombre de Servicio'" v-model="form.Nombre"
                            hide-details="auto" :error="form.errors.has('Nombre')" :clearable="clearable" :readonly="readonly"
                            :error-messages="form.errors.get('Nombre')"></v-text-field>
                    </v-col>
                    <v-col cols="8" md="6" sm="6">
                        <v-text-field dense outlined type="text" :label="'Piso'" v-model="form.Piso"
                            hide-details="auto" :error="form.errors.has('Piso')" :clearable="clearable" :readonly="readonly"
                            :error-messages="form.errors.get('Piso')"></v-text-field>
                    </v-col>
                    <v-col cols="4" md="6" sm="6">
                        <v-checkbox dense :readonly="action !='edit'"
                            class="custom-checkbox"
                            label="Activo"
                            v-model="form.Estado"
                            hide-details="auto"
                            :error="form.errors.has('Activo')"
                            :error-messages="form.errors.get('Activo')"
                        ></v-checkbox>
                    </v-col>
                    <!-- Servicio Médico -->
                    <v-col cols="6" sm="6" md="6">
                        <v-select :loading="loadingMeta" :items="meta.servicioMedicoOptions" label="Servicio Médico"
                            hide-details="auto" v-model="form.MedicoNoMedico" :clearable="clearable" :readonly="readonly"
                            :error="form.errors.has('MedicoNoMedico')"
                            :error-messages="form.errors.get('MedicoNoMedico')"
                            dense outlined>

                        </v-select>
                    </v-col>
                    <!-- Tiempo Promedio Atención -->
                    <v-col cols="6" sm="6" md="6">
                        <v-text-field dense outlined type="text" :label="'Tiempo Promedio de Atención'"
                            v-model="form.TiempoPromedioAtencion" hide-details="auto"
                            :error="form.errors.has('TiempoPromedioAtencion')" :clearable="clearable" :readonly="readonly"
                            :error-messages="form.errors.get('TiempoPromedioAtencion')"></v-text-field>
                    </v-col>

                        <v-col cols="4" sm="3" md="2">
                            <v-text-field dense outlined type="text" :label="'ID'" readonly v-model="form.EspecialidadCE.IdProductoConsulta"
                                hide-details="auto" :error="form.errors.has('EspecialidadCE.IdProductoConsulta')"
                                @input="handleIdProducto('C')"
                                :error-messages="form.errors.get('EspecialidadCE.IdProductoConsulta')"></v-text-field>
                        </v-col>
                        <v-col cols="6" sm="7" md="3">
                            <v-text-field dense outlined type="text" :label="'Código'" readonly v-model="form.EspecialidadCE.CodigoProductoConsulta"
                                hide-details="auto" :error="form.errors.has('EspecialidadCE.CodigoProductoConsulta')"
                                :error-messages="form.errors.get('EspecialidadCE.CodigoProductoConsulta')"></v-text-field>
                        </v-col>
                        <v-col cols="2" sm="2" md="1">
                            <v-btn fab x-small color="primary" @click="$refs.ProductoForm.open('C')" :disabled="readonly">
                                <v-icon>mdi-plus</v-icon>

                            </v-btn>
                        </v-col>
                        <v-col cols="12" sm="12" md="6">
                            <v-text-field dense outlined type="text" :label="'Producto Consulta'" readonly v-model="form.EspecialidadCE.NombreProductoConsulta"
                                hide-details="auto" :error="form.errors.has('EspecialidadCE.NombreProductoConsulta')"
                                :error-messages="form.errors.get('EspecialidadCE.NombreProductoConsulta')"></v-text-field>
                        </v-col>

                        <v-col cols="4" sm="3" md="2">
                            <v-text-field dense outlined type="text" :label="'ID'" readonly v-model="form.EspecialidadCE.IdProductoInterconsulta"
                                hide-details="auto" :error="form.errors.has('EspecialidadCE.IdProductoInterconsulta')"
                                @input="handleIdProducto('I')"
                                :error-messages="form.errors.get('EspecialidadCE.IdProductoInterconsulta')"></v-text-field>
                        </v-col>
                        <v-col cols="6" sm="7" md="3">
                            <v-text-field dense outlined type="text" :label="'Código'" readonly v-model="form.EspecialidadCE.CodigoProductoInterconsulta"
                                hide-details="auto" :error="form.errors.has('EspecialidadCE.CodigoProductoInterconsulta')"
                                :error-messages="form.errors.get('EspecialidadCE.CodigoProductoInterconsulta')"></v-text-field>
                        </v-col>
                        <v-col cols="2" sm="2" md="1">
                            <v-btn fab x-small color="primary" @click="$refs.ProductoForm.open('I')" :disabled="readonly">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </v-col>
                        <v-col cols="12" sm="12" md="6">
                            <v-text-field dense outlined type="text" :label="'Producto Interconsulta'" readonly v-model="form.EspecialidadCE.NombreProductoInterconsulta"
                                hide-details="auto" :error="form.errors.has('EspecialidadCE.NombreProductoInterconsulta')"
                                :error-messages="form.errors.get('EspecialidadCE.NombreProductoInterconsulta')"></v-text-field>
                        </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
                    :disabled="loadingForm">Crear</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving"
                    :disabled="loadingForm">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
                    :disabled="loadingForm">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
        <ProductoForm ref="ProductoForm" @click:select="selectProducto" />
    </v-dialog>


</template>
<script>
import ProductoForm from './ProductoForm.vue';

export default {
    components:{
        ProductoForm,
    },

    data() {
        return {
            icon: "mdi-store-cog-outline",
            title: "GESTIÓN DE SERVICIOS",
            dialog: false,
            saving: false,
            loading: false,
            loadingForm: false,
            form: new Form({
                Estado: true,
                IdServicio: null,
                Nombre: null,
                IdDepartamento: null,
                TiempoPromedioAtencion: null,
                MedicoNoMedico: null,
                IdServicioCatalogo: null,
                IdUps: null,
                IdUpsHis: null, //nuevo campo para form
                IdTipoServicio: null,
                buscar:null,
                //Tabla Especialidad CE
                EspecialidadCE:{
                    IdEspecialidad: null,
                    IdEspecialidadCE: null,
                    IdProductoConsulta: null,
                    IdProductoInterconsulta: null,
                    CodigoProductoConsulta: null,
                    CodigoProductoInterconsulta: null,
                    NombreProductoConsulta: null,
                    NombreProductoInterconsulta: null,
                },
                Piso: null,


            }),
            meta: {
                departamentosHospitalOptions: [],
                upsDepartamentoOptions: [],
                servicioCatalogoOptions: [],
                tipoServicioOptions: [],
                servicioMedicoOptions: [],
                UpsHis: [], //nuevo autocomplete para meta
            },

            loadingMeta: false,
            loadedMeta: false,
            action: null,
            seleccionar:false,
        };
    },

    computed: {
        _upsDepartamentoOptions() {
            return this.meta.upsDepartamentoOptions.filter(x => x.IdDepartamentosHospital == this.form.IdDepartamento);
        },
        _servicioCatalogoOptions() {
            if (this.form.IdUps) {
                var ups = this.meta.upsDepartamentoOptions.filter(x => x.value == this.form.IdUps);
                return this.meta.servicioCatalogoOptions.filter(x => x.CodigoSuSalud.substring(0, 2) == ups[0].CodigoSuSalud.substring(0, 2));
            }

        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {

        /*handleProductoForm({ action, item }){

            console.log('llego',item);
            if (action == 'select') {
                  console.log('seleciona producto');
                }
        },*/

        async open({ action = "create", item = null }) {
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            this.action = action;

            if (!this.loadedMeta) this.getMeta()
            if (action != 'create') {
                try {
                    this.loading = true;
                    const itemTemp = JSON.parse(JSON.stringify(item));
                    const especialidadCE = { ...this.form.EspecialidadCE }
                    this.form.fill(itemTemp);
                    if(itemTemp.EspecialidadCE == null) this.form.EspecialidadCE = especialidadCE
                    //this.getData();
                } catch (error) {
                    console.log(error);
                    this.toast('error', 'No se pudo recuperar la informacion de turnos.')
                } finally {
                    this.loading = false
                }
            }
        },

        seleccionaProcedimiento(){
            if (this.$refs.ProductoForm) {
                this.$refs.ProductoForm.open({
                    action:"select",
                });
                } else {
                console.error("Producto Form no está definido en $refs");
                }

        },

        selectProducto(tipo, item){

            if (tipo == 'C') {
                this.form.EspecialidadCE.IdProductoConsulta = item.IdProducto
                this.form.EspecialidadCE.CodigoProductoConsulta = item.Codigo
                this.form.EspecialidadCE.NombreProductoConsulta = item.Nombre

            } else {
                this.form.EspecialidadCE.IdProductoInterconsulta = item.IdProducto
                this.form.EspecialidadCE.CodigoProductoInterconsulta = item.Codigo
                this.form.EspecialidadCE.NombreProductoInterconsulta = item.Nombre
            }
        },

        handleIdProducto(tipo){

            if(tipo == 'I'){
                this.form.EspecialidadCE.CodigoProductoInterconsulta = ''
                this.form.EspecialidadCE.NombreProductoInterconsulta = ''
            }else{
                this.form.EspecialidadCE.CodigoProductoConsulta = ''
                this.form.EspecialidadCE.NombreProductoConsulta = ''
            }
        },

        close() {
            this.form.clear();
            this.form.reset();
            this.action = null;
            this.item = null;
            this.dialog = false;

        },

        async onSubmit() {
            try {
                this.saving = true;
                this.form.clear();

                const method =
                    this.action == "edit"
                        ? "PUT"
                        : this.action == "delete"
                            ? "DELETE"
                            : "POST";
                const url =
                    method == "POST"
                        ? `/common/servicio`
                        : `/common/servicio/${this.form.IdServicio}`;
                const { data } = await this.form.submit(method, url);

                // return

                if (this.action == "create") {
                    this.$toast("success", "Servicio Registrado!");
                    this.$emit("submited", {
                        action: this.action,
                        item: data.data,
                        index: this.index,
                    });
                } else if (this.action == "edit") {
                    this.$toast("success", "Servicio Actualizado!");
                    this.$emit("submited", {
                        action: this.action,
                        item: data.data,
                        index: this.index,
                    });
                } else if (this.action == "delete") {
                    this.$toast("info", "Servicio Eliminado!");
                    this.$emit("submited", {
                        action: this.action,
                        item: this.form.data(),
                        index: this.index,
                    });
                }
                this.closeForm();
            } catch (error) {
                if (error.response && error.response.status != 422) {
                    this.$toast("error", error.message);
                }
            } finally {
                this.saving = false;
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false

        },
        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = { service: "getMetaServicioForm" };
                const { data } = await this.form.get("/common", { params });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },
    },
};
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
