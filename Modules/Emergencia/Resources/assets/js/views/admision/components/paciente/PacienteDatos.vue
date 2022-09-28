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
                        <!-- ApellidoPaterno -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Apellido Paterno"
                                v-model="form.paciente.datos.ApellidoPaterno"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.ApellidoPaterno')"
                                :error-messages="form.errors.get('paciente.datos.ApellidoPaterno')"
                            ></v-text-field>
                        </v-col>
                        <!-- ApellidoMaterno -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Apellido Materno"
                                v-model="form.paciente.datos.ApellidoMaterno"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.ApellidoMaterno')"
                                :error-messages="form.errors.get('paciente.datos.ApellidoMaterno')"
                            ></v-text-field>
                        </v-col>
                        <!-- PrimerNombre -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Primer Nombre"
                                v-model="form.paciente.datos.PrimerNombre"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.PrimerNombre')"
                                :error-messages="form.errors.get('paciente.datos.PrimerNombre')"
                            ></v-text-field>
                        </v-col>
                        <!-- SegundoNombre -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Segundo Nombre"
                                v-model="form.paciente.datos.SegundoNombre"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.SegundoNombre')"
                                :error-messages="form.errors.get('paciente.datos.SegundoNombre')"
                            ></v-text-field>
                        </v-col>
                        <!-- TercerNombre -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="Tercer Nombre"
                                v-model="form.paciente.datos.TercerNombre"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.TercerNombre')"
                                :error-messages="form.errors.get('paciente.datos.TercerNombre')"
                            ></v-text-field>
                        </v-col>
                        <!-- FechaNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="date"
                                label="Fecha Nacimiento"
                                v-model="form.paciente.datos.FechaNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.FechaNacimiento')"
                                :error-messages="form.errors.get('paciente.datos.FechaNacimiento')"
                            ></v-text-field>
                        </v-col>
                        <!-- HoraNacimiento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="time"
                                label="N.Hora"
                                v-model="form.paciente.datos.HoraNacimiento"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.HoraNacimiento')"
                                :error-messages="form.errors.get('paciente.datos.HoraNacimiento')"
                            ></v-text-field>
                        </v-col>
                        <!-- IdTipoSexo -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="sexoTipos"
                                item-value="IdTipoSexo"
                                item-text="DescripcionLarga"
                                label="Sexo"
                                v-model="form.paciente.datos.IdTipoSexo"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdTipoSexo')"
                                :error-messages="form.errors.get('paciente.datos.IdTipoSexo')"
                            ></v-select>
                        </v-col>
                        <!-- IdEtnia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="etnias"
                                item-value="codetni"
                                item-text="dCorto"
                                label="Etnia"
                                v-model="form.paciente.datos.IdEtnia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdEtnia')"
                                :error-messages="form.errors.get('paciente.datos.IdEtnia')"
                            ></v-select>
                        </v-col>
                        <!-- IdIdioma -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="idiomas"
                                item-value="IdIdioma"
                                item-text="Lengua"
                                label="Idioma M."
                                v-model="form.paciente.datos.IdIdioma"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdIdioma')"
                                :error-messages="form.errors.get('paciente.datos.IdIdioma')"
                            ></v-select>
                        </v-col>
                        <!-- NroOrdenHijo -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="number"
                                label="Numero Hijo"
                                v-model="form.paciente.datos.NroOrdenHijo"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.NroOrdenHijo')"
                                :error-messages="form.errors.get('paciente.datos.NroOrdenHijo')"
                            ></v-text-field>
                        </v-col>

                        <!-- Edad -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="number" min="0"
                                label="Edad"
                                v-model="form.paciente.datos.Edad"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.Edad')"
                                :error-messages="form.errors.get('paciente.datos.Edad')"
                                :disabled="!editEdad"
                            ></v-text-field>
                        </v-col>
                        <!-- IdTipoEdad -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="edadTipos"
                                item-value="IdTipoEdad"
                                item-text="DescripcionLarga"
                                label="T.Edad"
                                v-model="form.paciente.datos.IdTipoEdad"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdTipoEdad')"
                                :error-messages="form.errors.get('paciente.datos.IdTipoEdad')"
                                :disabled="!editEdad"
                            ></v-select>
                        </v-col>

                    </v-row>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-row>
                        <!-- IdEstadoCivil -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense
                                :items="estadosCiviles"
                                item-value="IdEstadoCivil"
                                item-text="dCorto"
                                label="Estado Civil"
                                v-model="form.paciente.datos.IdEstadoCivil"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdEstadoCivil')"
                                :error-messages="form.errors.get('paciente.datos.IdEstadoCivil')"
                            ></v-select>
                        </v-col>
                        <!-- IdPaciente -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                label="ID Paciente"
                                v-model="form.paciente.datos.IdPaciente"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdPaciente')"
                                :error-messages="form.errors.get('paciente.datos.IdPaciente')"
                                disabled
                            ></v-text-field>
                        </v-col>
                        <!-- IdGradoInstruccion -->
                        <v-col cols="12">
                            <v-select dense
                                :items="instruccionGrados"
                                item-value="IdGradoInstruccion"
                                item-text="dCorto"
                                label="Grado de Instruccion"
                                v-model="form.paciente.datos.IdGradoInstruccion"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdGradoInstruccion')"
                                :error-messages="form.errors.get('paciente.datos.IdGradoInstruccion')"
                            ></v-select>
                        </v-col>



                        <!-- Telefono -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense
                                type="tel"
                                label="Telefono"
                                v-model="form.paciente.datos.Telefono"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.Telefono')"
                                :error-messages="form.errors.get('paciente.datos.Telefono')"
                            ></v-text-field>
                        </v-col>
                        <!-- Email -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense
                                type="Email"
                                label="Correo"
                                v-model="form.paciente.datos.Email"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.Email')"
                                :error-messages="form.errors.get('paciente.datos.Email')"
                            ></v-text-field>
                        </v-col>

                        <!-- IdProcedencia -->
                        <v-col cols="12">
                            <v-select dense
                                :items="procedenciaTipos"
                                item-value="IdProcedencia"
                                item-text="dCorto"
                                label="Procedencia"
                                v-model="form.paciente.datos.IdProcedencia"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdProcedencia')"
                                :error-messages="form.errors.get('paciente.datos.IdProcedencia')"
                            ></v-select>
                        </v-col>
                        <!-- IdTipoOcupacion -->
                        <v-col cols="12">
                            <v-select dense
                                :items="ocupaciones"
                                item-value="IdTipoOcupacion"
                                item-text="dCorto"
                                label="Ocupacion"
                                v-model="form.paciente.datos.IdTipoOcupacion"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.IdTipoOcupacion')"
                                :error-messages="form.errors.get('paciente.datos.IdTipoOcupacion')"
                            ></v-select>
                        </v-col>
                        <!-- NombrePadre -->
                        <v-col cols="12">
                            <v-text-field dense
                                label="Nombre del padre"
                                v-model="form.paciente.datos.NombrePadre"
                                hide-details="auto"
                                :error="form.errors.has('paciente.datos.NombrePadre')"
                                :error-messages="form.errors.get('paciente.datos.NombrePadre')"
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
        form: { type: Object },
        sexoTipos: { type: Array, default: () => [] },
        edadTipos: { type: Array, default: () => [] },
        etnias: { type: Array, default: () => [] },
        idiomas: { type: Array, default: () => [] },
        estadosCiviles: { type: Array, default: () => [] },
        instruccionGrados: { type: Array, default: () => [] },
        procedenciaTipos: { type: Array, default: () => [] },
        ocupaciones: { type: Array, default: () => [] },
    },

    mounted() {
        console.log( this.$moment )
    },

    computed: {
        editEdad() {
            // se puede editar la edad siempre que no tenga fecha nacimiento o sea un NN
            return !this.form.paciente.datos.FechaNacimiento
        },
    },

    watch: {
        'form.paciente.datos.FechaNacimiento': {
            immediate: true,
            handler(value) {
                this.calEdad()
            },
        },
        'form.paciente.datos.HoraNacimiento': {
            immediate: true,
            handler(value) {
                this.calEdad()
            },
        },
    },

    methods: {
        calEdad() {
            let fechaNac = this.form.paciente.datos.FechaNacimiento
            let horaNac = this.form.paciente.datos.HoraNacimiento

            if(fechaNac) {
                let fechaHoraNac = horaNac? fechaNac+' '+horaNac: fechaNac
                // console.log({fechaHoraNac})
                const years = this.$moment().diff(fechaHoraNac, 'years',false);
                const months = this.$moment().diff(fechaHoraNac, 'months',false);
                const days = this.$moment().diff(fechaHoraNac, 'days',false);
                const hours = this.$moment().diff(fechaHoraNac, 'hours',false);

                if(years > 0) {
                    this.form.paciente.datos.Edad = years
                    this.form.paciente.datos.IdTipoEdad = '1'
                }else if( months > 0){
                    this.form.paciente.datos.Edad = months
                    this.form.paciente.datos.IdTipoEdad = '2'
                }else if( days > 0) {
                    this.form.paciente.datos.Edad = days
                    this.form.paciente.datos.IdTipoEdad = '3'
                }else {
                    this.form.paciente.datos.Edad = hours
                    this.form.paciente.datos.IdTipoEdad = '4'
                }
            }else{
                this.form.paciente.datos.Edad = null
                this.form.paciente.datos.IdTipoEdad = null
            }

            if(!this.form.registro.IdAtencion){
                this.form.registro.IdTipoEdad = this.form.paciente.datos.IdTipoEdad
                this.form.registro.Edad = this.form.paciente.datos.Edad
            }
        }
    }
}
</script>

<style>

</style>
