<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Buscar -->
                    <v-col cols="12">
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
                        <v-select dense
                            :items="tiposDx"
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
import { mapState } from 'vuex'

export default {
    props: {
        IdClasificacion: { type: Number },
        readMode: { type: Boolean },
    },

    data() {
        return {
            title: 'DIAGNOSTICO',
            dialog: false,
            saving: false,
            form: new Form({
                IdAtencionDiagnostico: null,
                IdAtencion: null,
                IdClasificacionDx: null,

                IdDiagnostico: null,
                IdSubClasificacionDx: null,
                IdOrdenDx: null,

                Codigo: null,
                Diagnostico: null,
            }),

            action: null,
            index: null,
        }
    },

    mounted() {

    },

    computed: {
        readonly() {
            return this.action == 'delete'
        },

        ...mapState({
            subclasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
            ordenesDx: state => state.repo.maestras.ordenesDx,
        }),

        tiposDx() {
            return this.subclasificacionesDx.filter(x => x.IdClasificacionDx == this.form.IdClasificacionDx)
        },

        _codigoDiagnostico() {
            return (this.form.Codigo && this.form.Diagnostico)? `${this.form.Codigo} - ${this.form.Diagnostico}`: ''
        },
    },

    methods: {

        selectDx({item}) {
            console.log('selectDx', item)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.Codigo
            this.form.Diagnostico = item.Descripcion
        },

        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            if(action!='create'){
                this.form.fill(JSON.parse(JSON.stringify(item)))
            }else {
                this.form.IdAtencion = item.IdAtencion
                this.form.IdClasificacionDx = item.IdClasificacionDx
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.index = null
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
                const url = method=='POST'? `/emergencia/atencion-diagnosticos`: `/emergencia/atencion-diagnosticos/${this.form.IdAtencionDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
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
