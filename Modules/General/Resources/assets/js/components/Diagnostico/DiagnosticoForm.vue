<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- FechaSolicitud -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Solicitud"
                            v-model="form.FechaSolicitud"
                            hide-details="auto"
                            :error="form.errors.has('FechaSolicitud')"
                            :error-messages="form.errors.get('FechaSolicitud')"
                        ></v-text-field>
                    </v-col>

                    <!-- IdEspecialidadSolicitada -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="especialidades"
                            label="Especialidad Solicitada"
                            v-model="form.IdEspecialidadSolicitada"
                            hide-details="auto"
                            :error="form.errors.has('IdEspecialidadSolicitada')"
                            :error-messages="form.errors.get('IdEspecialidadSolicitada')"
                        ></v-autocomplete>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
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
    data() {
        return {
            icon: 'mdi-loupe',
            title: 'DIAGNÓSTICO',
            apiResource: '/general/diagnosticos',
            dialog: false,
            saving: false,

            form: new Form({
                IdDiagnostico: null,

            }),

            action: null,

            meta: {
                capitulos: [],
                grupos: [],
                categorias: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    methods: {
        open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) this.getMeta()

            if(action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item));
                itemTmp.FechaSolicitud = this.$moment(itemTmp.FechaSolicitud).format('YYYY-MM-DDTHH:mm'),
                this.form.fill(itemTmp)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaDiagnosticoForm',
                }
                const {data} = await this.form.get('/general/common', {params})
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnóstico registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnóstico actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnóstico eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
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

<style>

</style>
