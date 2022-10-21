<template>
    <v-card outlined>
        <v-card-subtitle>
            REFERENCIA
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <!-- IdTipoReferenciaOrigen -->
                <v-col cols="12">
                    <v-select dense
                        :items="referenciaTipos"
                        item-value="IdTipoReferencia"
                        item-text="Descripcion"
                        label="Tipo Referencia"
                        v-model="form.IdTipoReferenciaOrigen"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoReferenciaOrigen')"
                        :error-messages="form.errors.get('IdTipoReferenciaOrigen')"
                        :disabled="disableRef"
                    ></v-select>
                </v-col>

                <!-- NroReferenciaOrigen -->
                <v-col cols="12">
                    <v-text-field dense
                        type="number"
                        label="N° Ref"
                        v-model="form.NroReferenciaOrigen"
                        hide-details="auto"
                        :error="form.errors.has('NroReferenciaOrigen')"
                        :error-messages="form.errors.get('NroReferenciaOrigen')"
                        :disabled="disableRef"
                    ></v-text-field>
                </v-col>


                <!-- NombreEstablecimientoOrigen (IdEstablecimientoOrigen) -->
                <v-col cols="12">
                    <v-text-field dense
                        :label="`Estab.Ref ${form.IdEstablecimientoOrigen||''}`"
                        v-model="form.NombreEstablecimientoOrigen"
                        hide-details="auto"
                        :error="form.errors.has('IdEstablecimientoOrigen')"
                        :error-messages="form.errors.get('IdEstablecimientoOrigen')"
                        readonly
                        :disabled="disableRef"
                        append-icon="mdi-magnify"
                        @click:append="$refs.buscarEstablecimiento.openForm()"
                    ></v-text-field>
                    <BuscarEstablecimiento ref="buscarEstablecimiento" @selected="handleBuscarEstablecimiento" />
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        referenciaTipos: { type: Array, default: () => [] },
    },

    computed: {
        disableRef() {
            return ![21, 22].includes(this.form.IdOrigenAtencion)
        }
    },

    data() {
        return {

        }
    },

    methods: {
        handleBuscarEstablecimiento(establecimiento){
            this.form.IdEstablecimientoOrigen = establecimiento.IdEstablecimiento
            this.form.NombreEstablecimientoOrigen = establecimiento.codigo+' - '+establecimiento.Nombre
            this.$refs.buscarEstablecimiento.closeForm()
        },
    }
}
</script>

<style>

</style>