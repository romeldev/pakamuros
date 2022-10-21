<template>
    <v-dialog v-model="dialog" width="500" scrollable persistent>
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdDiagnostico -->
                    <v-col cols="12">
                        <v-autocomplete dense
                            :items="meta.diagnosticos"
                            item-text="text2"
                            label="Diagnostico"
                            v-model="form.IdDiagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')"
                            :loading="loadingMeta"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdTipoDiagnostico -->
                    <v-col cols="12">
                        <v-select dense
                            :items="meta.tipos"
                            label="Tipo"
                            v-model="form.IdTipoDiagnostico"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoDiagnostico')"
                            :error-messages="form.errors.get('IdTipoDiagnostico')"
                            :loading="loadingMeta"
                        ></v-select>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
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
            icon: 'mdi-file-eye-outline',
            title: 'DIAGNOSTICO',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdAtencionDiagnostico: null,
                IdAtencion: null,
                IdClasificacionDx: 2,
                IdDiagnostico: null,
                IdSubclasificacionDx: null,
                labConfHIS: null,
                GrupoHIS: null,
                SubGrupoHIS: null,

                idOrdenDx: null, // new
                idTipoDiagnostico: null, // new
            }),

            meta: {
                tipos: [],
                diagnosticos: [],
            },

            metaLoaded: false,

            index: null,
            action: null,

            // sghTiposDiagnostico.sghHospitalizacionIngreso=2
        }
    },

    mounted() {

    },

    methods: {
        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action!='create'){
                this.form.fill(item)
            }else{
                this.form.IdAtencion = item.IdAtencion
            }

            if(!this.metaLoaded) this.getMeta() 
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaAtencionDiagnosticoForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                console.log(this.meta)
                this.metaLoaded = true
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
                const url = method=='POST'? `/emergencia/atencion-diagnosticos`: `/emergencia/atencion-diagnosticos/${this.form.IdAtencionDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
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
        }
    }
}
</script>

<style>

</style>