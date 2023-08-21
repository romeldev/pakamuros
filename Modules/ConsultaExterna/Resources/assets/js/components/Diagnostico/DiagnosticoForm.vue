<template>
    <v-row>
        <!-- IdDiagnostico -->
        <v-col cols="12" sm="12" md="8">
            <SelectDx
                v-model="form.IdDiagnostico"
                :error="form.errors.has('IdDiagnostico')"
                :error-messages="form.errors.get('IdDiagnostico')"
                ref="SelectDx"
            />
        </v-col>

        <!-- IdSubClasificacionDx -->
        <v-col cols="12" sm="6" md="3">
            <v-select dense outlined
                :items="SubClasificacionesDx.filter(x => x.IdClasificacionDx==form.IdClasificacionDx)"
                label="Tipo"
                v-model="form.IdSubClasificacionDx"
                hide-details="auto"
                :error="form.errors.has('IdSubClasificacionDx')"
                :error-messages="form.errors.get('IdSubClasificacionDx')"
            ></v-select>
        </v-col>
        <v-col cols="12" sm="6" md="1">
            <v-btn color="primary" icon @click="onSubmit()" v-if="action=='create'" :loading="saving">
                <v-icon>mdi-content-save-plus-outline</v-icon>
            </v-btn>
            <v-btn color="success" icon @click="onSubmit()" v-if="action=='edit'" :loading="saving">
                <v-icon>mdi-content-save-edit-outline</v-icon>
            </v-btn>
        </v-col>
    </v-row>
</template>

<script>
import SelectDx from './SelectDx.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
    },

    components: {
        SelectDx,
    },

    data() {
        return {
            apiResource: '/externa/atencion-diagnosticos',
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdAtencionDiagnostico: null,
                IdAtencion: null,
                IdDiagnostico: null,
                IdClasificacionDx: null,
                IdSubClasificacionDx: null,
                LabConfHis: null,
                GrupoHis: 0,
                SubGrupoHis: 0,
                IdOrdenDx: null, // siempre null
            }),

            action: 'create',
        }
    },

    watch: {
        IdAtencion: {
            immediate: true,
            handler(val) {
                this.form.IdAtencion = val
            }
        },
        IdClasificacionDx: {
            immediate: true,
            handler(val) {
                this.form.IdClasificacionDx = val
                console.log('set IdClasificacionDx in form', this.form.data())
            }
        },
    },

    computed: {
        _Diagnostico() {
            if(this.form.IdDiagnostico){
                return `${this.form.Codigo} - ${this.form.Diagnostico}`
            }else {
                return null
            }
        }
    },

    methods: {

        open({action='create', item=null}){
            this.form.clear()
            this.form.reset()
            this.action = action

            if(action!='create'){
                this.form.fill(item)
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = 'create'

            this.$refs.SelectDx.initFocus()
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdAtencionDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>
