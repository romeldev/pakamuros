<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}

                <BuscadorInsumo class="ml-3"
                    :IdFarmacia="8"
                    @click:row="handleBuscar"
                    title="Insumos"
                    v-if="readMode==false"
                />

                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Fecha -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                            readonly
                        ></v-text-field>
                    </v-col>

                    <!-- Insumos -->
                    <v-col cols="12">
                        <v-data-table
                            :headers="headers"
                            :items="form.Insumos"
                            disable-filtering
                            disable-pagination
                            disable-sort
                            hide-default-footer
                        >
                            <template v-slot:[`item.Cantidad`]="{ item, index }">
                                <v-text-field dense outlined class="text-center"
                                    type="number"
                                    v-model="item.Cantidad"
                                    hide-details="auto"
                                    :error="form.errors.has(`Insumos.${index}.Cantidad`)"
                                    :error-messages="form.errors.get(`Insumos.${index}.Cantidad`)"
                                ></v-text-field>
                            </template>
                            <template v-slot:[`item.actions`]="{ item, index }">
                                <v-btn icon @click="removeItem(item, index)">
                                    <v-icon>mdi-delete</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Guardar</v-btn>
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
    </v-dialog>
</template>

<script>
export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdAtencion: { type: Number },
        IdEmpleado: { type: Number },
        SecuenciaEstancia: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-file-document-arrow-right-outline',
            title: 'SOLICITUD DE INSUMOS',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/solicitudes-insumos',

            form: new Form({
                IdSolicitudInsumo: null,
                IdAtencion: null,
                IdEmpleado: null,
                SecuenciaEstancia: null,
                Fecha: null,
                Insumos: [],
            }),

            index: null,
            action: null,

            headers: [
                { text: 'CODIGO', value: 'CodigoInsumo' },
                { text: 'NOMBRE', value: 'NombreInsumo' },
                { text: 'CANTIDAD', value: 'Cantidad', align: 'center', width: '110' },
                { text: '', value: 'actions' },
            ],
        }
    },

    mounted() {
        // this.open({
        //     action: 'create',
        //     item: {
        //         IdAtencion: 460407,
        //         IdEmpleado: 4792,
        //         SecuenciaEstancia: 2,
        //     },
        //     index: 0,
        // })
    },

    methods: {

        handleBuscar({item}) {
            this.addItem(item)
        },

        addItem(item) {
            const index = this.form.Insumos.find(i => i.IdProducto == item.IdProducto)
            if(index){
                this.$toast('error', 'El insumo ya se encuentra en la lista')
                return
            }

            this.form.Insumos.push({
                IdProducto: item.IdProducto,
                NombreInsumo: item.Nombre,
                CodigoInsumo: item.Codigo,
                Cantidad: 1,
            })
        },

        removeItem(item, index) {
            this.form.Insumos.splice(index, 1)
        },

        async open({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if(action==='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.IdEmpleado = item.IdEmpleado
                this.form.SecuenciaEstancia = item.SecuenciaEstancia

                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaEvolucionForm',
                }
                const {data} = await axios.get(`/enfermeria/common`, {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSolicitudInsumo}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Solicitud de insumos registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Solicitud de insumos actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Solicitud de insumos eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.$emit('submited', { item: data.data })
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
    .text-center >>> input {
        text-align: center
    }
</style>
