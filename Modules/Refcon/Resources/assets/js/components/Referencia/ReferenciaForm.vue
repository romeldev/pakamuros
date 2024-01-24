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

            <v-card-text class="pa-0">
                <v-tabs-items v-model="tab">
                    <v-tab-item value="tab-general">
                        <General :meta="meta" :form="form" class="ma-2"/>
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

import { mapState } from 'vuex'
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
                Paciente: {
                    IdPaciente: '1',
                    IdTipoDocumento: '1',
                    NroDocumento: null,
                    NroHistoria: null,
                    ApellidoMaterno: null,
                    ApellidoPaterno: null,
                    Nombres: null,
                    IdSexo: null,
                    FechaNacimiento: null,
                    NroHis: null,
                    Direccion: null,
                    IdDistritoActual: null,
                    IdDistritoReniec: null,
                    Celular: null,

                    IdSiaSis: null,
                    IdAseguradora: null,
                    IdTipoSeguro: null,
                    NroSeguro: null,
                    FechaVencimiento: null,

                    DescDistritoActual: null,
                    DescDistritoReniec: null,
                },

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

                // propios
                IdEstabOrigen: null,
                DescEstabOrigen: null,
                IdServicioOrigen: null,
                DescEstabOrigen: null,

                IdEstabDestino: null,
                DescEstabDestino: null,
                IdServicioDestino: null,
                DescServicioDestino: null,

                IdEspecialidad: null,
                IdMotivoReferencia: null,
                IdCondicionPaciente: null,
                IdTipoTransporte: [],

                

                ResponsableReferencia: {
                    IdTipoDocumento: '1',
                    NroDocumento: null,
                    ApellidosNombres: null,
                    IdProfesion: null,
                    IdColegio: null,
                    DescColegio: null,
                },
                ResponsableEstab: {
                    IdTipoDocumento: '1',
                    NroDocumento: null,
                    ApellidosNombres: null,
                    IdProfesion: null,
                    IdColegio: null,
                    DescColegio: null,
                },
                ResponsableAcompania: {
                    IdTipoDocumento: '1',
                    NroDocumento: null,
                    ApellidosNombres: null,
                    IdProfesion: null,
                    IdColegio: null,
                    DescColegio: null,
                },
            
            }),

            action: null,

            meta: {
                tiposDocumento: [],
                especialidades: [],
                motivosReferencia: [],
                condicionesPaciente: [],
                tiposTransporte: [],
                profesiones: [],
                tiposSexo: [],
                aseguradoras: [],
                tiposSeguro: [],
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

    mounted() {
        console.log('CodigoEstablecimiento', this.CodigoEstablecimiento)
    },

    computed: {
        ...mapState({
            CodigoEstablecimiento: state => state.system.config.CodigoEstablecimiento,
        })
    },

    methods: {
        
        async open({action, item=null}) {
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(action==='create'){
                this.form.IdEstabOrigen = this.CodigoEstablecimiento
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
