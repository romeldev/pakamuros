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
                <v-btn fab dark x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Buscar -->
                    <v-col cols="12" v-if="!readonly">
                        <BuscadorDiagnostico ref="BuscadorDiagnostico" @selected="selectDx" />
                    </v-col>

                    <!-- Diagnostico -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Diagnóstico"
                            :value="_codigoDiagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            readonly
                        ></v-text-field>
                    </v-col>
                    <!-- IdOrdenDx -->
                    <v-col cols="12" sm="6">
                        <v-select dense outlined
                            :items="ordenesDx"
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
                        <v-select dense outlined
                            :items="_subClasificacionesDX"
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
                <v-btn color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
                </v-btn>
                <v-btn color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        IdClasificacion: { type: Number },
        readMode: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-loupe',
            title: 'DIAGNÓSTICO',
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
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },

        ...mapState({
            ordenesDx: state => state.repo.maestras.ordenesDx,
            subClasificacionesDX: state => state.repo.maestras.subclasificacionesDx,
        }),

        _subClasificacionesDX() {
            return this.subClasificacionesDX.filter(x => x.IdClasificacionDx==this.IdClasificacion)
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
