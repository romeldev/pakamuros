<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- referencia.IdTipoReferenciaOrigen -->
                <v-col cols="8">
                    <v-select dense
                        :items="referenciaTipos"
                        item-value="IdTipoReferencia"
                        item-text="DescripcionLarga"
                        label="Tipo Referencia"
                        v-model="form.referencia.IdTipoReferenciaOrigen"
                        hide-details="auto"
                        :error="form.errors.has('referencia.IdTipoReferenciaOrigen')"
                        :error-messages="form.errors.get('referencia.IdTipoReferenciaOrigen')"
                        :disabled="disabledForm"
                    ></v-select>
                </v-col>

                <!-- referencia.NroReferenciaOrigen -->
                <v-col cols="4">
                    <v-text-field dense
                        type="number"
                        label="N° Ref"
                        v-model="form.referencia.NroReferenciaOrigen"
                        hide-details="auto"
                        :error="form.errors.has('referencia.NroReferenciaOrigen')"
                        :error-messages="form.errors.get('referencia.NroReferenciaOrigen')"
                        :disabled="disabledForm"
                    ></v-text-field>
                </v-col>

                <!-- referencia.CodigoEstablecimientoOrigen -->
                <v-col cols="4">
                    <v-text-field dense
                        label="Estab.Ref"
                        v-model="form.referencia.CodigoEstablecimientoOrigen"
                        hide-details="auto"
                        :error="form.errors.has('referencia.CodigoEstablecimientoOrigen')"
                        :error-messages="form.errors.get('referencia.CodigoEstablecimientoOrigen')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarEstablecimiento()"
                        readonly
                        :disabled="disabledForm"
                    ></v-text-field>
                </v-col>
                <!-- referencia.NombreEstablecimientoOrigen (IdEstablecimientoOrigen) -->
                <v-col cols="8">
                    <v-text-field dense
                        :label="`Estab.Ref (${form.referencia.IdEstablecimientoOrigen})`"
                        v-model="form.referencia.NombreEstablecimientoOrigen"
                        hide-details="auto"
                        :error="form.errors.has('referencia.IdEstablecimientoOrigen')"
                        :error-messages="form.errors.get('referencia.IdEstablecimientoOrigen')"
                        readonly
                        :disabled="disabledForm"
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
                        :disabled="disabledForm"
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
                        :disabled="disabledForm"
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
                        :disabled="disabledForm"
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

    mounted(){
        console.log(this.referenciaTipos)
    },

    computed: {
        disabledForm() {
            return !['21', '22'].includes(this.form.registro.IdOrigenAtencion)
        }
    },

    methods: {

        handleChangeOrigen() {
            if(['21', '22'].includes(this.form.registro.IdOrigenAtencion)) { // REFERENCIA Y CONTRAREFERENCIA
                this.form.referencia.enable = true
                console.log(this.form.originalData.referencia)
            }else {
                // Object.assign(
                //     this.form.referencia,
                //     this.form.originalData.referencia
                // )
                // IdTipoReferenciaOrigen: null,
                // NroReferenciaOrigen: null,
                // CodigoEstablecimientoOrigen: null,
                // NombreEstablecimientoOrigen: null,
                // IdEstablecimientoOrigen: null,
                // IdServicioReferencia: null,
                // NombreMedicoReferencia: null,
                // CodigoMedicoReferencia: null,
            }

        },

        removeBuscarEstablecimiento() {
            this.form.referencia.IdEstablecimientoOrigen = null
            this.form.referencia.CodigoEstablecimientoOrigen = null
            this.form.referencia.NombreEstablecimientoOrigen = null
        },

        openBuscarEstablecimiento() {
            this.$refs.buscarEstablecimiento.openForm()
        },

        handleBuscarEstablecimiento(item) {
            console.log(item)
            this.form.referencia.IdEstablecimientoOrigen = item.IdEstablecimiento
            this.form.referencia.CodigoEstablecimientoOrigen = item.codigo
            this.form.referencia.NombreEstablecimientoOrigen = item.Nombre
            this.$refs.buscarEstablecimiento.closeForm()
        }
    }
}
</script>

<style>

</style>