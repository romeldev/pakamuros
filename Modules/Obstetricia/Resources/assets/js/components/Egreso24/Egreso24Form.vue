<template>
    <v-dialog v-model="dialog" width="480" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            v-model="form.FechaRegistro"
                            hide-details="auto"
                            :error="form.errors.has('FechaRegistro')"
                            :error-messages="form.errors.get('FechaRegistro')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-card outlined>
                            <!-- <v-select dense outlined
                                :items="meta.Parametros"
                                item-text="Descripcion"
                                item-value="Codigo"
                                type="datetime-local"
                                hide-details="auto"
                            ></v-select> -->
                            <table class="table custom-table mb-0" dense>
                                <thead>
                                    <tr>
                                        <th class="center">DESCRIPCIÓN</th>
                                        <th class="center" width="150">VALOR</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <tr v-for="(detalle, key) in form.Detalles" :key="key">
                                        <td>
                                            <input
                                                v-model="detalle.Descripcion"
                                                :class="{
                                                    'input-cell': true,
                                                    'input-invalid': form.errors.has(`Detalles.${key}.Descripcion`)
                                                }"
                                                :title="form.errors.get(`Detalles.${key}.Descripcion`)"
                                                :readonly="!detalle.Editable"
                                                :placeholder="detalle.Editable? 'otros': ''"
                                                :tabindex="detalle.Editable? 0: -1"
                                            >
                                        </td>
                                        <td>
                                            <input
                                                type="number"
                                                v-model="detalle.Valor"
                                                :class="{
                                                    'input-grey': true,
                                                    'input-cell': true,
                                                    'input-invalid': form.errors.has(`Detalles.${key}.Valor`)
                                                }"
                                                :readonly="readonly"
                                                :title="form.errors.get(`Detalles.${key}.Valor`)"
                                            >
                                        </td>
                                    </tr>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th>TOTAL</th>
                                        <th>{{_total}}</th>
                                    </tr>
                                </tfoot>

                            </table>
                        </v-card>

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
    data() {
        return {
            icon: 'mdi-water-minus',
            title: 'EGRESOS EN 24 HORAS',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/obstetricia/egresos24',

            form: new Form({
                IdEgreso: null,
                IdAtencion: null,
                IdEstancia: null,
                FechaRegistro: null,
                Detalles: [],
            }),

            action: null,

            meta: { Parametros: [] },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        _total(){
            const total = this.form.Detalles.reduce((acc, item) => {
                const valor = isNaN(parseFloat(item.Valor)) ? 0 : parseFloat(item.Valor)
                return acc + valor
            }, 0)

            return total
        },

        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        clearable() {
            return ['create', 'edit'].includes(this.action);
        },
    },

    methods: {
        async open({action='create', item=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(action==='create'){
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD HH:mm')
                this.form.IdAtencion = item.IdAtencion
                this.form.IdEstancia = item.IdEstancia
                this.form.Detalles = this.meta.Parametros.map( item => {
                    return {
                        Codigo: item.Codigo,
                        Editable: item.Editable,
                        Descripcion: item.Editable? null: item.Descripcion,
                        Valor: null,
                    }
                })
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.FechaRegistro = this.$moment(itemTmp.FechaRegistro).format('YYYY-MM-DD HH:mm')
                itemTmp.Detalles = this.meta.Parametros.map( param => {
                    const detalle = item.Detalles.find( d => d.Codigo == param.Codigo)
                    return {
                        Codigo: param.Codigo,
                        Editable: param.Editable,
                        Descripcion: param.Editable? (detalle?.Descripcion || null): param.Descripcion,
                        Valor: detalle? detalle.Valor: null,
                    }
                })
                this.form.fill(itemTmp)
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdEgreso}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Egreso en 24 horas registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Egreso en 24 horas actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Egreso en 24 horas eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                }

                this.$emit('submited', { item: data.data })

                this.close()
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
                    service: 'getMetaEgreso24Form',
                }
                const {data} = await this.form.get('/obstetricia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', 'Ocurrion un error al cargar los metadatos')
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style scoped>
    .custom-table >>> td {
        padding: 0 !important;

    }

    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last: left !important;

        /* alto total de la celda */
        height: 36px !important;
        padding-left: 5px !important;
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

    .input-grey {
        background-color: #e8e8e8 !important;
    }
</style>
