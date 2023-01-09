<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }} - {{ form.PuntoCarga }}

                <v-btn icon class="ml-3" @click="generateTicket()">
                    <v-icon small>mdi-receipt</v-icon>
                </v-btn>

                <v-btn icon small @click="openBuscarProcedimiento()">
                    <v-icon small>mdi-plus</v-icon>
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-data-table
                    :headers="headers"
                    :items="form.detalles"
                    hide-default-footer
                    disable-filtering
                    disable-pagination
                    disable-sort
                    mobile-breakpoint="0"
                >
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

                    <!-- Observacion-->
                    <template v-slot:[`item.Observacion`]="{ item, index }">
                        <textarea rows="1"
                            v-model="item.Observacion"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.Observacion`)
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
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                >Guardar</v-btn>
            </v-card-actions>
        </v-card>

        <BuscarProcedimiento ref="BuscarProcedimiento"
            @click:agregar="handleBuscarProcedimiento"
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
                detalles: [],
                IdCuenta: null,
                IdAtencion: null,
                SecuenciaEstancia: null,

                PuntoCarga: null,
            }),

            index: null,
            action: null,

            headers: [
                { value: 'Nombre', text: ' NOMBRE' },
                { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                { value: 'Hay', text: 'HAY', width: '30', align: 'center' }, //Hay Cpt
                { value: 'Observaciones', text: 'OBS', width: '200', align: 'center' },
                { value: 'actions', text: '', width: '50', align: 'center' },
            ],

            items: [],
            loadedItems: false,
        }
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

        async handleBuscarProcedimiento({ items }){
            // console.log('handleBuscarProcedimiento', items)
            const add = await this.addProcedimientos(items, this.form.IdPunto)
            add && this.$refs.BuscarProcedimiento.closeForm()
        },

        removeItem(item, index) {
            this.form.detalles.splice(index, 1)
        },

        openForm({action, item, index}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index
            this.form.fill(item)
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            this.index = null
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/recetasP`: `/emergencia/recetasP/${this.form.IdReceta}`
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

        async addProcedimientos(items, IdPuntoCarga) {
            items.forEach(item => {
                const itemFound = this.form.detalles.find(x => x.IdProducto==item.IdProducto)
                if(!itemFound) {
                    this.form.detalles.push({
                        IdSolicitudProc: null,
                        IdCuenta: this.IdCuenta,
                        IdProducto: item.IdProducto,
                        NombreProducto: item.Nombre,
                        Cantidad: 1,
                        Observacion: null,
                    })
                }
            })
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
