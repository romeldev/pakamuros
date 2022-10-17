<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <v-icon left v-if="icon">{{icon}}</v-icon>
            {{ title }}

            <select v-model="IdAlmacen"
                v-if="esFarmacia"
                class="ml-5"
                @change="changeAlmacen()"
            >
                <option :value="null">Farmacia</option>
                <option
                    v-for="(item, key) in almacenes"
                    :key="key"
                    :value="item.idAlmacen"
                    v-html="item.descripcion"
                ></option>
            </select>

            <span class="ml-3 red--text">
                {{ recetaInfo }}
            </span>

            <v-spacer></v-spacer>
            <v-btn icon small @click="openBuscarMedicamento()" v-if="esFarmacia" color="red">
                <v-icon small>mdi-plus</v-icon>
            </v-btn>
            <v-btn icon small @click="openBuscarProcedimiento()" v-else>
                <v-icon small>mdi-plus</v-icon>
            </v-btn>
            <v-btn icon small @click="openBuscarPaquetes()" v-if="showAddPack">
                <v-icon small>mdi-package</v-icon>
            </v-btn>
        </v-card-subtitle>

        <!-- <v-card-text class="px-0 py-0" v-if="items.length>0"> -->

        <v-card tile flat v-if="items.length>0">
            <table width="100%" border="1">
                <thead>
                    <tr>
                        <td
                            v-for="(header, key) in headers"
                            :key="key"
                            v-html="header.text"
                            :width="header.width"
                            align="center"
                        ></td>
                    </tr>
                </thead>

                <tbody>
                    <tr
                        v-for="(item, index) in items"
                        :key="index"
                    >
                        <template v-for="(header, key) in headers">
                            <!-- actions -->
                            <td v-if="header.value=='actions'" :key="key" :align="header.align">
                                <v-icon small @click="removeItem(item, index)" tabindex="-1">mdi-close</v-icon>
                            </td>

                            <!-- NombreItem -->
                            <td v-else-if="header.value=='NombreItem'" :key="key">
                                <div class="hideextra">
                                    {{ item.CodigoItem }} - {{ item.NombreItem }}
                                </div>
                            </td>

                            <!-- IdDiagnostico -->
                            <td v-else-if="header.value=='IdDiagnostico'" :key="key">
                                <select
                                    v-model="item.IdDiagnostico"
                                    :class="{
                                        'input-cell': true,
                                        'input-invalid': form.errors.has(`${formKey}.detalles.${index}.IdDiagnostico`)
                                    }"
                                    :title="form.errors.get(`${formKey}.detalles.${index}.IdDiagnostico`) || '' "
                                >
                                    <option :value="null">Select</option>
                                    <option
                                        v-for="(x, key) in diagnosticos"
                                        :key="key"
                                        :value="x.value"
                                        v-html="x.CodigoCIE10"
                                        :title="x.text"
                                    ></option>
                                </select>
                            </td>

                            <!-- IdDosis -->
                            <td v-else-if="header.value=='IdDosis'" :key="key">
                                <select
                                    v-model="item.IdDosis"
                                    class="input-cell"
                                >
                                    <option :value="null">Select</option>
                                    <option
                                        v-for="(x, key) in dosis"
                                        :key="key"
                                        :value="x.value"
                                        v-html="x.text"
                                    ></option>
                                </select>
                            </td>

                            <!-- Hay -->
                            <td v-else-if="header.value=='Hay'" :key="key" align="center">
                                <input type="checkbox" v-model="item.Hay" >
                            </td>

                            <!-- IdVia -->
                            <td v-else-if="header.value=='IdVia'" :key="key">
                                <select
                                    v-model="item.IdVia"
                                    class="input-cell"
                                >
                                    <option :value="null">Select</option>
                                    <option
                                        v-for="(x, key) in vias"
                                        :key="key"
                                        :value="x.value"
                                        v-html="x.text"
                                    ></option>
                                </select>
                            </td>

                            <!-- Cantidad -->
                            <td v-else-if="header.value=='Cantidad'" :key="key">
                                <input type="number"
                                    v-model="item.Cantidad"
                                    :class="{
                                        'input-cell': true,
                                        'input-invalid': form.errors.has(`${formKey}.detalles.${index}.Cantidad`)
                                    }"
                                    :title="form.errors.get(`${formKey}.detalles.${index}.Cantidad`) || '' "
                                >
                            </td>

                            <!-- Observaciones -->
                            <td v-else-if="header.value=='Observaciones'" :key="key">
                                <input
                                    v-model="item.Observaciones"
                                    class="input-cell"
                                >
                            </td>

                            <td v-else :key="key">
                                {{ item[header.value] }}
                            </td>

                        </template>
                    </tr>
                </tbody>
            </table>
        </v-card>

        <!-- </v-card-text> -->

        <BuscarMedicamento ref="buscarMedicamento" @click:agregar="handleBuscarMedicamento" />
        <BuscarProcedimiento ref="buscarProcedimiento" @click:agregar="handleBuscarProcedimiento" />
        <BuscarPaquetes ref="buscarPaquetes" @click:select="handleBuscarPaquetes" />
    </v-card>
