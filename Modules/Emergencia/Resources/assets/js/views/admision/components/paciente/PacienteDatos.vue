<template>
    <v-card outlined>
        <v-card-subtitle>
            DATOS DEL PACIENTE
        </v-card-subtitle>
        <v-card-text>
            <!-- {{ form.paciente.datos }} -->
            <v-row>
                <v-col cols="12" sm="6">
                    <v-row>
                        <!-- apellido_paterno -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Apellido Paterno"
                                v-model="form.paciente.datos.apellido_paterno"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.apellido_paterno')"
                                :error-messages="form.errors.get('paciente.datos.apellido_paterno')"
                            ></v-text-field>
                        </v-col>
                        <!-- apellido_materno -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Apellido Materno"
                                v-model="form.paciente.datos.apellido_materno"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.apellido_materno')"
                                :error-messages="form.errors.get('paciente.datos.apellido_materno')"
                            ></v-text-field>
                        </v-col>
                        <!-- primer_nombre -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Primer Nombre"
                                v-model="form.paciente.datos.primer_nombre"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.primer_nombre')"
                                :error-messages="form.errors.get('paciente.datos.primer_nombre')"
                            ></v-text-field>
                        </v-col>
                        <!-- segundo_nombre -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Segundo Nombre"
                                v-model="form.paciente.datos.segundo_nombre"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.segundo_nombre')"
                                :error-messages="form.errors.get('paciente.datos.segundo_nombre')"
                            ></v-text-field>
                        </v-col>
                        <!-- tercer_nombre -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Tercer Nombre"
                                v-model="form.paciente.datos.tercer_nombre"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.tercer_nombre')"
                                :error-messages="form.errors.get('paciente.datos.tercer_nombre')"
                            ></v-text-field>
                        </v-col>
                        <!-- fecha_nacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="date"
                                label="Fecha Nacimiento"
                                v-model="form.paciente.datos.fecha_nacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.fecha_nacimiento')"
                                :error-messages="form.errors.get('paciente.datos.fecha_nacimiento')"
                            ></v-text-field>
                        </v-col>
                        <!-- hora_nacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="time"
                                label="N.Hora"
                                v-model="form.paciente.datos.hora_nacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.hora_nacimiento')"
                                :error-messages="form.errors.get('paciente.datos.hora_nacimiento')"
                            ></v-text-field>
                        </v-col>
                        <!-- sexo -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="sexoTipos"
                                item-value="IdTipoSexo"
                                item-text="DescripcionLarga"
                                label="Sexo"
                                v-model="form.paciente.datos.sexo"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.sexo')"
                                :error-messages="form.errors.get('paciente.datos.sexo')"
                            ></v-select>
                        </v-col>
                        <!-- etnia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="etnias"
                                item-value="codetni"
                                item-text="dCorto"
                                label="Etnia"
                                v-model="form.paciente.datos.etnia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.etnia')"
                                :error-messages="form.errors.get('paciente.datos.etnia')"
                            ></v-select>
                        </v-col>
                        <!-- idioma_materno -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="idiomas"
                                item-value="IdIdioma"
                                item-text="Lengua"
                                label="Idioma M."
                                v-model="form.paciente.datos.idioma_materno"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.idioma_materno')"
                                :error-messages="form.errors.get('paciente.datos.idioma_materno')"
                            ></v-select>
                        </v-col>
                        <!-- numero_hijo -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="number"
                                label="Numero Hijo"
                                v-model="form.paciente.datos.numero_hijo"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.numero_hijo')"
                                :error-messages="form.errors.get('paciente.datos.numero_hijo')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row>
                        <!-- estado_civil -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="estadosCiviles"
                                item-value="IdEstadoCivil"
                                item-text="dCorto"
                                label="Estado Civil"
                                v-model="form.paciente.datos.estado_civil"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.estado_civil')"
                                :error-messages="form.errors.get('paciente.datos.estado_civil')"
                            ></v-select>
                        </v-col>
                        <!-- paciente_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="ID Paciente"
                                v-model="form.paciente.datos.paciente_id"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.paciente_id')"
                                :error-messages="form.errors.get('paciente.datos.paciente_id')"
                            ></v-text-field>
                        </v-col>
                        <!-- edad -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Edad"
                                v-model="form.paciente.datos.edad"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.edad')"
                                :error-messages="form.errors.get('paciente.datos.edad')"
                            ></v-text-field>
                        </v-col>
                        <!-- grado_instruccion -->
                        <v-col cols="12">
                            <v-select dense
                                :items="instruccionGrados"
                                item-value="IdGradoInstruccion"
                                item-text="dCorto"
                                label="Grado de Instruccion"
                                v-model="form.paciente.datos.grado_instruccion"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.grado_instruccion')"
                                :error-messages="form.errors.get('paciente.datos.grado_instruccion')"
                            ></v-select>
                        </v-col>
                        <!-- telefono -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense
                                type="tel"
                                label="Telefono"
                                v-model="form.paciente.datos.telefono"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.telefono')"
                                :error-messages="form.errors.get('paciente.datos.telefono')"
                            ></v-text-field>
                        </v-col>
                        <!-- email -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense
                                type="email"
                                label="Correo"
                                v-model="form.paciente.datos.email"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.email')"
                                :error-messages="form.errors.get('paciente.datos.email')"
                            ></v-text-field>
                        </v-col>
                        <!-- procedencia -->
                        <v-col cols="12">
                            <v-select dense
                                :items="procedenciaTipos"
                                item-value="IdProcedencia"
                                item-text="dCorto"
                                label="Procedencia"
                                v-model="form.paciente.datos.procedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.procedencia')"
                                :error-messages="form.errors.get('paciente.datos.procedencia')"
                            ></v-select>
                        </v-col>
                        <!-- ocupacion -->
                        <v-col cols="12">
                            <v-select dense
                                :items="ocupaciones"
                                item-value="IdTipoOcupacion"
                                item-text="dCorto"
                                label="Ocupacion"
                                v-model="form.paciente.datos.ocupacion"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.ocupacion')"
                                :error-messages="form.errors.get('paciente.datos.ocupacion')"
                            ></v-select>
                        </v-col>
                        <!-- nombre_padre -->
                        <v-col cols="12">
                            <v-text-field dense
                                label="Nombre del padre"
                                v-model="form.paciente.datos.nombre_padre"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.nombre_padre')"
                                :error-messages="form.errors.get('paciente.datos.nombre_padre')"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
// apellido_paterno: null,
// apellido_materno: null,
// primer_nombre: null,
// segundo_nombre: null,
// tercer_nombre: null,
// fecha_nacimiento: null,
// sexo: null,
// numero_hijo: null,
// etnia: null,
// idioma_materno: null,
// observaciones: null,

// estado_civil: null,
// paciente_id: null,
// grado_instruccion: null,
// edad: null,
// edad_unidad: null,
// telefono: null,
// procedencia: null,
// ocupacion: null,
// email: null,
// nombre_padre: null,
export default {
    props: {
        form: { type: Object },
        sexoTipos: { type: Array, default: () => [] },
        etnias: { type: Array, default: () => [] },
        idiomas: { type: Array, default: () => [] },
        estadosCiviles: { type: Array, default: () => [] },
        instruccionGrados: { type: Array, default: () => [] },
        procedenciaTipos: { type: Array, default: () => [] },
        ocupaciones: { type: Array, default: () => [] },
        edadTipos: { type: Array, default: () => [] },
    },

    mounted() {
        console.log( this.$moment )
    }
}
</script>

<style>

</style>