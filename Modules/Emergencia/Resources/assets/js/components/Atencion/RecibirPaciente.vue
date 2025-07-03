<template>
    <v-dialog
        v-model="dialog"
        scrollable width="420"
        persistent :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card :loading="loadingMeta">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3" v-if="atencion && !loadingMeta">
                <v-alert
                    outlined
                    type="info"
                    text
                    icon="mdi-message-alert"
                    class="mb-0"
                >
                    ¿Confirma la recepción del paciente <b class="info--text">{{  atencion.Paciente }}</b> en el servicio <b class="green--text">{{ atencion.ServicioActual }}</b>?
                </v-alert>
                <v-col cols="12" md="12" class="px-0" v-if="seleccionarMedico">
                    <CBuscadorMedico
                        @selected="selected"
                        v-model="form.IdMedico"
                        :error="form.errors.has('IdMedico')"
                        :error-messages="form.errors.get('IdMedico')" 
                    />
                </v-col>
                <v-alert style="width: 100%;" class="mt-2 mb-0" dense outlined type="warning"
                    v-if="(!!$user().IdMedico || seleccionarMedico) && !atencion.TieneCama" text
                >   
                    Pendiente de asignación de Cama.
                    Coordine con Enfermería.
                </v-alert>
                
            </v-card-text>

            <v-card-actions v-if="!loadingMeta">
                <v-btn
                    color="primary"
                    @click="onSave()"
                    v-if="!!$user().IdMedico || seleccionarMedico"
                    block :disabled="!atencion.TieneCama"
                    :loading="saving"
                > <!-- :disabled="!atencion.TieneCama" -->
                    Confirmar
                </v-btn>
                <v-alert 
                    style="width: 100%;"
                    class="mb-0"
                    dense
                    outlined
                    type="error"
                    v-if="!$user().IdMedico && !seleccionarMedico"
                >   
                    Solo Profesionales de la Salud
                </v-alert>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-hand-extended',
            title: 'RECIBIR PACIENTE',
            dialog: false,
            loading: false,
            saving: false,
            atencion: {
                TieneCama: false // Valor por defecto
            },
            form: new Form({
                IdEstancia: null,
                IdMedico: null,
                IdAtencion: null,
            }),

            meta:{
                'ParametroRecibirPaciente': 0
            },

            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),

        _servicio() {
            return this.servicios.find(x => x.IdServicio === this.atencion?.IdServicioActual) || {}
        },

        esHospi(){
            return this.atencion?.IdTipoServicio == '3'
        },

        seleccionarMedico(){
            return this.meta.ParametroRecibirPaciente == '1' && !!this.$user().IdMedico == false && this.esHospi
        },

        
    },

    methods: {
        async open(data) {
            this.dialog = true
            if(!this.loadedMeta) this.getMeta()
            this.atencion = JSON.parse(JSON.stringify(data))
            this.form.IdEstancia = this.atencion.IdEstanciaActual
            if(!this.seleccionarMedico)this.form.IdMedico = this.$user().IdMedico || null
            this.form.IdAtencion = this.atencion.IdAtencion
        },

        close() {
            this.dialog = false
            this.atencion = { TieneCama: false }; // Resetea al valor inicial
            this.form.clear()
            this.form.reset()
        },

        async onSave() {
            try {
                this.form.clear()
                this.saving = true
                const {data} = await this.form.post(`/emergencia/atenciones/${this.form.IdAtencion}/recibir-paciente`)
                this.$toast('success', 'Paciente recibido!')
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                if( !error.response || (error.response && error.response.status!=422)){
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },

       async getMeta(){
            try {
                this.loadingMeta = true;
                const params = {service: "getMetaRecibirPaciente"};
                const { data } = await this.form.get("/emergencia/common", { params });
                this.meta = data;
                this.loadedMeta = true;

            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },

        selected(id){
            this.form.IdMedico =  id 
        }
    }
}
</script>