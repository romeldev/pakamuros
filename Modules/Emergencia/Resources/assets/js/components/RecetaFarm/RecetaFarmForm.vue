<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-btn icon small @click="openBuscarMedicamento()">
                    <v-icon small>mdi-plus</v-icon>
                </v-btn>

                <v-btn icon small class="ml-3" @click="openBuscarPaquetes()" title="Paquetes">
                    <v-icon small>mdi-package</v-icon>
                </v-btn>

                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="py-0">
                <v-data-table
                    :headers="headers"
                    :items="form.Detalles"
                    hide-default-footer
                    disable-filtering
                    disable-pagination
                    disable-sort
                    mobile-breakpoint="0"
                >
                    <!-- IdDiagnostico -->
                    <template v-slot:[`item.IdDiagnostico`]="{ item, index }" >
                        <select
                            v-model="item.IdDiagnostico"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`Detalles.${index}.IdDiagnostico`)
                            }"
                            :title="form.errors.get(`Detalles.${index}.IdDiagnostico`) || '' "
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
                                'input-invalid': form.errors.has(`Detalles.${index}.Cantidad`)
                            }"
                            :title="form.errors.get(`Detalles.${index}.Cantidad`) || '' "
                        >
                    </template>

                    <!-- Frecuencia -->
                    <template v-slot:[`item.Frecuencia`]="{ item, index }">
                        <select
                            v-model="item.Frecuencia"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`Detalles.${index}.Frecuencia`)
                            }"
                        >
                            <option
                                v-for="(x, key) in frecuencias"
                                :key="key"
                                :value="x.Descripcion"
                                v-html="x.Descripcion"
                            ></option>
                        </select>
                    </template>

                    <!-- IdDosis -->
                    <template v-slot:[`item.IdDosis`]="{ item, index }">
                        <select
                            v-model="item.IdDosis"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`Detalles.${index}.IdDosis`)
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
                                'input-invalid': form.errors.has(`Detalles.${index}.IdVia`)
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

                    <!-- Hay -->
                    <template v-slot:[`item.Hay`]="{ item }" >
                        <input type="checkbox" v-model="item.Hay" tabindex="-1">
                    </template>

                    <!-- Actions -->
                    <template v-slot:[`item.actions`]="{ item, index }" >
                        <v-btn @click="removeItem(item, index )" icon small tabindex="-1">
                            <v-icon small>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
            <v-card-actions>
                <v-btn
                    @click="$emit('generaTicket', form.data())"
                    v-if="form.IdReceta"
                    text
                    color="info"
                >
                    <v-icon left>mdi-receipt</v-icon>
                    Ticket
                </v-btn>
                <v-btn
                    @click="$emit('generaPrescripcion', form.data())"
                    v-if="form.IdReceta"
                    text
                    color="info"
                >
                    <v-icon left>mdi-book-open</v-icon>
                    Prescripcion
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='create'"
                >Crear</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='edit'"
                >Modificar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='delete'"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>

        <BuscarMedicamento ref="BuscarMedicamento"
            @click:select="handleBuscarMedicamento"
            :farmacias="meta.farmacias"
        />

        <BuscarPaquetes ref="BuscarPaquetes"
            @click:select="handleBuscarPaquetes"
            :diagnosticos="diagnosticos"
            :farmacias="meta.farmacias"
        />
    </v-dialog>
</template>

