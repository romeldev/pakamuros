<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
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
                    <v-col cols="12" sm="6">
                        <v-row dense>
                            <!-- Codigo -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Código"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    v-model="form.Codigo"
                                    hide-details="auto"
                                    :error="form.errors.has('Codigo')"
                                    :error-messages="form.errors.get('Codigo')"
                                    :loading="loadingMeta"
                                ></v-text-field>
                            </v-col>
                            <!-- CodigoSiga -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Código SIGA"
                                    v-model="form.CodigoSiga"
                                    hide-details="auto"
                                    :error="form.errors.has('CodigoSiga')"
                                    :error-messages="form.errors.get('CodigoSiga')"
                                    append-icon="mdi-magnify"
                                    @click:append="$refs.insumoSIGA.open()"
                                    :loading="loadingMeta"
                                    @keydown.enter="$refs.insumoSIGA.open()"
                                    :disabled="readonly"
                                ></v-text-field>
                                <SearchInsumoSIGA ref="insumoSIGA" @success="handleInsumo" />
                            </v-col>
                            <!-- Nombre (d+p+c+f) -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Nombre"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    v-model="form.Nombre"
                                    hide-details="auto"
                                    :error="form.errors.has('Nombre')"
                                    :error-messages="form.errors.get('Nombre')"
                                ></v-text-field>
                            </v-col>
                            <!-- NombreComercial -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Nombre Comercial"
                                    v-model="form.NombreComercial"
                                    hide-details="auto"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :error="form.errors.has('NombreComercial')"
                                    :error-messages="form.errors.get('NombreComercial')"
                                ></v-text-field>
                            </v-col>
                            <!-- Denominacion -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Denominación"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    v-model="form.Denominacion"
                                    hide-details="auto"
                                    :error="form.errors.has('Denominacion')"
                                    :error-messages="form.errors.get('Denominacion')"
                                ></v-text-field>
                            </v-col>
                            <!-- Presentacion -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Presentación"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    v-model="form.Presentacion"
                                    hide-details="auto"
                                    :error="form.errors.has('Presentacion')"
                                    :error-messages="form.errors.get('Presentacion')"
                                ></v-text-field>
                            </v-col>
                            <!-- Concentracion -->
                            <v-col cols="12" sm="12" md="6">
                                <v-text-field dense outlined
                                    label="Concentración"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    v-model="form.Concentracion"
                                    hide-details="auto"
                                    :error="form.errors.has('Concentracion')"
                                    :error-messages="form.errors.get('Concentracion')"
                                ></v-text-field>
                            </v-col>
                            <!-- FormaFarmaceutica -->
                            <v-col cols="12" sm="12" md="6">
                                <v-text-field dense outlined
                                    label="Forma Farmaceutica"
                                    v-model="form.FormaFarmaceutica"
                                    hide-details="auto"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :error="form.errors.has('FormaFarmaceutica')"
                                    :error-messages="form.errors.get('FormaFarmaceutica')"
                                ></v-text-field>
                            </v-col>
                            <!-- MaterialEnvase -->
                            <v-col cols="12" sm="12" md="6">
                                <v-text-field dense outlined
                                    label="Material Envace"
                                    v-model="form.MaterialEnvase"
                                    hide-details="auto"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :error="form.errors.has('MaterialEnvase')"
                                    :error-messages="form.errors.get('MaterialEnvase')"
                                ></v-text-field>
                            </v-col>
                            <!-- PresentacionEnvase -->
                            <v-col cols="12" sm="12" md="6">
                                <v-text-field dense outlined
                                    label="Presentación Envace"
                                    v-model="form.PresentacionEnvase"
                                    hide-details="auto"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :error="form.errors.has('PresentacionEnvase')"
                                    :error-messages="form.errors.get('PresentacionEnvase')"
                                ></v-text-field>
                            </v-col>
                            <!-- Fabricante -->
                            <v-col cols="12" sm="12" md="6">
                                <v-text-field dense outlined
                                    label="Fabricante"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    v-model="form.Fabricante"
                                    hide-details="auto"
                                    :error="form.errors.has('Fabricante')"
                                    :error-messages="form.errors.get('Fabricante')"
                                ></v-text-field>
                            </v-col>
                            <!-- IdPaisOrigen -->
                            <v-col cols="12" sm="12" md="6">
                                <v-autocomplete dense outlined
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :items="meta.paises"
                                    label="País de Origen"
                                    v-model="form.IdPaisOrigen"
                                    hide-details="auto"
                                    :error="form.errors.has('IdPaisOrigen')"
                                    :error-messages="form.errors.get('IdPaisOrigen')"
                                ></v-autocomplete>
                            </v-col>
                            <!-- Petitorio -->
                            <v-col cols="12" sm="6">
                                <v-checkbox dense outlined
                                    label="Petitorio"
                                    :readonly="readonly"
                                    v-model="form.Petitorio"
                                    hide-details="auto" class="custom-checkbox"
                                    :error="form.errors.has('Petitorio')"
                                    :error-messages="form.errors.get('Petitorio')"
                                ></v-checkbox>
                            </v-col>
                            <!-- TipoProductoSismed -->
                            <v-col cols="12" sm="6">
                                <v-select dense outlined
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :items="meta.tiposProductoSismed"
                                    label="Tipo (SISMED)"
                                    v-model="form.TipoProductoSismed"
                                    hide-details="auto"
                                    :error="form.errors.has('PetitTipoProductoSismedorio')"
                                    :error-messages="form.errors.get('TipoProductoSismed')"
                                ></v-select>
                            </v-col>

                            <!-- TipoProducto -->
                            <v-col cols="12" sm="12" md="6">
                                <v-select dense outlined
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :items="meta.tiposProducto"
                                    label="Tipo Producto"
                                    v-model="form.TipoProducto"
                                    hide-details="auto"
                                    :error="form.errors.has('TipoProducto')"
                                    :error-messages="form.errors.get('TipoProducto')"
                                ></v-select>
                            </v-col>
                            <!-- IdTipoSalidaBienInsumo -->
                            <v-col cols="12" sm="12" md="6">
                                <v-select dense outlined
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :items="meta.tiposSalida"
                                    label="Tipo Salida"
                                    v-model="form.IdTipoSalidaBienInsumo"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTipoSalidaBienInsumo')"
                                    :error-messages="form.errors.get('IdTipoSalidaBienInsumo')"
                                ></v-select>
                            </v-col>

                            <!-- IdGrupoFarmacologico -->
                            <v-col cols="12" sm="12" md="6">
                                <v-select dense outlined
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :items="meta.grupos"
                                    label="Grupo Farmacológico"
                                    v-model="form.IdGrupoFarmacologico"
                                    hide-details="auto"
                                    :error="form.errors.has('IdGrupoFarmacologico')"
                                    :error-messages="form.errors.get('IdGrupoFarmacologico')"

                                    @change="form.IdSubGrupoFarmacologico=null"
                                ></v-select>
                            </v-col>
                            <!-- IdSubGrupoFarmacologico -->
                            <v-col cols="12" sm="12" md="6">
                                <v-select dense outlined
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :items="_subGrupos"
                                    label="Sub Grupo Farmacológico"
                                    v-model="form.IdSubGrupoFarmacologico"
                                    hide-details="auto"
                                    :error="form.errors.has('IdSubGrupoFarmacologico')"
                                    :error-messages="form.errors.get('IdSubGrupoFarmacologico')"
                                ></v-select>
                            </v-col>

                            <!-- Es Controlado -->
                            <v-col cols="12" sm="6">
                                <v-checkbox dense outlined
                                    label="Es Controlado"
                                    :readonly="readonly"
                                    v-model="form.EsControlado"
                                    hide-details="auto" class="custom-checkbox"
                                    :error="form.errors.has('EsControlado')"
                                    :error-messages="form.errors.get('EsControlado')"
                                ></v-checkbox>
                            </v-col>

                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-row dense>
                            <!-- Precios -->
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2">
                                        PRECIOS

                                        <v-spacer></v-spacer>
                                        <input type="number"
                                            placeholder="Precio"
                                            class="input-cell"
                                            @keyup.enter="setPrecioUnicio"
                                            ref="inputPrecioUnico"
                                            style="width: 90px !important; margin-right: 14px;"
                                            :readonly="readonly"
                                        >
                                    </v-card-subtitle>
                                    <v-divider class="ma-0"></v-divider>
                                    <v-card-text class="pa-0">
                                        <v-data-table dense
                                            :headers="headers"
                                            :items="form.Precios"
                                            disable-filtering
                                            disable-pagination
                                            disable-sort
                                            hide-default-footer
                                            :loading="loading"
                                            height="380px"
                                        >
                                            <template v-slot:[`item.PrecioUnitario`]="{ item, index }" >
                                                <input type="number"
                                                    v-model="item.PrecioUnitario"
                                                    :class="{
                                                        'input-cell': true,
                                                        'input-invalid': form.errors.has(`Precios.${index}.PrecioUnitario`)
                                                    }"
                                                    :title="form.errors.get(`Precios.${index}.PrecioUnitario`)"
                                                    :readonly="readonly"
                                                >
                                            </template>
                                        </v-data-table>
                                    </v-card-text>
                                </v-card>
                            </v-col>

                            <!-- PrecioDistribucion -->
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field dense outlined
                                    label="Precio Dist."
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    v-model="form.PrecioDistribucion"
                                    hide-details="auto"
                                    :error="form.errors.has('PrecioDistribucion')"
                                    :error-messages="form.errors.get('PrecioDistribucion')"
                                ></v-text-field>
                            </v-col>
                            <!-- PrecioCompra -->
                            <v-col cols="12" sm="6" md="4">
                                <v-text-field dense outlined
                                    label="Precio Compra"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    v-model="form.PrecioCompra"
                                    hide-details="auto"
                                    :error="form.errors.has('PrecioCompra')"
                                    :error-messages="form.errors.get('PrecioCompra')"
                                ></v-text-field>
                            </v-col>
                            <!-- PrecioDonacion -->
                            <v-col cols="12" sm="12" md="4">
                                <v-text-field dense outlined
                                    label="Precio Donación"
                                    v-model="form.PrecioDonacion"
                                    hide-details="auto"
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :error="form.errors.has('PrecioDonacion')"
                                    :error-messages="form.errors.get('PrecioDonacion')"
                                ></v-text-field>
                            </v-col>

                            <!-- IdCentroCosto -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :items="meta.centrosCosto"
                                    label="Centro Costo"
                                    v-model="form.IdCentroCosto"
                                    hide-details="auto"
                                    :error="form.errors.has('IdCentroCosto')"
                                    :error-messages="form.errors.get('IdCentroCosto')"
                                ></v-autocomplete>
                            </v-col>
                            <!-- IdPartida -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :clearable="clearable"
                                    :readonly="readonly"
                                    :items="meta.partidas"
                                    label="Partida"
                                    v-model="form.IdPartida"
                                    hide-details="auto"
                                    :error="form.errors.has('IdPartida')"
                                    :error-messages="form.errors.get('IdPartida')"
                                ></v-autocomplete>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { readonly } from 'vue';

