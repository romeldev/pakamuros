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
                            :items="ordenesDx"
                            item-text="text2"
                            label="Orden"
                            v-model="form.IdOrdenDx"
                            hide-details="auto"
                            :error="form.errors.has('IdOrdenDx')"
                            :error-messages="form.errors.get('IdOrdenDx')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- IdSubclasificacionDx -->
                    <v-col cols="12" sm="4">
                        <v-select dense
                            :items="tiposDx"
                            item-text="text2"
                            label="Tipo DX"
                            v-model="form.IdSubclasificacionDx"
                            hide-details="auto"
                            :error="form.errors.has('IdSubclasificacionDx')"
                            :error-messages="form.errors.get('IdSubclasificacionDx')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>

                    <!-- actions -->
                    <v-col cols="12" sm="4">
                        <v-btn text color="primary" block v-if="action=='create'" @click="onSubmit()">
                            Agregar
                        </v-btn>
                        <v-btn text color="success" block v-if="action=='edit'" @click="onSubmit()">
                            Modificar
                        </v-btn>
                        <v-btn text color="error" block v-if="action=='delete'" @click="onSubmit()">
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
        ordenesDx: { type: Array, default: () => [] },
        tiposDx: { type: Array, default: () => [] },
    },

    data() {
        return {
            title: 'DIAGNOSTICO',
            dialog: false,
            form: new Form({
                IdDiagnostico: null,
                IdOrdenDx: null,
                IdSubclasificacionDx: null,

                OrdenDx: null,
                SubclasificacionDx: null,
                Codigo: null,
                Diagnostico: null,
            }),

            action: null,
            itemIndex: null,
            buscandoDx: false,
        }
    },

    watch: {
        'form.IdOrdenDx': {
            immediate: true,
            handler(value) {
                const item = this.ordenesDx.find(x => x.value == value)
                this.form.OrdenDx = item? item.text: null
            },
        },
        'form.IdSubclasificacionDx': {
            immediate: true,
            handler(value) {
                const item = this.tiposDx.find(x => x.value == value)
                this.form.SubclasificacionDx = item? item.text: null
            },
        },
    },

    computed: {
        readonly() {
            return this.action == 'delete'
        }
    },

    methods: {
        openForm(action, item=null, index=null) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.item = item
            this.itemIndex = index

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

        onSubmit() {

            if(this.validarDatos()){
                this.$emit('click:submit', {
                    action: this.action,
                    item: this.form.data(),
                    index: this.itemIndex
                })
            }
        },

        handleSelectDiagnostico(item) {
            // console.log('handleSelectDiagnostico', item)
            this.form.IdDiagnostico = item.IdDiagnostico
            this.form.Codigo = item.CodigoCIE10.trim()
            this.form.Diagnostico = item.Descripcion
            this.$refs.BuscarDiagnostico.closeForm()
        },

        validarDatos() {
            this.form.clear()
            if(!this.form.IdDiagnostico) {
                this.form.errors.set('IdDiagnostico', 'Ingrese un diagnostico')
            }
            if(!this.form.IdOrdenDx) {
                this.form.errors.set('IdOrdenDx', 'Ingrese el orden')
            }
            if(!this.form.IdSubclasificacionDx) {
                this.form.errors.set('IdSubclasificacionDx', 'Ingrese el tipo')
            }

            return this.form.errors.any()==false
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
    }
}
</script>

<style>

</style>
