<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>{{  title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>

                <!-- col #1 -->
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                v-model="form[formProp].IdEstablecimientoOrigen"
                                label="Establecimiento de Origen"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.IdEstablecimientoOrigen`)"
                                :error-messages="form.errors.get(`${formProp}.IdEstablecimientoOrigen`)"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposDocumento"
                                v-model="form[formProp].IdTipoDocumento"
                                label="Tipo Documento"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.IdTipoDocumento`)"
                                :error-messages="form.errors.get(`${formProp}.IdTipoDocumento`)"
                                disabled
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="number"
                                v-model="form[formProp].NroDocumento"
                                label="N° Documento"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.NroDocumento`)"
                                :error-messages="form.errors.get(`${formProp}.NroDocumento`)"
                                disabled
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                v-model="form[formProp].Direccion"
                                label="Direccion"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.direccion`)"
                                :error-messages="form.errors.get(`${formProp}.Direccion`)"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                v-model="form[formProp].Distrito"
                                :label="`Distrito ${form[formProp].IdDistrito||''}`"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.IdDistrito`)"
                                :error-messages="form.errors.get(`${formProp}.IdDistrito`)"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                v-model="form[formProp].IdLocalidad"
                                label="IdLocalidad"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.IdLocalidad`)"
                                :error-messages="form.errors.get(`${formProp}.IdLocalidad`)"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                v-model="form[formProp].Correo"
                                label="Correo"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Correo`)"
                                :error-messages="form.errors.get(`${formProp}.Correo`)"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                v-model="form[formProp].Telefono"
                                label="Telefono"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Telefono`)"
                                :error-messages="form.errors.get(`${formProp}.Telefono`)"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>

                <!-- col #2 -->
                <v-col cols="12" sm="6">
                    <v-row>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                v-model="form[formProp].CodigoAfiliacionSis"
                                label="Codigo Afiliación SIS"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.CodigoAfiliacionSis`)"
                                :error-messages="form.errors.get(`${formProp}.CodigoAfiliacionSis`)"
                                disabled
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="8">
                            <v-select dense outlined
                                :items="meta.tiposOcupaciones"
                                v-model="form[formProp].IdTipoOcupacion"
                                label="Ocupacion"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.IdTipoOcupacion`)"
                                :error-messages="form.errors.get(`${formProp}.IdTipoOcupacion`)"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                v-model="form[formProp].Edad"
                                label="Edad (años)"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.Edad`)"
                                :error-messages="form.errors.get(`${formProp}.Edad`)"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="8">
                            <v-autocomplete dense outlined
                                :items="meta.gradosInstruccion"
                                v-model="form[formProp].IdGradoInstruccion"
                                label="Estudios"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.IdGradoInstruccion`)"
                                :error-messages="form.errors.get(`${formProp}.IdGradoInstruccion`)"
                            ></v-autocomplete>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                v-model="form[formProp].AniosAprobados"
                                label="Años aprobados"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.AniosAprobados`)"
                                :error-messages="form.errors.get(`${formProp}.AniosAprobados`)"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="meta.estadosCiviles"
                                v-model="form[formProp].IdEstadoCivil"
                                label="Estado Civil"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.IdEstadoCivil`)"
                                :error-messages="form.errors.get(`${formProp}.IdEstadoCivil`)"
                            ></v-select>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                v-model="form[formProp].PadreRn"
                                label="Padre RN"
                                hide-details="auto"
                                :error="form.errors.has(`${formProp}.PadreRn`)"
                                :error-messages="form.errors.get(`${formProp}.PadreRn`)"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
            required: true
        },
        formProp: {
            type: String,
            required: true
        },

        meta: {
            type: Object,
            required: true,
        }
    },

    data() {
        return {
            title: 'Filiacion',


        }
    }
}
</script>

<style>

</style>