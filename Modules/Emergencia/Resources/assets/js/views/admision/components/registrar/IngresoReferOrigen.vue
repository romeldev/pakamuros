<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- tipo_referencia -->
                <v-col cols="8">
                    <v-select dense
                        :items="referenciaTipos"
                        item-value="IdTipoReferencia"
                        item-text="DescripcionLarga"
                        label="Tipo Referencia"
                        v-model="form.tipo_referencia"
                        hide-details="auto"
                        :error="form.errors.has('tipo_referencia')"
                        :error-message="form.errors.get('tipo_referencia')"
                    ></v-select>
                </v-col>

                <!-- numero_referencia -->
                <v-col cols="4">
                    <v-select dense
                        type="number"
                        label="N° Ref"
                        v-model="form.numero_referencia"
                        hide-details="auto"
                        :error="form.errors.has('numero_referencia')"
                        :error-message="form.errors.get('numero_referencia')"
                    ></v-select>
                </v-col>

                <!-- establecimiento_referencia_id -->
                <v-col cols="4">
                    <v-text-field dense
                        label="Estab.Ref"
                        v-model="form.establecimiento_referencia_id"
                        hide-details="auto"
                        :error="form.errors.has('establecimiento_referencia_id')"
                        :error-message="form.errors.get('establecimiento_referencia_id')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarEstabRef()"
                    ></v-text-field>
                </v-col>
                <!-- establecimiento_referencia_nombre -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Estab.Ref (nombre)"
                        v-model="form.establecimiento_referencia_nombre"
                        hide-details="auto"
                        :error="form.errors.has('establecimiento_referencia_nombre')"
                        :error-message="form.errors.get('establecimiento_referencia_nombre')"
                    ></v-text-field>
                </v-col>

                <!-- servicio_referencia -->
                <v-col cols="12">
                    <v-autocomplete dense
                        :items="referenciaServicios"
                        item-value="codigo"
                        item-text="descripcion"
                        label="Servicio Referencia"
                        v-model="form.servicio_referencia"
                        hide-details="auto"
                        :error="form.errors.has('servicio_referencia')"
                        :error-message="form.errors.get('servicio_referencia')"
                    ></v-autocomplete>
                </v-col>

                <!-- establecimiento_referencia_id -->
                <v-col cols="4">
                    <v-text-field dense
                        label="M.Codigo"
                        v-model="form.establecimiento_referencia_id"
                        hide-details="auto"
                        :error="form.errors.has('establecimiento_referencia_id')"
                        :error-message="form.errors.get('establecimiento_referencia_id')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarEstabRef()"
                    ></v-text-field>
                </v-col>

                <!-- establecimiento_referencia_nombre -->
                <v-col cols="8">
                    <v-select dense
                        label="Medico"
                        v-model="form.establecimiento_referencia_nombre"
                        hide-details="auto"
                        :error="form.errors.has('establecimiento_referencia_nombre')"
                        :error-message="form.errors.get('establecimiento_referencia_nombre')"
                    ></v-select>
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
        referenciaServicios: { type: Array, default: () => [] },
    },

    methods: {
        openBuscarEstabRef() {
            alert('Modal Buscar Estab.Ref')
        }
    }
}
</script>

<style>

</style>