<script>
export default {
    props: {
        atencion: { type: Object, default: () => {} },
        estancia: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'RECETA - MEDICAMENTOS',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdReceta: null,
                Fecha: null,
                IdPuntoCarga: null,
                IdServicio: null,
                IdMedico: null,
                IdEstado: 1,
                IdCuenta: null,
                IdAtencion: null,
                SecuenciaEstancia: null,
                IdEvolucion: null,
                PuntoCarga: null,
                Detalles: [],
            }),

            index: null,
            action: null,

            headers: [
                { value: 'Nombre', text: ' NOMBRE' },
                { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                { value: 'Hay', text: 'HAY', width: '30', align: 'center' }, //Hay haySaldo
                { value: 'IdVia', text: 'VIA', width: '130', align: 'center'  },
                { value: 'IdDosis', text: 'DOSIS', width: '80' },
                { value: 'Frecuencia', text: 'FRECUENCIA', width: '200', align: 'center' },
                { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                { value: 'actions', text: '', width: '50', align: 'center'  }
            ],

            items: [],
            loadedItems: false,

            meta: {
                vias: [],
                dosis: [],
                puntosConPaquetes: [],
                farmacias: [],
            },
            metaLoaded: false,
            loadingMeta: false,

            frecuencias: [
                { Descripcion: '---', Factor: null },
                { Descripcion: 'C/ 2 Horas', Factor: 2 },
                { Descripcion: 'C/ 4 Horas', Factor: 4 },
                { Descripcion: 'C/ 6 Horas', Factor: 6 },
                { Descripcion: 'C/ 8 Horas', Factor: 8 },
                { Descripcion: 'C/ 12 Horas', Factor: 12 },
                { Descripcion: 'C/ 24 Horas', Factor: 24 },
            ],
        }
    },

    watch: {
        'form.Detalles': {
            deep: true,
            handler(Detalles) {
                Detalles.map(detalle => {

                    const factor = this.frecuencias.find(x => x.Descripcion == detalle.Frecuencia)?.Factor

                    if(factor) {
                        detalle.Cantidad = detalle.IdDosis * (24/factor)
                    }else {
                        // detalle.Cantidad = 0
                    }
                })
            }
        }
    },

    methods: {
        generateTicket(item) {
            const url = `/emergencia/solicitud-procedimientos/ticket?IdCuenta=${this.IdCuenta}`
            window.open(url, '_blank')
        },

        openBuscarMedicamento() {
            this.$refs.BuscarMedicamento.openForm(
                this.atencion.IdTipoFinanciamiento,
            )
        },

        openBuscarPaquetes() {
            this.$refs.BuscarPaquetes.openForm(
                this.form.IdPuntoCarga,
                this.atencion.IdCuenta,
                this.atencion.IdTipoFinanciamiento
            )
        },

        async handleBuscarPaquetes({ paquete, diagnostico, IdFarmacia=null }){
            // console.log('handleBuscarPaquetes', paquete, diagnostico)
            // set precios y saldos de acuerdo al financiamiento y la farmacia respectivamente
            // console.log('IdFarmacia', IdFarmacia);

            paquete.items.map(item => {
                item.precios = item.precios.filter(precio => precio.IdTipoFinanciamiento == this.atencion.IdTipoFinanciamiento)

                if(IdFarmacia==-1 || IdFarmacia==0){
                    item.saldos = item.saldos_farm
                }else{
                    item.saldos = item.saldos_farm.filter(saldo => saldo.idAlmacen==IdFarmacia)
                }
                console.log(item);
            })

            paquete.items.forEach(item => {
                const foundItem = this.form.Detalles.find(x => x.IdItem == item.IdProducto)
                if(foundItem){
                    this.$toast('warning', `El procedimiento ${item.Nombre} ya fue agregado`, {position: 'toast-top-center'})
                }else{
                    this.addItem(item, diagnostico.value)
                }
            })
            this.$refs.BuscarPaquetes.closeForm()
        },

        async handleBuscarMedicamento({ item }){
            // console.log('_item', item)
            const foundItem = this.form.Detalles.find(x => x.IdItem == item.IdProducto)
            if(foundItem){
                this.$toast('warning', `El medicamento ${item.Nombre} ya fue agregado`, {position: 'toast-top-center'})
                return
            }
            this.addItem(item)
            this.$toast('info', `Se agregó ${item.Nombre}`)

            // this.$refs.BuscarMedicamento.closeForm()
        },

        addItem(item, IdDiagnostico=null){
            const saldo = this.calSaldo(item.saldos)
            const precio = this.calPrecio(item.precios)
            // console.log('total: ', saldo)
            // console.log('precio: ', precio)

            const med = {
                IdItem: item.IdProducto,
                Cantidad: 1,
                Precio: precio,
                IdEstadoDetalle: 1, // Recetado
                Frecuencia: null,
                IdDiagnostico: IdDiagnostico,
                Nombre: item.Nombre,
                IdDosis: 0,
                IdVia: 0,
                Hay: (saldo>0),
            }
            this.form.Detalles.push(med)


        },

        calPrecio(precios=[]){
            let precio = precios[0] || null
            return precio? precio.PrecioUnitario: 0
        },

        calSaldo(saldos=[]) {
            return saldos.reduce( (a, b) => {
                return a + parseFloat(b.cantidad)
            }, 0);
        },

        removeItem(item, index) {
            this.form.Detalles.splice(index, 1)
        },

        openForm({action, item, index}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index
            this.form.fill(item)

            if(!this.loadedMeta){
                this.getMeta()
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            this.index = null
        },

        async onSubmit() {
            if( this.action=='delete' && !confirm("¿Desea eliminar el registro?")) { return }
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/receta-farms`: `/emergencia/receta-farms/${this.form.IdReceta}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Solicitud Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Solicitud Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Solicitud Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFormRecetas',
                    IdTipoServicio: this.estancia.IdTipoServicio,
                    IdServicio: this.estancia.IdServicio,
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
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
