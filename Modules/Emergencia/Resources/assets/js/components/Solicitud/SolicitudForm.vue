<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ _title }}

                <v-btn icon small @click="openBuscarMedicamento()" v-if="_esFarmacia" color="red">
                    <v-icon small>mdi-plus</v-icon>
                </v-btn>
                <v-btn icon small @click="openBuscarProcedimiento()" v-else>
                    <v-icon small>mdi-plus</v-icon>
                </v-btn>
                <v-btn icon small @click="openBuscarPaquetes()" v-if="_showAddPack">
                    <v-icon small>mdi-package</v-icon>
                </v-btn>

                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">

                <v-card outlined>
                    <pre>{{ _cabecera }}</pre>
                </v-card>

                <v-data-table
                    :headers="headers"
                    :items="form.detalles"
                    hide-default-footer
                    disable-filtering
                    disable-pagination
                    disable-sort
                    mobile-breakpoint="0"
                >
                    <!-- Hay -->
                    <template v-slot:[`item.Hay`]="{ item }" >
                        <input type="checkbox" v-model="item.Hay" tabindex="-1">
                    </template>

                    <!-- IdDiagnostico -->
                    <template v-slot:[`item.IdDiagnostico`]="{ item, index }" >
                        <select
                            v-model="item.IdDiagnostico"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.IdDiagnostico`)
                            }"
                            :title="form.errors.get(`detalles.${index}.IdDiagnostico`) || '' "
                        >
                            <option :value="null">Select</option>
                            <option
                                v-for="(x, key) in diagnosticos"
                                :key="key"
                                :value="x.IdDiagnostico"
                                v-html="x.Codigo"
                                :title="x.Diagnostico"
                            ></option>
                        </select>
                    </template>

                    <!-- Cantidad -->
                    <template v-slot:[`item.Cantidad`]="{ item, index }">
                        <input type="number"
                            v-model="item.Cantidad"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.Cantidad`)
                            }"
                            :title="form.errors.get(`detalles.${index}.Cantidad`) || '' "
                        >
                    </template>

                    <!-- Observaciones / Frecuencia -->
                    <template v-slot:[`item.Observaciones`]="{ item, index }">
                        <textarea rows="1"
                            v-model="item.Observaciones"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.Observaciones`)
                            }"
                            placeholder="..."
                        />
                    </template>

                    <!-- IdDosis -->
                    <template v-slot:[`item.IdDosis`]="{ item, index }">
                        <select
                            v-model="item.IdDosis"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.IdDosis`)
                            }"
                        >
                            <option :value="null">Select</option>
                            <option
                                v-for="(x, key) in meta.dosis"
                                :key="key"
                                :value="x.value"
                                v-html="x.text"
                            ></option>
                        </select>
                    </template>

                    <!-- IdVia -->
                    <template v-slot:[`item.IdVia`]="{ item, index }">
                        <select
                            v-model="item.IdVia"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.IdVia`)
                            }"
                        >
                            <option :value="null">Select</option>
                            <option
                                v-for="(x, key) in meta.vias"
                                :key="key"
                                :value="x.value"
                                v-html="x.text"
                            ></option>
                        </select>
                    </template>

                    <template v-slot:[`item.actions`]="{ item, index }" >
                        <v-btn @click="removeItem(item, index )" icon small tabindex="-1">
                            <v-icon small>mdi-delete</v-icon>
                        </v-btn>
                    </template>

                </v-data-table>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
            </v-card-actions>
        </v-card>

        <BuscarProcedimiento ref="BuscarProcedimiento"
            api-resource="/buscar/procedimientos-precios-sis"
            @click:agregar="handleBuscarProcedimiento"
        />
    </v-dialog>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        IdMedico: { type: Number },
        IdServicio: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        puntosCarga: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'PROCEDIMIENTO',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdReceta: null,
                Fecha: null,
                IdPunto: null,
                IdCuenta: null,
                IdServicio: null,
                IdMedico: null,
                IdEstado: 1,
                detalles: [],
            }),

            meta: {
                vias: [],
                dosis: [],
            },
            metaLoaded: false,

            index: null,
            action: null,

            IdPuntoCarga: null,

            headers: [
                { value: 'NombreItem', text: ' NOMBRE' },
                { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                { value: 'Observaciones', text: 'OBS', width: '200', align: 'center' },
                { value: 'actions', text: '', width: '50', align: 'center'  },
            ]


        }
    },

    mounted() {

    },

    computed: {
        _cabecera() {
            return {
                'IdReceta': this.form.IdReceta,
                'IdPunto': this.form.IdPunto,
                'IdCuenta': this.form.IdCuenta,
                'IdServicio': this.form.IdServicio || 'NULL',
                'IdMedico': this.form.IdMedico || 'NULL',
            }
        },
    },

    methods: {

        openBuscarProcedimiento() {
            this.$refs.BuscarProcedimiento.openForm(
                this.form.IdPunto,
                this.form.IdCuenta,
            )
        },

        async handleBuscarProcedimiento({ items }){
            // console.log('handleBuscarProcedimiento', items)
            const add = await this.addProcedimientos(items, this.form.IdPunto)
            add && this.$refs.BuscarProcedimiento.closeForm()
        },

        removeItem(item, index) {
            this.form.detalles.splice(index, 1)
        },

        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.index = index
            this.action = action

            if(action!='create'){
                this.form.fill(item)
            }else{
                this.form.fill(item)
            }

            if(!this.metaLoaded){
                this.getMeta()
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaRecetaForm', IdClasificacionDx: 2 }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                console.log(this.meta)
                this.metaLoaded = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/recetas`: `/emergencia/recetas/${this.form.IdReceta}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async cargarPrecios(IdTipoFinanciamiento, items, IdPuntoCarga) {
            const IdItems = items.map(x => x.IdProducto)

            try {
                this.loadingPrecios = true
                const params = {
                    IdTipoFinanciamiento,
                    IdItems,
                    IdPuntoCarga,
                }
                const {data} = await this.form.get('/buscar/medicamentos/precios-saldos', {params})

                const precios = data.precios
                const saldos = data.saldos

                items.map(item => {
                    let precioItem = precios.find(x => x.IdProducto==item.IdProducto)

                    const precio = precioItem? precioItem.PrecioUnitario: 0

                    let saldoActual = 0

                    let hay = (precio > 0)

                    if(IdPuntoCarga==5){
                        let itemSaldos = saldos.filter(x => x.IdProducto==item.IdProducto)
                        if(this.IdAlmacen) {
                            itemSaldos = itemSaldos.filter(x => x.idAlmacen==this.IdAlmacen)
                        }

                        saldoActual = itemSaldos.reduce( (a,b) => {
                            return a+ parseFloat(b.cantidad)
                        }, 0)

                        hay = saldoActual > 0

                        console.log({saldoActual})
                        console.log({hay})
                    }

                    item.Precio = precio
                    item.Hay = hay
                    item.saldoActual = saldoActual
                    return item
                })

                return true
            } catch (error) {
                this.$toast('error')
                return false
            } finally {
                this.loadingPrecios = false
            }
        },

        async addProcedimientos(items, IdPuntoCarga) {
            if(items.length){
                const loaded = await this.cargarPrecios(this.IdTipoFinanciamiento, items, IdPuntoCarga)

                if(loaded){
                    items.forEach(item => {
                        const itemFound = this.form.detalles.find(x => x.IdItem==item.IdProducto)
                        if(!itemFound) {
                            this.form.detalles.push({
                                IdItem: item.IdProducto,
                                IdDiagnostico: null,
                                CodigoDiagnostico: null,
                                Cantidad: 1,
                                NombreItem: item.Nombre,
                                CodigoItem: item.Codigo,
                                Observaciones: null,

                                IdDosis: null,
                                IdVia: null,

                                Precio: item.Precio,
                                Hay: item.Hay,
                                saldoActual: item.saldoActual,
                            })
                        }
                    })
                    return true
                }
                return false
            }
            return true
        },

        async addMedicamentos(items, IdPuntoCarga) {
            if(items.length){
                const loaded = await this.cargarPrecios(this.IdTipoFinanciamiento, items, 5)
                if(loaded){
                    items.forEach(item => {
                        const itemFound = this.form.detalles.find(x => x.IdItem==item.IdProducto)
                        if(!itemFound) {
                            this.form.detalles.push({
                                IdItem: item.IdProducto,
                                IdDiagnostico: null,
                                CodigoDiagnostico: null,
                                Cantidad: 1,
                                NombreItem: item.Nombre,
                                CodigoItem: item.Codigo,
                                Observaciones: null,

                                IdDosis: 0,
                                IdVia: 0,

                                Precio: item.Precio,
                                Hay: item.Hay,
                                saldoActual: item.saldoActual,
                            })
                        }
                    })
                    return true
                }
                return false
            }
            return true
        },

    }
}
</script>

<style scoped>
    .input-cell {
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
</style>
