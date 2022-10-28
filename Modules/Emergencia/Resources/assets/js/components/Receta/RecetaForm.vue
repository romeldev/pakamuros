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
                    :headers="_headers"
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
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>

        <BuscarMedicamento ref="BuscarMedicamento" @click:agregar="handleBuscarMedicamento" />
        <BuscarProcedimiento ref="BuscarProcedimiento" @click:agregar="handleBuscarProcedimiento" />
        <BuscarPaquetes ref="BuscarPaquetes" @click:select="handleBuscarPaquetes" />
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


        }
    },

    mounted() {

    },

    computed: {

        punto() {
            return this.puntosCarga.find(x => x.value == this.form.IdPunto) || {}
        },

        _title() {
            return this.punto.text
        },

        _esFarmacia() {
            return this.form.IdPunto==5
        },

        _showAddPack() {
            return this.punto.hasPack
        },

        _cabecera() {
            return {
                'IdReceta': this.form.IdReceta,
                'IdPunto': this.form.IdPunto,
                'IdCuenta': this.form.IdCuenta,
                'IdServicio': this.form.IdServicio || 'NULL',
                'IdMedico': this.form.IdMedico || 'NULL',
            }
        },

        _headers() {
            if( this.form.IdPunto==5){ // Farmacia
                return [
                    { value: 'NombreItem', text: ' NOMBRE' },
                    { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Hay', text: 'HAY', width: '30', align: 'center' }, //Hay haySaldo
                    { value: 'IdDosis', text: 'DOSIS', width: '80' },
                    { value: 'IdVia', text: 'VIA', width: '130', align: 'center'  },
                    { value: 'Observaciones', text: 'FRECUENCIA', width: '200', align: 'center' },
                    { value: 'actions', text: '', width: '50', align: 'center'  },
                ]
            }else if( this.form.IdPunto==0){// Otros
                return [
                    { value: 'NombreItem', text: ' NOMBRE' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Observaciones', text: 'OBS', width: '200', align: 'center' },
                    { value: 'actions', text: '', width: '50', align: 'center'  },
                ]
            }else {
                return [
                    { value: 'NombreItem', text: ' NOMBRE' },
                    { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Hay', text: 'HAY', width: '30', align: 'center' }, //Hay Cpt
                    { value: 'Observaciones', text: 'OBS', width: '200', align: 'center' },
                    { value: 'actions', text: '', width: '50', align: 'center' },
                ]
            }
        }
    },

    methods: {
        openBuscarProcedimiento() {
            this.$refs.BuscarProcedimiento.openForm(
                this.form.IdPunto,
                this.form.IdCuenta,
            )
        },

        openBuscarMedicamento() {
            this.$refs.BuscarMedicamento.openForm()
        },

        openBuscarProcedimiento() {
            this.$refs.BuscarProcedimiento.openForm(
                this.form.IdPunto,
                this.form.IdCuenta,
            )
        },

        openBuscarPaquetes() {
            this.$refs.BuscarPaquetes.openForm( this.form.IdPunto)
        },

        async handleBuscarProcedimiento({ items }){
            // console.log('handleBuscarProcedimiento', items)
            const add = await this.addProcedimientos(items, this.form.IdPunto)
            add && this.$refs.BuscarProcedimiento.closeForm()
        },

        async handleBuscarMedicamento({ items }){
            // console.log('handleBuscarMedicamento', items)
            const add = await this.addMedicamentos(items, this.form.IdPunto)
            add && this.$refs.BuscarMedicamento.closeForm()
        },

        async handleBuscarPaquetes({ item }){
            // console.log('handleBuscarProcedimiento', item)
            let procedimientos = []
            let medicamentos = []

            //TODO: En paquetes de procedimientos ya no jalar los medicamentos

            if(this.form.IdPunto==5){ // Farmacia ordenes
                // console.log('todos son medicamentos', item.productos)
                const medicamentos = item.productos
                    .map( producto => {
                        return {
                            "IdProducto": parseInt(producto.idProducto),
                            "Codigo": producto.Codigo,
                            "Nombre": producto.Descripcion,
                            "IdPuntoCarga": producto.idPuntoCarga,
                        }
                    })

                console.log('todos medicamentos', medicamentos)
            }else{
                const procedimientos = item.productos
                    .filter( x => x.idPuntoCarga != 5)
                    .map( producto => {
                        return {
                            "IdProducto": parseInt(producto.idProducto),
                            "Codigo": producto.Codigo,
                            "Nombre": producto.Descripcion,
                            "IdPuntoCarga": producto.idPuntoCarga,
                        }
                    })
                console.log('todos procedimientos', procedimientos)

                const medicamentos = item.productos
                    .filter( x => x.idPuntoCarga == 5)
                    .map( producto => {
                        return {
                            "IdProducto": parseInt(producto.idProducto),
                            "Codigo": producto.Codigo,
                            "Nombre": producto.Descripcion,
                            "IdPuntoCarga": producto.idPuntoCarga,
                        }
                    })
                console.log('todos medicamentos', medicamentos)
            }

            return;

            item.productos.forEach(producto => {
                const formatProducto = {
                    "IdProducto": parseInt(producto.idProducto),
                    "Codigo": producto.Codigo,
                    "Nombre": producto.Descripcion,
                    "IdPuntoCarga": producto.idPuntoCarga,
                }

                if(producto.idPuntoCarga==5){
                    medicamentos.push(formatProducto)
                }else{
                    procedimientos.push(formatProducto)
                }
            })

            // if(procedimientos.length) {
            //     let IdPuntos = procedimientos.map(x => x.IdPuntoCarga)
            //     IdPuntos = [...new Set(IdPuntos)] //unique

            //     IdPuntos.forEach( async (IdPunto) => {
            //         const procedimientosPunto = procedimientos.filter(x => x.IdPuntoCarga == IdPunto)
            //         await this.addProcedimientos(procedimientosPunto, IdPunto)
            //     })
            // }

            const addM = await this.addMedicamentos(medicamentos, 5)
            // const addP = await this.addProcedimientos(procedimientos, this.IdPuntoCarga)
            addM && this.$refs.BuscarPaquetes.closeForm()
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
