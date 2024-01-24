<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title class="d-flex pa-0">

                <v-card flat width="100%">
                    <v-card-title>
                        {{  title  }}

                        <v-spacer></v-spacer>
                        <v-btn @click="close()" icon>
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-card-title>
                </v-card>

                <v-tabs
                    background-color="blue lighten-5"
                    show-arrows
                    v-model="tab"
                >
                    <v-tabs-slider color="blue lighten-1"></v-tabs-slider>
                    <v-tab
                        v-for="(item, key) in tabs"
                        :key="key"
                        :href="`#${item.value}`"
                    >
                        {{ item.text }}
                    </v-tab>
                </v-tabs>

            </v-card-title>

            <v-card-text class="pt-3">
                <v-tabs-items v-model="tab">
                    <v-tab-item value="tab-general">
                        <General :meta="meta" :form="form" />
                    </v-tab-item>
                    <v-tab-item value="tab-anamnesis">
                        anamenesis....
                    </v-tab-item>
                    <v-tab-item value="tab-diagnostico">
                        diagnostico....
                    </v-tab-item>
                    <v-tab-item value="tab-apoyo-dx">
                        apoyo dx....
                    </v-tab-item>
                    <v-tab-item value="tab-anexos">
                        anexos....
                    </v-tab-item>
                    <v-tab-item value="tab-notas">
                        notas....
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>

            <!-- <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.items"
                            label="Servicio de origen"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            :error="form.errors.has('IdServicio')"
                            :error-messages="form.errors.get('IdServicio')"
                        ></v-select>
                    </v-col>
                </v-row>
            </v-card-text> -->
        </v-card>
    </v-dialog>
</template>

<script>
import General from './General.vue'
export default {
    components: {
        General
    },

    data() {
        return {
            icon: 'mdi-table',
            title: 'REFERENCIA',
            apiResource: '/refcon/referencias',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                CodEspecialidad: null,
                Condicion: null,
                FechaReferencia: null,
                FgRegistro: null,
                HoraReferencia: null,
                IdEnvio: null,
                IdTipoAtencion: null,
                HoraReferencia: null,
                IdCarteraServicio: null,
                IdEnvio: null,
                IdTipoAtencion: null,
                IdTipoTransporte: null,
                IdEstabDestino: null,
                IdEstabOrigen: null,
                IdUpsOrigen: null,
                IdUpsDestino: null,
                NotasObs: null,
                MotivoReferencia: null,

                DescCarteraServicio: null,
            }),

            action: null,

            meta: {
                tiposDocumento: [],
                especialidades: [],
                motivosReferencia: [],
                condicionesPaciente: [],
                tiposTransporte: [],
                profesiones: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            tab: null,
            tabs: [
                { text: 'General', value: 'tab-general' },
                { text: 'Anamnesis', value: 'tab-anamnesis' },
                { text: 'Diagnostico', value: 'tab-diagnostico' },
                { text: 'Apoyo Dx', value: 'tab-apoyo-dx' },
                { text: 'Anexos', value: 'tab-anexos' },
                { text: 'Notas', value: 'tab-notas' },
            ],
        }
    },

    methods: {
        
        async open({action, item=null}) {
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()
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
                    service: 'getMetaReferenciaForm',
                }
                const {data} = await this.form.get('/refcon/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdProducto}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Producto registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Producto actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Producto eliminado!')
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

<style scoped>
    .input-cell {
        background-color: #E0E0E0 !important;
        width: 100% !important;
        outline: 0 !important;
        text-align-last:center !important;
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
</style>
