<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- referencia_tipo -->
                <v-col cols="8">
                    <v-select dense
                        :items="referenciaTipos"
                        item-value="IdTipoReferencia"
                        item-text="DescripcionLarga"
                        label="Tipo Referencia"
                        v-model="form.referencia_tipo"
                        hide-details="auto"
                        :error="form.errors.has('referencia_tipo')"
                        :error-message="form.errors.get('referencia_tipo')"
                    ></v-select>
                </v-col>

                <!-- referencia_numero -->
                <v-col cols="4">
                    <v-select dense
                        type="number"
                        label="N° Ref"
                        v-model="form.referencia_numero"
                        hide-details="auto"
                        :error="form.errors.has('referencia_numero')"
                        :error-message="form.errors.get('referencia_numero')"
                    ></v-select>
                </v-col>

                <!-- referencia_establecimiento_codigo -->
                <v-col cols="4">
                    <v-text-field dense
                        label="Estab.Ref"
                        v-model="form.referencia_establecimiento_codigo"
                        hide-details="auto"
                        :error="form.errors.has('referencia_establecimiento_codigo')"
                        :error-message="form.errors.get('referencia_establecimiento_codigo')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarEstablecimiento()"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- referencia_establecimiento_nombre -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Estab.Ref (nombre)"
                        v-model="form.referencia_establecimiento_nombre"
                        hide-details="auto"
                        :error="form.errors.has('referencia_establecimiento_nombre')"
                        :error-message="form.errors.get('referencia_establecimiento_nombre')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- referencia_servicio -->
                <v-col cols="12">
                    <v-autocomplete dense
                        :items="referenciaServicios"
                        item-value="codigo"
                        item-text="descripcion"
                        label="Servicio Referencia"
                        v-model="form.referencia_servicio"
                        hide-details="auto"
                        :error="form.errors.has('referencia_servicio')"
                        :error-message="form.errors.get('referencia_servicio')"
                    ></v-autocomplete>
                </v-col>

                <!-- referencia_medico_nombre -->
                <v-col cols="4">
                    <v-text-field dense
                        label="M.Codigo"
                        v-model="form.referencia_medico_nombre"
                        hide-details="auto"
                        :error="form.errors.has('referencia_medico_nombre')"
                        :error-message="form.errors.get('referencia_medico_nombre')"
                        append-icon="mdi-magnify"
                    ></v-text-field>
                </v-col>

                <!-- referencia_medico_codigo -->
                <v-col cols="8">
                    <v-select dense
                        label="Medico"
                        v-model="form.referencia_medico_codigo"
                        hide-details="auto"
                        :error="form.errors.has('referencia_medico_codigo')"
                        :error-message="form.errors.get('referencia_medico_codigo')"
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
            this.form.referencia_establecimiento_codigo = null
            this.form.referencia_establecimiento_nombre = null
        },

        openBuscarEstablecimiento() {
            this.$refs.buscarEstablecimiento.openForm()
        },

        handleBuscarEstablecimiento(item) {
            this.form.referencia_establecimiento_codigo = item.codigo
            this.form.referencia_establecimiento_nombre = item.Nombre
            this.$refs.buscarEstablecimiento.closeForm()
        }
    }
}
</script>

<style>

</style>