</template>

<script>
export default {
    props: {
        title: { type: String },
        icon: { type: String },
        formKey: { type: String },
        headers: { type: Array, default: () => [] },
        form: { type: Object },
        diagnosticos: { type: Array, default: () => [] },
        vias: { type: Array, default: () => [] },
        dosis: { type: Array, default: () => [] },
        showAddPack: { type: Boolean, default: true },
        IdCuenta: { type: Number },
        almacenes: { type: Array, default: () => [] },
        puntos: { type: Object, default: () => {} },
    },

    data() {
        return {
            loadingPrecios: false,
            IdAlmacen: null,
        }
    },

    computed: {


        esFarmacia() {
            return this.form[this.formKey].IdPuntoCarga==5
        },

        recetaInfo() {
            if( this.form[this.formKey].idReceta ){
                return `[RECETA N° ${this.form[this.formKey].idReceta} - ${this.form[this.formKey].Estado}]`
            }
            return null
        },

        items() {
            return this.form[this.formKey].detalles || []
        },

        itemsFarm() {
            return this.form['farmacia'].detalles || []
        },

        IdPuntoCarga() {
            return this.form[this.formKey].IdPuntoCarga
        },

        IdTipoFinanciamiento() {
            return this.form.IdTipoFinanciamiento
        }
    },

    methods: {

        keyPunto(IdPuntoCarga) {
            let keyPunto = null
            for (const key in this.puntos) {
                const value = this.puntos[key]
                if(value==IdPuntoCarga){
                    keyPunto = key
                    break
                }
            }
            return keyPunto
        },

        changeAlmacen() {
            this.form[this.formKey].detalles = []
        },

        openBuscarMedicamento() {
            this.$refs.buscarMedicamento.openForm()
        },

        openBuscarProcedimiento() {
            this.$refs.buscarProcedimiento.openForm(
                this.form[this.formKey].IdPuntoCarga,
                this.form.IdCuenta,
            )
        },

        openBuscarPaquetes() {
            this.$refs.buscarPaquetes.openForm( this.IdPuntoCarga)
        },

        async handleBuscarMedicamento({ items }){
            // console.log('handleBuscarMedicamento', items)
            const add = await this.addMedicamentos(items, this.IdPuntoCarga)
            add && this.$refs.buscarMedicamento.closeForm()
        },

        async handleBuscarProcedimiento({ items }){
            // console.log('handleBuscarProcedimiento', items)
            const add = await this.addProcedimientos(items, this.IdPuntoCarga)
            add && this.$refs.buscarProcedimiento.closeForm()
        },

        async handleBuscarPaquetes({ item }){
            // console.log('handleBuscarProcedimiento', item)
            let procedimientos = []
            let medicamentos = []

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

            if(procedimientos.length) {
                let IdPuntos = procedimientos.map(x => x.IdPuntoCarga)
                IdPuntos = [...new Set(IdPuntos)] //unique

                IdPuntos.forEach( async (IdPunto) => {
                    const procedimientosPunto = procedimientos.filter(x => x.IdPuntoCarga == IdPunto)
                    await this.addProcedimientos(procedimientosPunto, IdPunto)
                })
            }

            const addM = await this.addMedicamentos(medicamentos, 5)
            // const addP = await this.addProcedimientos(procedimientos, this.IdPuntoCarga)
            addM && this.$refs.buscarPaquetes.closeForm()
        },

        async addProcedimientos(items, IdPuntoCarga) {
            const keyPunto = this.keyPunto(IdPuntoCarga)

            if(items.length){
                const loaded = await this.cargarPrecios(this.IdTipoFinanciamiento, items, IdPuntoCarga)
                
                if(loaded){
                    items.forEach(item => {
                        const itemFound = this.form[keyPunto].detalles.find(x => x.IdItem==item.IdProducto)
                        if(!itemFound) {
                            this.form[keyPunto].detalles.push({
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
                    // const loaded = await this.cargarSaldos(this.IdTipoFinanciamiento, medicamentos, 5)
                    items.forEach(item => {
                        const itemFound = this.itemsFarm.find(x => x.IdItem==item.IdProducto)
                        if(!itemFound) {
                            this.itemsFarm.push({
                                IdItem: item.IdProducto,
                                IdDiagnostico: null,
                                CodigoDiagnostico: null,
                                Cantidad: 1,
                                NombreItem: item.Nombre,
                                CodigoItem: item.Codigo,
                                Observaciones: null,

                                IdDosis: 0,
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

        removeItem(item, index) {
            this.items.splice(index, 1)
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
    }
}
</script>

<style scoped>
    table {
        table-layout: fixed
    }

    th, td {
        border-color: #E0E0E0;
    }

    td {overflow:hidden; white-space:nowrap}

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
