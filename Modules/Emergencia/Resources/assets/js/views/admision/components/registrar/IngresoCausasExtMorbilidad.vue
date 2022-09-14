<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- causa_externa_morbilidad -->
                <v-col cols="12">
                    <v-select dense
                        :items="causasExternasMorbilidad"
                        item-value="IdCausaExternaMorbilidad"
                        item-text="DescripcionLarga"
                        label="Causa externa de morbilidad"
                        v-model="form.causa_externa_morbilidad"
                        hide-details="auto"
                        :error="form.errors.has('causa_externa_morbilidad')"
                        :error-message="form.errors.get('causa_externa_morbilidad')"
                    ></v-select>
                </v-col>
                <!-- lugar_evento -->
                <v-col cols="12">
                    <v-select dense
                        label="Lugar del evento"
                        v-model="form.lugar_evento"
                        hide-details="auto"
                        :error="form.errors.has('lugar_evento')"
                        :error-message="form.errors.get('lugar_evento')"
                    ></v-select>
                </v-col>
                <!-- tipo_evento -->
                <v-col cols="12">
                    <v-select dense
                        label="Tipo de evento"
                        v-model="form.tipo_evento"
                        hide-details="auto"
                        :error="form.errors.has('tipo_evento')"
                        :error-message="form.errors.get('tipo_evento')"
                    ></v-select>
                </v-col>
                <!-- seguridad -->
                <v-col cols="12">
                    <v-select dense
                        label="Seguridad"
                        v-model="form.seguridad"
                        hide-details="auto"
                        :error="form.errors.has('seguridad')"
                        :error-message="form.errors.get('seguridad')"
                    ></v-select>
                </v-col>
                <!-- relacion_agresor_victima -->
                <v-col cols="12">
                    <v-select dense
                        label="Relacion agresor victima"
                        v-model="form.relacion_agresor_victima"
                        hide-details="auto"
                        :error="form.errors.has('relacion_agresor_victima')"
                        :error-message="form.errors.get('relacion_agresor_victima')"
                    ></v-select>
                </v-col>
                <!-- clase_accidente -->
                <v-col cols="12">
                    <v-select dense
                        label="Clase de accidente"
                        v-model="form.clase_accidente"
                        hide-details="auto"
                        :error="form.errors.has('clase_accidente')"
                        :error-message="form.errors.get('clase_accidente')"
                    ></v-select>
                </v-col>
                <!-- tipo_vehiculo -->
                <v-col cols="12">
                    <v-select dense
                        label="Tipo de vehiculo"
                        v-model="form.tipo_vehiculo"
                        hide-details="auto"
                        :error="form.errors.has('tipo_vehiculo')"
                        :error-message="form.errors.get('tipo_vehiculo')"
                    ></v-select>
                </v-col>
                <!-- tipo_transporte -->
                <v-col cols="12">
                    <v-select dense
                        label="Tipo de transporte"
                        v-model="form.tipo_transporte"
                        hide-details="auto"
                        :error="form.errors.has('tipo_transporte')"
                        :error-message="form.errors.get('tipo_transporte')"
                    ></v-select>
                </v-col>
                <!-- ubicacion_lesionado -->
                <v-col cols="12">
                    <v-select dense
                        label="Ubicación del lesionado"
                        v-model="form.ubicacion_lesionado"
                        hide-details="auto"
                        :error="form.errors.has('ubicacion_lesionado')"
                        :error-message="form.errors.get('ubicacion_lesionado')"
                    ></v-select>
                </v-col>
                <!-- posicion_lesionado_alab -->
                <v-col cols="12">
                    <v-select dense
                        label="Posición del lesionado ALAB"
                        v-model="form.posicion_lesionado_alab"
                        hide-details="auto"
                        :error="form.errors.has('posicion_lesionado_alab')"
                        :error-message="form.errors.get('posicion_lesionado_alab')"
                    ></v-select>
                </v-col>
                <!-- grupo_ocupacional_alab -->
                <v-col cols="12">
                    <v-select dense
                        label="Grupo ocupacional ALAB"
                        v-model="form.grupo_ocupacional_alab"
                        hide-details="auto"
                        :error="form.errors.has('grupo_ocupacional_alab')"
                        :error-message="form.errors.get('grupo_ocupacional_alab')"
                    ></v-select>
                </v-col>
                <!-- tipo_agente_agan -->
                <v-col cols="12">
                    <v-select dense
                        label="Tipo de agente ALAB"
                        v-model="form.tipo_agente_agan"
                        hide-details="auto"
                        :error="form.errors.has('tipo_agente_agan')"
                        :error-message="form.errors.get('tipo_agente_agan')"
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
        causasExternasMorbilidad: { type: Array, default: () => [] }
    },

    data() {
        return {

        }
    },

    methods: {
        
    }
}
</script>

<style>

</style>