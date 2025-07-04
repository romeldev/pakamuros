<template>
    <v-row class="ma-3 d-flex justify-center">
        <v-col cols="12" sm="10" md="5" lg="4">
            <v-card>
                <v-card-title style="background: #fdfdfd;"><!--ededed -->
                    <h5>Este proceso cambia el Paciente NN(Actual) por un Paciente 
                    que ya tiene una Historia Clínica en una Atención</h5>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <v-card>
                                <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark style="background-color: #144c6f">
                                    Cuenta Actual
                                </v-card-subtitle>
                                <v-divider class="ma-0"></v-divider>
                                <v-card-text>
                                    <v-row>
                                        <v-col cols="12"> 
                                            <v-text-field
                                            :loading="loading"
                                            @keyup.enter="getCuentaActual()"
                                            @input="changeCuenta()"
                                            v-model="form.IdCuentaAtencion"
                                            type="number"
                                            label="N° Cuenta"
                                            hide-details="auto"
                                            dense clearable
                                            outlined
                                            :error="form.errors.has('IdCuentaAtencion')"
                                            :error-messages="form.errors.get('IdCuentaAtencion')" 
                                            ></v-text-field>            
                                        </v-col>
                                        <v-col cols="12"> 
                                            <v-text-field
                                            v-model="form.Paciente"
                                            label="Apellidos y Nombre"
                                            hide-details="auto"
                                            dense
                                            outlined
                                            readonly
                                            ></v-text-field>            
                                        </v-col>
                                        <v-col cols="12"> 
                                            <v-text-field
                                            v-model="form.Ingreso"
                                            label="Datos Ingreso"
                                            hide-details="auto"
                                            dense
                                            outlined
                                            readonly
                                            ></v-text-field>            
                                        </v-col>
                                        <v-col cols="12"> 
                                            <v-text-field
                                            v-model="form.Financiamiento"
                                            label="Financiamineto"
                                            hide-details="auto"
                                            dense
                                            outlined 
                                            readonly
                                            ></v-text-field>            
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-col>
                        <v-col cols="12">
                            <v-card>
                                <v-card-subtitle class="pt-2 pb-2 d-flex white--text" dark style="background-color: #144c6f">
                                    Paciente que se asignará la cuenta
                                </v-card-subtitle>
                                <v-divider class="ma-0"></v-divider>
                                <v-card-text>
                                    <v-row>
                                        <v-col cols="12"> 
                                            <v-text-field
                                            :loading="loading2"
                                            @keyup.enter="getPacienteAsignar()"
                                            @input="changeHistoria()"
                                            v-model="form.NroHistoriaClinica"
                                            label="N° Historia Clínica"
                                            hide-details="auto"
                                            dense clearable
                                            outlined
                                            :error="form.errors.has('NroHistoriaClinica')"
                                            :error-messages="form.errors.get('NroHistoriaClinica')" 
                                            ></v-text-field>            
                                        </v-col>
                                        <v-col cols="12"> 
                                            <v-text-field
                                            v-model="form.PacienteAsignado"
                                            label="Apellidos y Nombre"
                                            hide-details="auto"
                                            dense
                                            outlined
                                            readonly
                                            ></v-text-field>            
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn @click="onSubmit()" color="primary" dark >
                        Aceptar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-col>
    </v-row>
</template>

<script>

export default {

    data(){
        return {

            form: new Form({
                IdCuentaAtencion: null,
                Paciente: null,
                Ingreso: null,
                Financiamiento: null,
                NroHistoriaClinica: null,
                PacienteAsignado: null
            }),

            loading: false,
            loading2: false

        }
    },

    methods:{

        changeCuenta(){
            this.form.Paciente = null
            this.form.Ingreso = null
            this.form.Financiamiento = null
        },

        changeHistoria(){
            this.form.PacienteAsignado = null
        },

        async getCuentaActual(){
            try {
            this.loading = true;
            this.form.clear();
            const params = {
                ...this.form.data(),
            };
            const { data } = await this.form.get("/archivoclinico/pacienteNN",{params})
            if(data.data.IdPaciente){
                this.form.Paciente = data.data.Paciente
                this.form.Ingreso = data.data.Ingreso
                this.form.Financiamiento = data.data.Financiamiento
                return true
            }else {
                this.$toast('info','Cuenta no existe')
                return false
            }

            } catch (error) {
                this.$toast("error", error.message);
                return false
            } finally {
                this.loading = false;
            }
        },

        async getPacienteAsignar(){
            try {
                this.loading2 = true;
                this.form.clear();
                const params = {
                    ...this.form.data(),
                };
                const { data } = await this.form.get("/archivoclinico/paciente-asignado",{params})
                if (data.IdPaciente) {
                    this.form.PacienteAsignado = data.ApellidoPaterno+' '+data.ApellidoMaterno+' '+data.PrimerNombre
                    return true
                }else {
                    this.form.PacienteAsignado = null;
                    this.$toast('info','N° de historia no existe')
                    return false
                }

            } catch (error) {
                this.$toast("error", error.message);
                return false
            } finally {
                this.loading2 = false;
            }
        },

        validarForm(){
            this.form.errors.clear();
            if (this.form.IdCuentaAtencion == null) this.form.errors.set("IdCuentaAtencion", "Ingrese Cuenta")
            if(this.form.NroHistoriaClinica == null) this.form.errors.set("NroHistoriaClinica","Ingrese Nro Historia")
            return this.form.errors.any()==false;
        },

        async onSubmit(){
            
            const isValid = this.validarForm()
            if (isValid) {
                const result     = await this.getCuentaActual()
                const result2    = await this.getPacienteAsignar()

                if (result && result2) {
                    this.$store.dispatch("SHOW_CONFIRM", {
                        title: "",
                        message: 'Desea Continuar?',
                        callback: () => {
                            this.submit();
                        },
                    });
                }
            }
            
        },

        async submit(){

            try {
                this.form.clear();
                const params = {
                    ...this.form.data(),
                };
                const { data } = await this.form.post("/archivoclinico/asignar-cuenta",{params})
                if (data.data) {
                    this.$toast("success", 'Actualización exitosa')
                    this.form.reset()
                }

            } catch (error) {
                this.$toast("error", error.message);
            } finally {
            }

        }
    }
}

</script>
<style scoped>
</style>
