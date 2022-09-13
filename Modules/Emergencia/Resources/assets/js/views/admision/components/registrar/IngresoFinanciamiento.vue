<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- fuente_financiamiento -->
                <v-col cols="12">
                    <v-select dense
                        :items="fuentesFinanciamiento"
                        item-value="IdFuenteFinanciamiento"
                        item-text="Descripcion"
                        label="Fte. Financiam/IAFA"
                        v-model="form.fuente_financiamiento"
                        hide-details="auto"
                        :error="form.errors.has('fuente_financiamiento')"
                        :error-message="form.errors.get('fuente_financiamiento')"

                        @change="changeFuenteFinanciamiento()"
                    ></v-select>
                </v-col>
                <!-- producto_plan -->
                <v-col cols="12">
                    <v-select dense
                        :items="financiamientoTipos"
                        item-value="idTipoFinanciamiento"
                        item-text="Descripcion"
                        label="Producto/Plan"
                        v-model="form.producto_plan"
                        hide-details="auto"
                        :error="form.errors.has('producto_plan')"
                        :error-message="form.errors.get('producto_plan')"
                    ></v-select>
                </v-col>
                <!-- codigo_prestacion_sis -->
                <v-col cols="12">
                    <v-text-field dense
                        type="number"
                        label="Cod.Prestacion (SIS)"
                        v-model="form.codigo_prestacion_sis"
                        hide-details="auto"
                        :error="form.errors.has('codigo_prestacion_sis')"
                        :error-message="form.errors.get('codigo_prestacion_sis')"
                    ></v-text-field>
                </v-col>
                <!-- numero_afiliacion_sis -->
                <v-col cols="12">
                    <v-text-field dense
                        type="number"
                        label="N° Afiliación (SIS)"
                        v-model="form.numero_afiliacion_sis"
                        hide-details="auto"
                        :error="form.errors.has('numero_afiliacion_sis')"
                        :error-message="form.errors.get('numero_afiliacion_sis')"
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
            this.form.producto_plan = null
            try {
                const params = {
                    service: 'getTiposFinanciamientosTarifaSeleccionarPorPlan',
                    IdFuenteFinanciamiento: this.form.fuente_financiamiento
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