export default {
    data() {
        return {
            icon: 'mdi-pill',
            title: 'BIEN | INSUMO',
            apiResource: '/common/catalogo-bienes-insumos',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdProducto: null,
                Codigo: null,
                CodigoSiga: null,
                Nombre: null,
                NombreComercial: null,
                IdGrupoFarmacologico: null,
                IdSubGrupoFarmacologico: null,
                IdPartida: null,
                IdCentroCosto: null,
                PrecioCompra: null,
                PrecioDistribucion: null,
                PrecioDonacion: null,
                PrecioUltCompra: null,
                IdTipoSalidaBienInsumo: null,
                StockMinimo: null,
                TipoProducto: null,
                Denominacion: null,
                Concentracion: null,
                Presentacion: null,
                FormaFarmaceutica: null,
                MaterialEnvase: null,
                PresentacionEnvase: null,
                Fabricante: null,
                IdPaisOrigen: null,
                Petitorio: true,
                TipoProductoSismed: null,
                EsPaquete: false,

                Precios: [],
                EsControlado: false,
            }),

            action: null,

            meta: {
                paises: [],
                grupos: [],
                subGrupos: [],
                tiposProductoSismed: [],
                tiposProducto: [],
                tiposSalida: [],
                partidas: [],
                centrosCosto: [],
                tiposFinanciamiento: [],
            },
            loadingMeta: false,
            loadedMeta: false,


            headers: [
                { text: 'Producto/Plan', value: 'TipoFinanciamiento' },
                { text: 'Precio Venta', value: 'PrecioUnitario', width: 120, align: 'center' },
            ],
        }
    },

    computed: {
        _subGrupos() {
            return this.meta.subGrupos.filter(x => x.IdGrupoFarmacologico==this.form.IdGrupoFarmacologico)
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {
        setPrecioUnicio(e) {
            const value = e.target.value
            if(value >= 0) {
                this.form.Precios.forEach(x => {
                    x.PrecioUnitario = value
                })
                this.$refs.inputPrecioUnico.value = ''
            }
        },

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item));

                itemTmp.Precios = this.meta.tiposFinanciamiento.map(x => {
                    const precio = itemTmp.Precios.find(p => p.IdTipoFinanciamiento==x.value)
                    return {
                        IdTipoFinanciamiento: x.value,
                        TipoFinanciamiento: x.text,
                        PrecioUnitario: precio?.PrecioUnitario || '',
                    }
                })
                this.form.fill(itemTmp)
            }else {
                let precios = this.meta.tiposFinanciamiento.map(x => {
                    return {
                        IdTipoFinanciamiento: x.value,
                        TipoFinanciamiento: x.text,
                        PrecioUnitario: '',
                    }
                })
                this.form.Precios = precios
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaBienInsumoForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdProducto}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Producto registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Producto actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Producto eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        handleInsumo(item){
            this.form.CodigoSiga = item.Codigo;
        }
    }
}
</script>

<style scoped>
    .input-cell {
        background-color: #E0E0E0 !important;
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
