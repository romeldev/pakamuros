<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- referencia.IdTipoReferencia -->
                <v-col cols="8">
                    <v-select dense
                        :items="referenciaTipos"
                        item-value="IdTipoReferencia"
                        item-text="DescripcionLarga"
                        label="Tipo Referencia"
                        v-model="form.referencia.IdTipoReferencia"
                        hide-details="auto"
                        :error="form.errors.has('referencia.IdTipoReferencia')"
                        :error-messages="form.errors.get('referencia.IdTipoReferencia')"
                    ></v-select>
                </v-col>

                <!-- referencia.NroReferencia -->
                <v-col cols="4">
                    <v-text-field dense
                        type="number"
                        label="N° Ref"
                        v-model="form.referencia.NroReferencia"
                        hide-details="auto"
                        :error="form.errors.has('referencia.NroReferencia')"
                        :error-messages="form.errors.get('referencia.NroReferencia')"
                    ></v-text-field>
                </v-col>

                <!-- referencia.CodigoEstablecimientoReferencia -->
                <v-col cols="4">
                    <v-text-field dense
                        label="Estab.Ref"
                        v-model="form.referencia.CodigoEstablecimientoReferencia"
                        hide-details="auto"
                        :error="form.errors.has('referencia.CodigoEstablecimientoReferencia')"
                        :error-messages="form.errors.get('referencia.CodigoEstablecimientoReferencia')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarEstablecimiento()"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- referencia.NombreEstablecimientoReferencia -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Estab.Ref (nombre)"
                        v-model="form.referencia.NombreEstablecimientoReferencia"
                        hide-details="auto"
                        :error="form.errors.has('referencia.NombreEstablecimientoReferencia')"
                        :error-messages="form.errors.get('referencia.NombreEstablecimientoReferencia')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- referencia.IdServicioReferencia -->
                <v-col cols="12">
                    <v-autocomplete dense
                        :items="referenciaServicios"
                        item-value="IdServicioReferencia"
                        item-text="descripcion"
                        label="Servicio Referencia"
                        v-model="form.referencia.IdServicioReferencia"
                        hide-details="auto"
                        :error="form.errors.has('referencia.IdServicioReferencia')"
                        :error-messages="form.errors.get('referencia.IdServicioReferencia')"
                    ></v-autocomplete>
                </v-col>

                <!-- referencia.NombreMedicoReferencia -->
                <v-col cols="4">
                    <v-text-field dense
                        label="M.Codigo"
                        v-model="form.referencia.NombreMedicoReferencia"
                        hide-details="auto"
                        :error="form.errors.has('referencia.NombreMedicoReferencia')"
                        :error-messages="form.errors.get('referencia.NombreMedicoReferencia')"
                        append-icon="mdi-magnify"
                    ></v-text-field>
                </v-col>

                <!-- referencia.CodigoMedicoReferencia -->
                <v-col cols="8">
                    <v-select dense
                        label="Medico"
                        v-model="form.referencia.CodigoMedicoReferencia"
                        hide-details="auto"
                        :error="form.errors.has('referencia.CodigoMedicoReferencia')"
                        :error-messages="form.errors.get('referencia.CodigoMedicoReferencia')"
                    ></v-select>
                </v-col>
            </v-row>
        </v-card-text>

        <BuscarEstablecimiento ref="buscarEstablecimiento" @selected="handleBuscarEstablecimiento" />

    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        referenciaTipos: { type: Array, default: () => [] },
        referenciaServicios: { type: Array, default: () => [] },
    },

    methods: {
        removeBuscarEstablecimiento() {
            this.form.referencia.IdEstablecimientoReferencia = null
            this.form.referencia.CodigoEstablecimientoReferencia = null
            this.form.referencia.NombreEstablecimientoReferencia = null
        },

        openBuscarEstablecimiento() {
            this.$refs.buscarEstablecimiento.openForm()
        },

        handleBuscarEstablecimiento(item) {
            console.log(item)
            this.form.referencia.IdEstablecimientoReferencia = item.IdEstablecimiento
            this.form.referencia.CodigoEstablecimientoReferencia = item.Codigo
            this.form.referencia.NombreEstablecimientoReferencia = item.Nombre
            this.$refs.buscarEstablecimiento.closeForm()
        }
    }
}
</script>

<style>

</style>