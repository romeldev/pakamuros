<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Fecha"
                        v-model="form.FechaHoraEgreso"
                        hide-details="auto"
                        :error="form.errors.has('FechaHoraEgreso')"
                        :error-messages="form.errors.get('FechaHoraEgreso')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="destinosAtencionPorTipoServicio"
                        label="Destino"
                        v-model="form.IdDestinoAtencion"
                        hide-details="auto"
                        :error="form.errors.has('IdDestinoAtencion')"
                        :error-messages="form.errors.get('IdDestinoAtencion')"
                        @change="changeDestino"
                        :readonly="readonly"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select dense outlined clearable
                        :items="tiposReferencia"
                        label="Tipo de referencia"
                        v-model="form.IdTipoReferencia"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoReferencia')"
                        :error-messages="form.errors.get('IdTipoReferencia')"
                        @change="changeTipoReferencia"
                        :disabled="!enableReferencia"
                        :readonly="readonly"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="N° Referencia"
                        v-model="form.NroReferencia"
                        hide-details="auto"
                        :error="form.errors.has('NroReferencia')"
                        :error-messages="form.errors.get('NroReferencia')"
                        :disabled="!enableReferencia"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <select-establecimiento dense outlined
                        ref="SelectEstablecimiento"
                        :label="`Estab. Referencia ${form.IdEstablecimiento || ''}`"
                        v-model="form.IdEstablecimiento"
                        hide-details="auto"
                        :error="form.errors.has('IdEstablecimiento')"
                        :error-messages="form.errors.get('IdEstablecimiento')"
                        :IdTipoReferencia="form.IdTipoReferencia"
                        :disabled="!enableReferencia"
                        :readonly="readonly"
                    ></select-establecimiento>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined rows="2"
                        label="Observaciones"
                        v-model="form.Observaciones"
                        hide-details="auto"
                        :error="form.errors.has('Observaciones')"
                        :error-messages="form.errors.get('Observaciones')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn text small
                @click="onSave()"
                :loading="saving"
                :disabled="readonly"
                :color="form.TieneEgreso ? 'success' : 'primary'"
            >
                {{ form.TieneEgreso? 'Actualizar' : 'Guardar'}}
            </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import SelectEstablecimiento from '@moduleCommon/components/Select/SelectEstablecimiento.vue'

export default {
    components: {
        SelectEstablecimiento,
    },

    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        Egreso: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-door-open',
            title: 'EGRESO',
            saving: false,

            form: new Form({
                // AltaDefinitiva: '',
                TieneEgreso: false,
                FechaHoraEgreso: null,
                IdDestinoAtencion: null,
                IdTipoReferencia: null,
                IdEstablecimiento: null,
                NroReferencia: null,
                Observaciones: null,
            }),

            tiposReferencia: [
                { text: 'MINSA', value: 1 },
                { text: 'OTROS', value: 2 },
            ],

            autoloadEstabOnlyOnce: true,
        }
    },

    watch: {
        Egreso: {
            immediate: true,
            deep: true,
            handler(value) {
                if(value){
                    const data = JSON.parse(JSON.stringify(value))
                    if(data.FechaHoraEgreso){
                        data.FechaHoraEgreso = this.$moment(data.FechaHoraEgreso).format('YYYY-MM-DDTHH:mm')
                    }
                    this.form.fill(data)


                    if(this.form.IdEstablecimiento && this.autoloadEstabOnlyOnce) {
                        this.$nextTick(() => {
                            this.$refs.SelectEstablecimiento.findAndSelect(this.form.IdEstablecimiento, this.form.IdTipoReferencia)
                        })
                        this.autoloadEstabOnlyOnce = false
                    }
                }
            }
        }
    },


    computed: {
        ...mapState({
            destinosAtencion: (state) => state.repo.maestras.destinosAtencion,
        }),

        destinosAtencionPorTipoServicio() {
            return this.destinosAtencion.filter((item) => item.IdTipoServicio == 1)
        },

        enableReferencia() {
            const destino = this.destinosAtencionPorTipoServicio.find(x => x.IdDestinoAtencion == this.form.IdDestinoAtencion) || {}
            return destino.Codigo == 'R' || destino.Codigo == 'C'
        }
    },

    methods: {
        changeTipoReferencia() {
            this.form.IdEstablecimiento = null
            this.form.NroReferencia = null
        },

        changeDestino() {
            if(this.enableReferencia==false){
                this.form.IdTipoReferencia = null
                this.form.IdEstablecimiento = null
                this.form.NroReferencia = null
            }
        },

        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put(`/externa/atenciones/${this.IdAtencion}/egreso`)
                this.$store.commit('externa/atencion/SET_EGRESO', data.data)
            } catch (error) {
                if(error.response?.status != 422){
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al guardar datos de l egreso')
                }
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>
