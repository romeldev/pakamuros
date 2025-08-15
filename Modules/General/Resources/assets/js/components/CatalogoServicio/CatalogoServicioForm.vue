<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="900"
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
                    <v-col cols="12" sm="5" md="5">
                        <v-row>
                            <!-- Codigo -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Código" :clearable="clearable"
                                    v-model="form.Codigo"
                                    hide-details="auto"
                                    :error="form.errors.has('Codigo')"
                                    :error-messages="form.errors.get('Codigo')"
                                    :loading="loadingMeta"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>

                            <!-- Nombre -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Nombre" :clearable="clearable"
                                    v-model="form.Nombre"
                                    hide-details="auto"
                                    :error="form.errors.has('Nombre')"
                                    :error-messages="form.errors.get('Nombre')"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>
                            <!-- CodigoSis -->
                            <v-col cols="6">
                                <v-text-field dense outlined
                                    label="Codigo (SIS)"
                                    v-model="form.CodigoSis"
                                    hide-details="auto" :clearable="clearable"
                                    :error="form.errors.has('CodigoSis')"
                                    :error-messages="form.errors.get('CodigoSis')"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>

                            <!-- Codigo HIS -->
                            <v-col cols="6">
                                <v-text-field dense outlined
                                    label="Codigo (HIS)"
                                    v-model="form.CodigoHis"
                                    hide-details="auto" :clearable="clearable"
                                    :error="form.errors.has('CodigoHis')"
                                    :error-messages="form.errors.get('CodigoHis')"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>
                            <!-- NombreMinsa -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Nombre (Minsa)" :clearable="clearable"
                                    v-model="form.NombreMinsa"
                                    hide-details="auto"
                                    :error="form.errors.has('NombreMinsa')"
                                    :error-messages="form.errors.get('NombreMinsa')"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>

                            <!-- IdEstado -->
                            <v-col cols="6" sm="12" md="5">
                                <v-checkbox dense outlined
                                    label="Habilitado" class="custom-checkbox"
                                    v-model="form.IdEstado"
                                    hide-details="auto"
                                    :error="form.errors.has('IdEstado')"
                                    :error-messages="form.errors.get('IdEstado')"
                                    :readonly="readonly"
                                ></v-checkbox>
                            </v-col>
                            <!-- EsCpt -->
                            <v-col cols="6" sm="12" md="7">
                                <v-select dense outlined
                                    :items="tiposProducto"
                                    label="Tipo" :clearable="clearable"
                                    v-model="form.EsCpt"
                                    hide-details="auto"
                                    :error="form.errors.has('EsCpt')"
                                    :error-messages="form.errors.get('EsCpt')"
                                    :readonly="readonly"
                                ></v-select>
                            </v-col>
                            <!-- RIS -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :items="meta.tiposModalidadesRis"
                                    label="Tipo Modalidad RIS" :clearable="clearable"
                                    v-model="form.IdTipoModalidadRis"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTipoModalidadRis')"
                                    :error-messages="form.errors.get('IdTipoModalidadRis')"
                                    :readonly="readonly"
                                ></v-autocomplete>
                            </v-col>

                            <!-- IdServicioGrupo -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :items="meta.grupos"
                                    label="Grupo" :clearable="clearable"
                                    v-model="form.IdServicioGrupo"
                                    hide-details="auto"
                                    :error="form.errors.has('IdServicioGrupo')"
                                    :error-messages="form.errors.get('IdServicioGrupo')"
                                    :readonly="readonly"
                                    @change="() => {
                                        form.IdServicioSubGrupo = null
                                        form.IdServicioSeccion = null
                                        form.IdServicioSubSeccion = null
                                    }"
                                ></v-autocomplete>
                            </v-col>
                            <!-- IdServicioSubGrupo -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :items="_subGrupos"
                                    label="Sub Grupo" :clearable="clearable"
                                    v-model="form.IdServicioSubGrupo"
                                    hide-details="auto"
                                    :error="form.errors.has('IdServicioSubGrupo')"
                                    :error-messages="form.errors.get('IdServicioSubGrupo')"
                                    :readonly="readonly"
                                    @change="() => {
                                        form.IdServicioSeccion = null
                                        form.IdServicioSubSeccion = null
                                    }"
                                ></v-autocomplete>
                            </v-col>
                            <!-- IdServicioSeccion -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :items="_secciones"
                                    label="Sección" :clearable="clearable"
                                    v-model="form.IdServicioSeccion"
                                    hide-details="auto"
                                    :error="form.errors.has('IdServicioSeccion')"
                                    :error-messages="form.errors.get('IdServicioSeccion')"
                                    :readonly="readonly"
                                    @change="() => {
                                        form.IdServicioSubSeccion = null
                                    }"
                                ></v-autocomplete>
                            </v-col>
                            <!-- IdServicioSubSeccion -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :items="_subSecciones"
                                    label="Sub Sección" :clearable="clearable"
                                    v-model="form.IdServicioSubSeccion"
                                    hide-details="auto"
                                    :error="form.errors.has('IdServicioSubSeccion')"
                                    :error-messages="form.errors.get('IdServicioSubSeccion')"
                                    :readonly="readonly"
                                ></v-autocomplete>
                            </v-col>

                            <!--v-col cols="12">
                                <v-autocomplete dense outlined clearable
                                    :items="meta.tiposActividad"
                                    label="Tipo Actividad His"
                                    v-model="form.IdTipoActividad"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTipoActividad')"
                                    :error-messages="form.errors.get('IdTipoActividad')"
                                    :readonly="readonly"
                                ></v-autocomplete>
                            </v-col-->

                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="7" md="7">
                        <v-row>
                            <!-- Precios -->
                            <v-col cols="12">
                                <v-card outlined>

                                    <v-card-subtitle class="d-flex pa-0">
                                        <div style="width: 300px;">
                                            <v-tabs v-model="tab">
                                                <v-tab>Precios</v-tab>
                                                <v-tab>P. Carga</v-tab>
                                            </v-tabs>
                                        </div>

                                        <v-spacer></v-spacer>

                                        <div style="height: 22px;" class="my-auto" v-show="tab==0">
                                            <input type="number" :disabled="readonly"
                                                placeholder="Precio"
                                                class="input-cell"
                                                @keyup.enter="setPrecioUnicio"
                                                ref="inputPrecioUnico"
                                                style="width: 90px !important; margin-right: 30px;"
                                            >
                                        </div>
                                    </v-card-subtitle>

                                    <v-divider class="ma-0"></v-divider>


                                    <v-tabs-items v-model="tab">
                                        <!-- Precios -->
                                        <v-tab-item>
                                            <v-data-table dense
                                                :headers="headers"
                                                :items="form.Precios"
                                                disable-filtering
                                                disable-pagination
                                                disable-sort
                                                hide-default-footer
                                                :loading="loading"
                                                fixed-header
                                                height="435px"
                                            >
                                                <template v-slot:[`item.PrecioUnitario`]="{ item, index }" >
                                                    <input type="number"
                                                        v-model="item.PrecioUnitario"
                                                        :class="{
                                                            'input-cell': true,
                                                            'input-invalid': form.errors.has(`Precios.${index}.PrecioUnitario`)
                                                        }"
                                                        :title="form.errors.get(`Precios.${index}.PrecioUnitario`)"
                                                        :disabled="readonly"
                                                    >
                                                </template>
                                            </v-data-table>
                                        </v-tab-item>
                                        <!-- Puntos -->
                                        <v-tab-item>
                                            <v-row dense>
                                                <v-col cols="11" class="mt-3 ml-3 mr-1">
                                                    <v-autocomplete dense outlined
                                                        :items="meta.puntosCarga"
                                                        label="Buscar Punto Carga"
                                                        hide-details="auto" clearable
                                                        @change="handlePuntoCarga"
                                                        return-object
                                                        ref="autocompletePuntos"
                                                        v-if="!readonly"
                                                    ></v-autocomplete>
                                                </v-col>
                                                <v-col cols="12">
                                                    <v-data-table dense
                                                        :headers="headersPtos"
                                                        :items="form.Puntos"
                                                        disable-filtering
                                                        disable-pagination
                                                        disable-sort
                                                        hide-default-footer
                                                        :loading="loading"

                                                        height="384px"
                                                    >
                                                        <template v-slot:[`item.EsPreVenta`]="{ item }" >
                                                            <input type="checkbox" v-model="item.EsPreVenta" :disabled="readonly">
                                                        </template>
                                                        <template v-slot:[`item.actions`]="{ index }" v-if="!readonly">
                                                            <v-icon small icon @click="form.Puntos.splice(index, 1)" tabindex="-1" color="error">mdi-delete</v-icon>
                                                        </template>
                                                    </v-data-table>
                                                </v-col>
                                            </v-row>
                                        </v-tab-item>
                                    </v-tabs-items>

                                </v-card>
                            </v-col>

                            <!-- IdCentroCosto -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :clearable="!readonly"
                                    :items="meta.centrosCosto"
                                    label="Centro Costo"
                                    v-model="form.IdCentroCosto"
                                    hide-details="auto"
                                    :error="form.errors.has('IdCentroCosto')"
                                    :error-messages="form.errors.get('IdCentroCosto')"
                                    :readonly="readonly"
                                ></v-autocomplete>
                            </v-col>
                            <!-- IdPartida -->
                            <v-col cols="12">
                                <v-autocomplete dense outlined
                                    :clearable="!readonly"
                                    :items="meta.partidas"
                                    label="Partida"
                                    v-model="form.IdPartida"
                                    hide-details="auto"
                                    :error="form.errors.has('IdPartida')"
                                    :error-messages="form.errors.get('IdPartida')"
                                    :readonly="readonly"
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
                    @click="confirmAction()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="confirmAction()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="confirmAction()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            tab: 0,
            icon: 'mdi-needle',
            title: 'CATÁLOGO DE SERVICIO',
            apiResource: '/common/catalogo-servicios',
            dialog: false,
            saving: false,
            loading: false,
            form: new Form({
                IdProducto: null,
                Codigo: null,
                Nombre: null,
                IdServicioGrupo: null,
                IdServicioSubGrupo: null,
                IdServicioSeccion: null,
                IdServicioSubSeccion: null,
                IdPartida: null,
                IdCentroCosto: null,
                CodMinsa: null,
                CodMinsaNoActualiza: null,
                EsCpt: null,
                IdOpcs: null,
                NombreMinsa: null,
                IdEstado: true,
                CodigoSis: null,
                NoCubreSis: null,
                CodigoCpt: null,

                Precios: [],
                Puntos: [],
                IdTipoActividad: null,
                CodigoHis: null,
                IdTipoModalidadRis: null,

                //verificar
                Comentario: null,
                IdCatalogoServicio: null,
                action: null,
                IdUserAutoriza: null,
            }),

            action: null,

            meta: {
                secciones: [],
                subSecciones: [],
                grupos: [],
                subGrupos: [],

                partidas: [],
                centrosCosto: [],
                tiposFinanciamiento: [],
                puntosCarga: [],
                tiposActividad: [],
                tiposModalidadesRis: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            tiposProducto: [
                { text: 'Insumo', value: 0 },
                { text: 'Proc. CPT', value: 1 },
            ],


            headers: [
                { text: 'Producto/Plan', value: 'TipoFinanciamiento' },
                { text: 'P. Venta', value: 'PrecioUnitario', width: 120, align: 'center' },
            ],

            headersPtos: [
                { text: 'ID Punto', value: 'IdPuntoCarga', width: 80, align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Preventa', value: 'EsPreVenta', width: 80, align: 'center' },
                { text: 'Acciones', value: 'actions', width: 60, align: 'center' },
            ],
        }
    },

    computed: {
        _subGrupos() {
            return this.meta.subGrupos.filter(x => x.IdServicioGrupo==this.form.IdServicioGrupo)
        },

        _secciones() {
            return this.meta.secciones.filter(x => x.IdServicioSubGrupo==this.form.IdServicioSubGrupo)
        },

        _subSecciones() {
            return this.meta.subSecciones.filter(x => x.IdServicioSeccion==this.form.IdServicioSeccion)
        },

        readonly() {
            return this.action=='delete' || this.action=='show'
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {
        confirmAction() {
            this.$emit('confirmAction')
        },
        aceptarConfirmacion({comt = null, id = null}) {
            this.form.Comentario = comt
            this.form.IdUserAutoriza = id
            this.form.IdCatalogoServicio = this.form.IdProducto
            this.form.action = this.action
            this.onSubmit() // Ejecuta la acción real
        },
        setPrecioUnicio(e) {
            const value = e.target.value
            if(value >= 0) {
                this.form.Precios.forEach(x => {
                    x.PrecioUnitario = value
                })
                this.$refs.inputPrecioUnico.value = ''
            }
        },

        handlePuntoCarga(e) {
            if(!e) return

            const found = this.form.Puntos.find(x => x.IdPuntoCarga==e.value)
            if(found){
                this.$toast('warning', `El punto de carga ${e.text} ya esta agregado`)
                return
            }

            this.form.Puntos.push({
                IdPuntoCarga: e.value,
                Descripcion: e.text,
                EsPreVenta: false,
            })

            this.$refs.autocompletePuntos.reset()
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

                itemTmp.Puntos = itemTmp.Puntos.filter(x => this.meta.puntosCarga.find(p => p.value==x.IdPuntoCarga)).map(x => {
                    const punto = this.meta.puntosCarga.find(p => p.value==x.IdPuntoCarga)
                    return {
                        IdPuntoCarga: x.IdPuntoCarga,
                        Descripcion: punto.text,
                        EsPreVenta: x.EsPreVenta,
                    }
                }).sort((a, b) => a.Descripcion.localeCompare(b.Descripcion))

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
            this.tab = 0
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaCatalogoServicioForm',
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
