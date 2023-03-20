<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Buscar -->
                    <v-col cols="12" v-if="readonly==false">
                        <BuscadorDiagnostico ref="BuscadorDiagnostico" @selected="selectDx" />
                    </v-col>

                    <!-- Diagnostico -->
                    <v-col cols="12">
                        <v-text-field dense
                            label="Diagnostico"
                            :value="_codigoDiagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            disabled
                        ></v-text-field>
                    </v-col>
                    <!-- IdOrdenDx -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="meta.ordenesDx"
                            item-text="text2"
                            label="Orden"
                            v-model="form.IdOrdenDx"
                            hide-details="auto"
                            :error="form.errors.has('IdOrdenDx')"
                            :error-messages="form.errors.get('IdOrdenDx')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- IdSubClasificacionDx -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="_subClasificacionesDX"
                            item-text="text2"
                            :label="`Tipo`"
                            v-model="form.IdSubClasificacionDx"
                            hide-details="auto"
                            :error="form.errors.has('IdSubClasificacionDx')"
                            :error-messages="form.errors.get('IdSubClasificacionDx')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn text color="primary" block
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success" block
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error" block
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
    props: {
        IdClasificacion: { type: Number },
        readMode: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-emoticon-sick-outline',
            title: 'DIAGNOSTICO',
            dialog: false,
            saving: false,
            form: new Form({
                IdEvolucionDiagnostico: null,
                IdEvolucion: null,
                IdDiagnostico: null,
                IdOrdenDx: null,
                IdSubClasificacionDx: null,

                OrdenDx: null,
                SubClasificacionDx: null,
                Codigo: null,
                Diagnostico: null,
            }),

            action: null,
            itemIndex: null,
            buscandoDx: false,

            meta: {
                ordenesDx: [],
                subClasificacionesDX: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            tiposDx: [],
        }
    },

    mounted() {

    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },

        _subClasificacionesDX() {
            return this.meta.subClasificacionesDX.filter(x => x.IdClasificacionDx==this.IdClasificacion)
        },

        _codigoDiagnostico() {
            return (this.form.Codigo && this.form.Diagnostico)? `${this.form.Codigo} - ${this.form.Diagnostico}`: ''
        },
    },

    methods: {

        selectDx({item}) {
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.Codigo
            this.form.Diagnostico = item.Descripcion
        },

        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.itemIndex = index

            if(!this.loadedMeta) this.getMeta()

            if(action!='create'){
                this.form.fill(JSON.parse(JSON.stringify(item)))
            }else {
                this.form.IdEvolucion = item.IdEvolucion
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.itemIndex = null
        },

        handleSelectDiagnostico(item) {
            // console.log('handleSelectDiagnostico', item)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.$refs.BuscarDiagnostico.closeForm()
        },

        async buscarDxPorCodigo() {
            try {
                this.buscandoDx = true
                const data = await this.$store.dispatch('repo/main/diagnosticoPorCodigo', { Codigo: this.form.Codigo })
                if(data){
                    this.form.IdDiagnostico = data.IdDiagnostico
                    this.form.Codigo = data.CodigoCIE10.trim()
                    this.form.Diagnostico = data.Descripcion
                }else{
                    this.$toast('warning', 'El diagnostico no existe')
                }
            } catch (error) {
                if(error.response && error.response.status==422){
                    console.log(error.response)
                }else{
                    this.$toast('error', error.message)
                }
            } finally {
                this.buscandoDx = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaAtencionDiagnosticoForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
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
                const url = method=='POST'? `/emergencia/evolucion-diagnosticos`: `/emergencia/evolucion-diagnosticos/${this.form.IdEvolucionDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
