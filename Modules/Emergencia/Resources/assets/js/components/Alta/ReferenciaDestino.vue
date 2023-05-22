<template>
    <v-card outlined>
        <v-card-subtitle class="pb-1 pt-2">{{ title }}</v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- IdTipoReferenciaDestino -->
                <v-col cols="12">
                    <v-select dense single-line
                        :items="tiposReferencia"
                        label="Tipo"
                        v-model="form.IdTipoReferenciaDestino"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoReferenciaDestino')"
                        :error-messages="form.errors.get('IdTipoReferenciaDestino')"
                        @change="handleChangeTipoReferencia"
                        :disabled="_disabled"
                    ></v-select>
                </v-col>
                <!-- IdEstablecimientoDestino -->
                <v-col cols="12">
                    <v-text-field dense
                        label="Establecimiento"
                        v-model="_establecimientoDestino"
                        hide-details="auto"
                        :error="form.errors.has('IdEstablecimientoDestino')"
                        :error-messages="form.errors.get('IdEstablecimientoDestino')"
                        readonly
                        append-icon="mdi-magnify"
                        @click:append="openBuscarEstablecimiento()"
                        :disabled="_disabled"
                    ></v-text-field>
                </v-col>
                <!-- NroReferenciaDestino -->
                <v-col cols="12">
                    <v-text-field dense
                        label="Nro Referencia"
                        v-model="form.NroReferenciaDestino"
                        hide-details="auto"
                        :error="form.errors.has('NroReferenciaDestino')"
                        :error-messages="form.errors.get('NroReferenciaDestino')"
                        :disabled="_disabled"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>

        <BuscarEstablecimiento ref="BuscarEstablecimiento" @click:select="handleBuscarEstablecimiento" />
    </v-card>
</template>

<script>
export default {
    props:{
        form: { type: Object },
        tiposReferencia: { type: Array, default: () => [] },
    },

    data() {
        return {
            title: 'REFERENCIA DESTINO',
        }
    },

    computed: {
        _establecimientoDestino() {
            if(this.form.IdEstablecimientoDestino){
                if( this.form.CodigoEstablecimientoDestino ){
                    return `${this.form.CodigoEstablecimientoDestino} - ${this.form.EstablecimientoDestino}`
                }else {
                    return this.form.EstablecimientoDestino
                }
            }else{
                return ''
            }
        },

        _disabled() {
            return ![24, 77, 78, 79].includes(this.form.IdDestinoAtencion)
        }
    },

    methods: {
        handleChangeTipoReferencia() {
            this.form.IdEstablecimientoDestino = null
            this.form.CodigoEstablecimientoDestino = null
            this.form.EstablecimientoDestino = null
        },

        openBuscarEstablecimiento() {
            const noMinsa = this.form.IdTipoReferenciaDestino==2? 1: 0
            this.$refs.BuscarEstablecimiento.openForm(noMinsa)
        },

        handleBuscarEstablecimiento({item}) {
            // console.log('handleBuscarEstablecimiento', item)
            this.form.IdEstablecimientoDestino = item.IdEstablecimiento
            this.form.CodigoEstablecimientoDestino = item.Codigo
            this.form.EstablecimientoDestino = item.Nombre
            this.$refs.BuscarEstablecimiento.closeForm()
        }
    },
};
</script>

<style>
</style>
