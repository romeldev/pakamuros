<template>
    <v-row class="ma-1">


        <v-col cols="12">
            De la Institución Prestadora de Servicios de Salud (IPRESS)
        </v-col>
        <v-col cols="12" md="9" sm="8">
            <v-row>
                <v-col cols="12" md="9" sm="8">
                    <v-select dense outlined
                        :items="meta.personalAtencionOptions"
                        label="Personal que atiende"
                        v-model="form.FuaPersonalQatiende"
                        hide-details="auto"
                        :error="form.errors.has('FuaPersonalQatiende')"
                        :error-messages="form.errors.get('FuaPersonalQatiende')"
                    ></v-select>
                </v-col>
                <v-col cols="12" md="3" sm="4">
                    <v-text-field dense outlined
                        label="Codigo"
                        v-model="form.todo"
                        hide-details="auto"
                        :error="form.errors.has('todo')"
                        :error-messages="form.errors.get('todo')"
                        :disabled="form.FuaPersonalQatiende!=3"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" md="3" sm="4">
            <v-select dense outlined
                :items="meta.lugarAtencionOptions"
                label="Lugar de atencion"
                v-model="form.FuaAtencionLugar"
                hide-details="auto"
                :error="form.errors.has('FuaAtencionLugar')"
                :error-messages="form.errors.get('FuaAtencionLugar')"
            ></v-select>
        </v-col>
        <v-col cols="12" sm="9">
            <v-subheader><b></b></v-subheader>
            <v-row>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Referencia Realizada Por"
                        v-model="form.todo"
                        hide-details="auto"
                        :error="form.errors.has('todo')"
                        :error-messages="form.errors.get('todo')"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="3">
                    <v-text-field dense outlined
                        label="N° Referencia"
                        v-model="form.todo"
                        hide-details="auto"
                        :error="form.errors.has('todo')"
                        :error-messages="form.errors.get('todo')"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" sm="3">
            <v-subheader><b>Atencion</b></v-subheader>
            <v-row>
                <v-col cols="12">
                    <v-select dense outlined
                        label="Cod. ES/EQ"
                        v-model="form.todo"
                        hide-details="auto"
                        :error="form.errors.has('todo')"
                        :error-messages="form.errors.get('todo')"
                    ></v-select>
                </v-col>
            </v-row>
        </v-col>

        <!-- Datos del asegurado -->
        <v-col cols="12" md="8">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Datos del Asegurado / Usuario</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                label="Tipo Doc."
                                v-model="form.IdDocIdentidad"
                                hide-details="auto"
                                :error="form.errors.has('IdDocIdentidad')"
                                :error-messages="form.errors.get('IdDocIdentidad')"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="N° Documento"
                                v-model="form.NumeroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NumeroDocumento')"
                                :error-messages="form.errors.get('NumeroDocumento')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="N° Historia"
                                v-model="form.NroHistoria"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoria')"
                                :error-messages="form.errors.get('NroHistoria')"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                label="Cod.Afiliación"
                                v-model="form.CodigoAfiliacion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoAfiliacion')"
                                :error-messages="form.errors.get('CodigoAfiliacion')"
                            ></v-text-field>
                        </v-col>
                         <v-col cols="12" sm="8">
                            <v-text-field dense outlined
                                label="Apellidos y Nombres"
                                v-model="form.ApellidosNombre"
                                hide-details="auto"
                                :error="form.errors.has('ApellidosNombre')"
                                :error-messages="form.errors.get('ApellidosNombre')"
                            ></v-text-field>
                        </v-col>

                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                label="Sexo"
                                v-model="form.Genero"
                                hide-details="auto"
                                :error="form.errors.has('Genero')"
                                :error-messages="form.errors.get('Genero')"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                label="Etnia"
                                v-model="form.Etnia"
                                hide-details="auto"
                                :error="form.errors.has('Etnia')"
                                :error-messages="form.errors.get('Etnia')"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                label="Salud Materna"
                                v-model="form.CondicionMaterna"
                                hide-details="auto"
                                :error="form.errors.has('CondicionMaterna')"
                                :error-messages="form.errors.get('CondicionMaterna')"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                type="date"
                                label="Fecha Parto"
                                v-model="form.FechaParto"
                                hide-details="auto"
                                :error="form.errors.has('FechaParto')"
                                :error-messages="form.errors.get('FechaParto')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Nacimiento"
                                v-model="form.FechaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('FechaNacimiento')"
                                :error-messages="form.errors.get('FechaNacimiento')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="4">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Fallecimiento"
                                v-model="form.FechaFallecimiento"
                                hide-details="auto"
                                :error="form.errors.has('FechaFallecimiento')"
                                :error-messages="form.errors.get('FechaFallecimiento')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- Datos de la atencion -->
        <v-col cols="12" sm="4">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Datos de la atencion</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha Atencion"
                                v-model="form.FuaAtencionFecha"
                                hide-details="auto"
                                :error="form.errors.has('FuaAtencionFecha')"
                                :error-messages="form.errors.get('FuaAtencionFecha')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-select dense outlined
                                label="UPS"
                                v-model="form.FuaUPS"
                                hide-details="auto"
                                :error="form.errors.has('FuaUPS')"
                                :error-messages="form.errors.get('FuaUPS')"
                            ></v-select>
                        </v-col>
                        <!-- Reporte Vinculado -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Cod Autorizacion"
                                v-model="form.FuaCodAutorizacion"
                                hide-details="auto"
                                :error="form.errors.has('FuaCodAutorizacion')"
                                :error-messages="form.errors.get('FuaCodAutorizacion')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="N° Fuan Vincular"
                                v-model="form.FuaCodAutorizacion"
                                hide-details="auto"
                                :error="form.errors.has('FuaCodAutorizacion')"
                                :error-messages="form.errors.get('FuaCodAutorizacion')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- Concepto Prestacional -->
        <v-col cols="12" sm="4">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Concepto Prestacional</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-select dense outlined
                                label="Prestacion"
                                v-model="form.FuaConceptoPr"
                                hide-details="auto"
                                :error="form.errors.has('FuaConceptoPr')"
                                :error-messages="form.errors.get('FuaConceptoPr')"
                            ></v-select>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="N° Autorizacion"
                                v-model="form.FuaConceptoPrAutoriz"
                                hide-details="auto"
                                :error="form.errors.has('FuaConceptoPrAutoriz')"
                                :error-messages="form.errors.get('FuaConceptoPrAutoriz')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Monto"
                                v-model="form.FuaConceptoPrMonto"
                                hide-details="auto"
                                :error="form.errors.has('FuaConceptoPrMonto')"
                                :error-messages="form.errors.get('FuaConceptoPrMonto')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>
        <!-- Hospitalización -->
        <v-col cols="12" sm="4">
            <v-card outlined>
                <v-card-subtitle>
                    <b>Hospitalización</b>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Ingreso"
                                v-model="form.FuaHospitalizadoFingreso"
                                hide-details="auto"
                                :error="form.errors.has('FuaHospitalizadoFingreso')"
                                :error-messages="form.errors.get('FuaHospitalizadoFingreso')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Alta"
                                v-model="form.FuaHospitalizadoFalta"
                                hide-details="auto"
                                :error="form.errors.has('FuaHospitalizadoFalta')"
                                :error-messages="form.errors.get('FuaHospitalizadoFalta')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="date"
                                label="F.Alta Admin."
                                v-model="form.FuaFechaCorteAdm"
                                hide-details="auto"
                                :error="form.errors.has('FuaFechaCorteAdm')"
                                :error-messages="form.errors.get('FuaFechaCorteAdm')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

    </v-row>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        meta: { type: Object },
    },

    data() {
        return {

        }
    }
}
</script>

<style>

</style>
