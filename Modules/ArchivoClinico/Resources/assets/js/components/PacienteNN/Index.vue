<template>
    <v-row class="mt-3 d-flex justify-center">
        <v-col cols="4" md="5" >
            <v-card>
                <v-card-title style="background: #fdfdfd;"><!--ededed -->
                <h6 class="text-wrap">
                    Este proceso cambia el Paciente NN(actual) por un Paciente que ya tiene una historia Clínica en una atención
                </h6>
                </v-card-title>
                <v-divider class="my-0"></v-divider>
                <v-card-text>
                <fieldset class="border">
                    <legend class="mb-0">
                        <label class="mb-0 text-subtitle-2">Cuenta Actual</label>
                    </legend>
                    <v-col class="pb-0" cols="12" md="12"> 
                        <v-text-field
                        :loading="loading"
                        @keyup.enter="getCuentaActual()"
                        @input="changeCuenta()"
                        v-model="form.IdCuentaAtencion"
                        type="number"
                        label="N° Cuenta"
                        hide-details="auto"
                        dense
                        outlined
                        :error="form.errors.has('IdCuentaAtencion')"
                        :error-messages="form.errors.get('IdCuentaAtencion')" 
                        ></v-text-field>            
                    </v-col>
                    <v-col class="pt-1 pb-0" cols="12"> 
                        <v-text-field
                        v-model="form.Paciente"
                        label="Apellidos y Nombre"
                        hide-details="auto"
                        dense
                        outlined
                        readonly
                        ></v-text-field>            
                    </v-col>
                    <v-col class="pt-1 pb-0" cols="12"> 
                        <v-text-field
                        v-model="form.Ingreso"
                        label="Datos Ingreso"
                        hide-details="auto"
                        dense
                        outlined
                        readonly
                        ></v-text-field>            
                    </v-col>
                    <v-col class="pt-1 pb-0" cols="12"> 
                        <v-text-field
                        v-model="form.Financiamiento"
                        label="Financiamiento"
                        hide-details="auto"
                        dense
                        outlined 
                        readonly
                        ></v-text-field>            
                    </v-col>
                </fieldset>
                <fieldset class="border">
                    <legend class="mb-0">
                        <label class="mb-0 text-subtitle-2">Paciente que se asignará la cuenta</label>
                    </legend>
                    <v-col class="pt-1 pb-0" cols="12" md="12"> 
                        <v-text-field
                        :loading="loading2"
                        @keyup.enter="getPacienteAsignar()"
                        @input="changeHistoria()"
                        v-model="form.NroHistoriaClinica"
                        label="N° Historia Clínica"
                        hide-details="auto"
                        dense
                        outlined
                        :error="form.errors.has('NroHistoriaClinica')"
                        :error-messages="form.errors.get('NroHistoriaClinica')" 
                        ></v-text-field>            
                    </v-col>
                    <v-col class="pt-1 pb-0" cols="12"> 
                        <v-text-field
                        v-model="form.PacienteAsignado"
                        label="Apellidos y Nombre"
                        hide-details="auto"
                        dense
                        outlined
                        readonly
                        ></v-text-field>            
                    </v-col>

                </fieldset>
                <div class="text-center pt-2">
                    <v-btn
                    @click="onSubmit()"
                    color="primary"
                    dark
                    >
                    Aceptar
                    </v-btn>
                </div>
                </v-card-text>
                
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
