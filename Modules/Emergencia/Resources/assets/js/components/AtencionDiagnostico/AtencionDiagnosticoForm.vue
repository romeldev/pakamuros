<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                A: {{ IdAtencion }} |
                V: {{ IdVisitaMedica }} |
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Codigo -->
                    <v-col cols="12" sm="3">
                        <v-text-field dense
                            label="Codigo"
                            v-model="form.Codigo"
                            hide-details="auto"
                            :error="form.errors.has('Codigo')"
                            :error-messages="form.errors.get('Codigo')"
                            append-icon="mdi-magnify"
                            @click:append="$refs.BuscarDiagnostico.openForm()"
                            @keyup.enter="buscarDxPorCodigo()"
                            :loading="buscandoDx"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- Diagnostico -->
                    <v-col cols="12" sm="9">
                        <v-text-field dense
                            label="Diagnostico"
                            v-model="form.Diagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            readonly
                        ></v-text-field>
                    </v-col>
                    <!-- IdOrdenDx -->
                    <v-col cols="12" sm="4">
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
                    <v-col cols="12" sm="4">
                        <v-select dense
                            :items="_subClasificacionesDX"
                            item-text="text2"
                            label="Tipo"
                            v-model="form.IdSubClasificacionDx"
                            hide-details="auto"
                            :error="form.errors.has('IdSubClasificacionDx')"
                            :error-messages="form.errors.get('IdSubClasificacionDx')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>

                    <!-- actions -->
                    <v-col cols="12" sm="4">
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
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>

        <BuscarDiagnostico ref="BuscarDiagnostico" @click:select="handleSelectDiagnostico"/>
    </v-dialog>
</template>

<script>

export default {
    props: {
        IdAtencion: { type: Number },
        IdClasificacion: { type: Number },
        IdVisitaMedica: { type: Number },
    },

    data() {
        return {
            title: 'DIAGNOSTICO',
            dialog: false,
            saving: false,
            form: new Form({
                IdAtencionDiagnostico: null,
                IdAtencion: null,
                IdVisitaMedica: null,

                IdDiagnostico: null,
                IdOrdenDx: null,
                IdSubClasificacionDx: null,

                OrdenDx: null,
                SubclasificacionDx: null,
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

    watch: {
        'form.IdOrdenDx': {
            immediate: true,
            handler(value) {
                const item = this.meta.ordenesDx.find(x => x.value == value)
                this.form.OrdenDx = item? item.text: null
            },
        },
        'form.IdSubClasificacionDx': {
            immediate: true,
            handler(value) {
                const item = this._subClasificacionesDX.find(x => x.value == value)
                this.form.SubclasificacionDx = item? item.text: null
            },
        },
    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },

        _subClasificacionesDX() {
            return this.meta.subClasificacionesDX.filter(x => x.IdClasificacionDx==this.IdClasificacion)
        }
    },

    methods: {
        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.item = item
            this.itemIndex = index

            if(!this.loadedMeta) this.getMeta()

            if(action!='create'){
                this.form.fill(JSON.parse(JSON.stringify(item)))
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
            this.form.IdAtencion = this.IdAtencion
            this.form.IdVisitaMedica = this.IdVisitaMedica
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/atencion-diagnosticos`: `/emergencia/atencion-diagnosticos/${this.form.IdAtencionDiagnostico}`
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
