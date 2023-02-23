<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }} - {{ form.PuntoCarga }}

                <v-btn icon small @click="openBuscarProcedimiento()">
                    <v-icon small>mdi-plus</v-icon>
                </v-btn>

                <v-btn icon small class="ml-3" @click="openBuscarPaquetes()" title="Paquetes" v-if="_showAddPack">
                    <v-icon small>mdi-package</v-icon>
                </v-btn>

                <BuscadorExamen
                    :IdPuntoCarga="form.IdPuntoCarga"
                    @click:row="handleBuscarProcedimiento({item: $event})"
                />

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

                    <!-- Observaciones -->
                    <template v-slot:[`item.Observaciones`]="{ item, index }">
                        <textarea rows="1"
                            v-model="item.Observaciones"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`Detalles.${index}.Observaciones`)
                            }"
                            placeholder="..."
                        />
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
                    @click="generateTicket()"
                    v-if="form.IdReceta"
                    text
                    color="info"
                >
                    <v-icon left>mdi-printer</v-icon>
                    Ticket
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

        <BuscarProcedimiento ref="BuscarProcedimiento"
            @click:select="handleBuscarProcedimiento"
        />

        <BuscarPaquetes ref="BuscarPaquetes"
            @click:select="handleBuscarPaquetes"
            :diagnosticos="diagnosticos"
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
            icon: 'mdi-ab-testing',
            title: 'SOLICITUD',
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
                Detalles: [],
                IdCuenta: null,
                IdAtencion: null,
                SecuenciaEstancia: null,
                IdEvolucion: null,
                PuntoCarga: null,
            }),

            index: null,
            action: null,

            headers: [
                { value: 'Nombre', text: ' NOMBRE' },
                { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                { value: 'Observaciones', text: 'OBSERVACIONES', width: '200', align: 'center' },
                { value: 'actions', text: '', width: '50', align: 'center' },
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
        }
    },

    computed: {
        _showAddPack() {
            return this.meta.puntosConPaquetes.includes(this.form.IdPuntoCarga)
        },
    },

    methods: {
        generateTicket(item) {
            const url = `/emergencia/solicitud-procedimientos/ticket?IdCuenta=${this.IdCuenta}`
            window.open(url, '_blank')
        },

        openBuscarProcedimiento() {
            this.$refs.BuscarProcedimiento.openForm(
                this.form.IdPuntoCarga,
                this.atencion.IdCuenta,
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

        async handleBuscarPaquetes({ paquete, diagnostico }){
            // console.log('handleBuscarPaquetes', paquete, diagnostico)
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

        async handleBuscarProcedimiento({ item }){
            console.log('handleBuscarProcedimiento', item)
            const foundItem = this.form.Detalles.find(x => x.IdItem == item.IdProducto)
            if(foundItem){
                this.$toast('warning', `El procedimiento ${item.Nombre} ya fue agregado`, {position: 'toast-top-center'})
                return
            }
            this.addItem(item)
            // this.$refs.BuscarProcedimiento.closeForm()
        },

        addItem(item, IdDiagnostico=null){
            const precio = item.precios[0] || null;
            const proc = {
                IdItem: item.IdProducto,
                Cantidad: 1,
                Precio: precio? precio.PrecioUnitario: 0,
                IdEstadoDetalle: 1, // Recetado
                Observaciones: null,
                IdDiagnostico: IdDiagnostico,
                Nombre: item.Nombre,
            }
            this.form.Detalles.push(proc)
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
                const url = method=='POST'? `/emergencia/receta-servs`: `/emergencia/receta-servs/${this.form.IdReceta}`
                const {data} = await this.form.submit(method, url)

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
