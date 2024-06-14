<template>
    <v-dialog v-model="dialog" width="360" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            v-model="form.FechaRegistro"
                            hide-details="auto"
                            :error="form.errors.has('FechaRegistro')"
                            :error-messages="form.errors.get('FechaRegistro')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <table width="100%" border="0">
                            <thead>
                                <tr>
                                    <th class="center" width="150">DESCRIPCIÓN</th>
                                    <th class="center">VALOR</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-for="(detalle, key) in form.Detalles" :key="detalle.Codigo">
                                    <td>
                                        <v-input dense hide-details="auto">{{ detalle.Descripcion+' - '+key }}</v-input>
                                    </td>
                                    <td>
                                        <v-text-field dense outlined
                                            v-model="detalle.Valor"
                                            hide-details="auto"
                                            :error="form.errors.has(`Detalles.${key}.Valor`)"
                                            :error-messages="form.errors.get(`Detalles.${key}.Valor`)"
                                        ></v-text-field>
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
            apiResource: '/enfermeria/egresos24',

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
            let diuresis = isNaN(parseFloat(this.form.Diuresis)) ? 0 : parseFloat(this.form.Diuresis);
            let deposicion = isNaN(parseFloat(this.form.Deposicion)) ? 0 : parseFloat(this.form.Deposicion);
            let vomito = isNaN(parseFloat(this.form.Vomito)) ? 0 : parseFloat(this.form.Vomito);
            let aspiracion = isNaN(parseFloat(this.form.Aspiracion)) ? 0 : parseFloat(this.form.Aspiracion);
            let drenaje = isNaN(parseFloat(this.form.Drenaje)) ? 0 : parseFloat(this.form.Drenaje);
            let otros1 = isNaN(parseFloat(this.form.Otros1)) ? 0 : parseFloat(this.form.Otros1);
            let otros2 = isNaN(parseFloat(this.form.Otros2)) ? 0 : parseFloat(this.form.Otros2);

            return diuresis + deposicion + vomito + aspiracion + drenaje + otros1 + otros2;
        }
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
                        Descripcion: item.Descripcion,
                        Editable: item.Editable,
                        Valor: null,
                    }
                })
            }else{
                this.form.fill(JSON.parse(JSON.stringify(item)))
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSignoVital}`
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
                const {data} = await this.form.get('/enfermeria/common', {params})
                this.meta = data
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

</style>
