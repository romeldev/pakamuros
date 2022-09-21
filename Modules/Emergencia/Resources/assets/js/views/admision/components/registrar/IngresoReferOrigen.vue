<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- referencia.tipo -->
                <v-col cols="8">
                    <v-select dense
                        :items="referenciaTipos"
                        item-value="IdTipoReferencia"
                        item-text="DescripcionLarga"
                        label="Tipo Referencia"
                        v-model="form.referencia.tipo"
                        hide-details="auto"
                        :error="form.errors.has('referencia.tipo')"
                        :error-messages="form.errors.get('referencia.tipo')"
                    ></v-select>
                </v-col>

                <!-- referencia.numero -->
                <v-col cols="4">
                    <v-text-field dense
                        type="number"
                        label="N° Ref"
                        v-model="form.referencia.numero"
                        hide-details="auto"
                        :error="form.errors.has('referencia.numero')"
                        :error-messages="form.errors.get('referencia.numero')"
                    ></v-text-field>
                </v-col>

                <!-- referencia.establecimiento_codigo -->
                <v-col cols="4">
                    <v-text-field dense
                        label="Estab.Ref"
                        v-model="form.referencia.establecimiento_codigo"
                        hide-details="auto"
                        :error="form.errors.has('referencia.establecimiento_codigo')"
                        :error-messages="form.errors.get('referencia.establecimiento_codigo')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarEstablecimiento()"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- referencia.establecimiento_nombre -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Estab.Ref (nombre)"
                        v-model="form.referencia.establecimiento_nombre"
                        hide-details="auto"
                        :error="form.errors.has('referencia.establecimiento_nombre')"
                        :error-messages="form.errors.get('referencia.establecimiento_nombre')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- referencia.servicio -->
                <v-col cols="12">
                    <v-autocomplete dense
                        :items="referenciaServicios"
                        item-value="codigo"
                        item-text="descripcion"
                        label="Servicio Referencia"
                        v-model="form.referencia.servicio"
                        hide-details="auto"
                        :error="form.errors.has('referencia.servicio')"
                        :error-messages="form.errors.get('referencia.servicio')"
                    ></v-autocomplete>
                </v-col>

                <!-- referencia.medico_nombre -->
                <v-col cols="4">
                    <v-text-field dense
                        label="M.Codigo"
                        v-model="form.referencia.medico_nombre"
                        hide-details="auto"
                        :error="form.errors.has('referencia.medico_nombre')"
                        :error-messages="form.errors.get('referencia.medico_nombre')"
                        append-icon="mdi-magnify"
                    ></v-text-field>
                </v-col>

                <!-- referencia.medico_codigo -->
                <v-col cols="8">
                    <v-select dense
                        label="Medico"
                        v-model="form.referencia.medico_codigo"
                        hide-details="auto"
                        :error="form.errors.has('referencia.medico_codigo')"
                        :error-messages="form.errors.get('referencia.medico_codigo')"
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
            this.form.referencia.establecimiento_codigo = null
            this.form.referencia.establecimiento_nombre = null
        },

        openBuscarEstablecimiento() {
            this.$refs.buscarEstablecimiento.openForm()
        },

        handleBuscarEstablecimiento(item) {
            this.form.referencia.establecimiento_codigo = item.codigo
            this.form.referencia.establecimiento_nombre = item.Nombre
            this.$refs.buscarEstablecimiento.closeForm()
        }
    }
}
</script>

<style>

</style>