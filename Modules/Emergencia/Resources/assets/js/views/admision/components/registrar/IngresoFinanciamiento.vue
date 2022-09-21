<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- financiamiento.fuente_id -->
                <v-col cols="12">
                    <v-select dense
                        :items="fuentesFinanciamiento"
                        item-value="IdFuenteFinanciamiento"
                        item-text="Descripcion"
                        label="Fte. Financiam/IAFA"
                        v-model="form.financiamiento.fuente_id"
                        hide-details="auto"
                        :error="form.errors.has('financiamiento.fuente_id')"
                        :error-messages="form.errors.get('financiamiento.fuente_id')"

                        @change="changeFuenteFinanciamiento()"
                    ></v-select>
                </v-col>
                <!-- financiamiento.forma_pago_id -->
                <v-col cols="12">
                    <v-select dense
                        :items="financiamientoTipos"
                        item-value="idTipoFinanciamiento"
                        item-text="Descripcion"
                        label="Producto/Plan"
                        v-model="form.financiamiento.forma_pago_id"
                        hide-details="auto"
                        :error="form.errors.has('financiamiento.forma_pago_id')"
                        :error-messages="form.errors.get('financiamiento.forma_pago_id')"
                    ></v-select>
                </v-col>
                <!-- financiamiento.codigo_prestacion_sis -->
                <v-col cols="12">
                    <v-text-field dense
                        type="number"
                        label="Cod.Prestacion (SIS)"
                        v-model="form.financiamiento.codigo_prestacion_sis"
                        hide-details="auto"
                        :error="form.errors.has('financiamiento.codigo_prestacion_sis')"
                        :error-messages="form.errors.get('financiamiento.codigo_prestacion_sis')"
                    ></v-text-field>
                </v-col>
                <!-- financiamiento.numero_afiliacion_sis -->
                <v-col cols="12">
                    <v-text-field dense
                        type="number"
                        label="N° Afiliación (SIS)"
                        v-model="form.financiamiento.numero_afiliacion_sis"
                        hide-details="auto"
                        :error="form.errors.has('financiamiento.numero_afiliacion_sis')"
                        :error-messages="form.errors.get('financiamiento.numero_afiliacion_sis')"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        fuentesFinanciamiento: { type: Array, default: () => [] },
    },

    data() {
        return {
            financiamientoTipos: []
        }
    },

    methods: {
        async changeFuenteFinanciamiento() {
            this.financiamientoTipos = []
            this.form.financiamiento.forma_pago_id = null
            try {
                const params = {
                    service: 'getTiposFinanciamientosTarifaSeleccionarPorPlan',
                    IdFuenteFinanciamiento: this.form.financiamiento.fuente_id
                }
                const {data} = await axios.get('/emergencia/common', {params})
                this.financiamientoTipos = data.financiamiento_tipos
                console.log(this.financiamientoTipos)
            } catch (error) {
                console.error(error.message)
            }
        }
    }
}
</script>

<style>

</style>