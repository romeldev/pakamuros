<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}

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
        IdTipoFinanciamiento: { type: Number },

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
                Fecha: null,
                IdCuenta: this.IdCuenta,
                detalles: [],
            }),

            index: null,
            action: null,

            headers: [
                { text: 'ID', value: 'IdSolicitudProc' },
                { value: 'NombreProducto', text: ' NOMBRE' },
                { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                { value: 'Observacion', text: 'OBS', width: '200', align: 'center' },
                { value: 'actions', text: '', width: '50', align: 'center'  },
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
                null,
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

        openForm(){
            this.form.clear()
            this.dialog = true
            this.form.IdCuenta = this.IdCuenta
            if(!this.loadedItems) this.getItems()
        },

        closeForm(){
            this.form.clear()
            this.dialog = false
        },

        async getItems() {
            try {
                this.loading = true
                const params = {
                    IdCuenta: this.IdCuenta
                }
                const {data} = await this.form.get(`/emergencia/solicitud-procedimientos`, {params})
                this.form.detalles = data.data
                this.loadedItems = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `/emergencia/solicitud-procedimientos`
                const {data} = await this.form.submit(method, url)

                console.log(data.data);
                this.form.detalles = data.data
                this.$toast('success', 'Datos guardados!')
                return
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
