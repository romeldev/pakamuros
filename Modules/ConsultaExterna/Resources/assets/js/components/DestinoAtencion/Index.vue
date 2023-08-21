<template>
    <v-card outlined>

         <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>

        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-checkbox dense outlined
                        label="Alta definitiva"
                        v-model="form.AltaDefinitiva"
                        hide-details="auto"
                        :error="form.errors.has('AltaDefinitiva')"
                        :error-messages="form.errors.get('AltaDefinitiva')"
                    ></v-checkbox>
                </v-col>
                <v-col cols="12">
                    <v-select dense outlined
                        :items="destinosAtencionPorTipoServicio"
                        label="Destino"
                        v-model="form.IdDestinoAtencion"
                        hide-details="auto"
                        :error="form.errors.has('IdDestinoAtencion')"
                        :error-messages="form.errors.get('IdDestinoAtencion')"
                        @change="changeDestino"
                    ></v-select>
                </v-col>

                <v-col cols="12">
                    <v-select dense outlined clearable
                        :items="tiposReferencia"
                        label="Tipo de referencia"
                        v-model="form.IdTipoReferencia"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoReferencia')"
                        :error-messages="form.errors.get('IdTipoReferencia')"
                        @change="changeTipoReferencia"
                    ></v-select>
                </v-col>
                <v-col cols="12">
                    <select-establecimiento dense outlined
                        label="Estab. Referencia"
                        v-model="form.IdEstablecimiento"
                        hide-details="auto"
                        :error="form.errors.has('IdEstablecimiento')"
                        :error-messages="form.errors.get('IdEstablecimiento')"
                        :IdTipoReferencia="form.IdTipoReferencia"
                    ></select-establecimiento>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="N° Referencia"
                        v-model="form.NroReferencia"
                        hide-details="auto"
                        :error="form.errors.has('NroReferencia')"
                        :error-messages="form.errors.get('NroReferencia')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense outlined rows="3"
                        label="Otras observaciones"
                        v-model="form.OtrasObservaciones"
                        hide-details="auto"
                        :error="form.errors.has('OtrasObservaciones')"
                        :error-messages="form.errors.get('OtrasObservaciones')"
                    ></v-textarea>
                </v-col>

            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import SelectEstablecimiento from './SelectEstablecimiento.vue'


export default {
    components: {
        SelectEstablecimiento,
    },

    data() {
        return {
            icon: 'mdi-door-open',
            title: 'EGRESO',

            form: new Form({
                AltaDefinitiva: '',
                IdDestinoAtencion: '',
                IdTipoReferencia: '',
                IdEstablecimiento: '',
                NroReferencia: '',
                OtrasObservaciones: '',
            }),

            tiposReferencia: [
                { text: 'MINSA', value: 1 },
                { text: 'OTROS', value: 2 },
            ],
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
        }
    }
}
</script>

<style>

</style>
