<template>
    <v-row class="mt-3 d-flex justify-center">
        <v-col cols="4" md="5" >
            <v-card>
                <v-card-title style="background: #ededed;">
                <h6>
                    Este proceso cambia el Paciente NN(actual)
                    por un Paciente que ya tiene una historia Clínica
                    en una atención
                </h6>
                </v-card-title>
                <v-card-text>
                <fieldset class="border">
                    <legend class="mb-0">
                        <label class="mb-0 text-subtitle-2">Cuenta Actual</label>
                    </legend>
                    <v-col class="pb-0" cols="12" md="12"> 
                        <v-text-field
                        :loading="loading"
                        @keyup.enter="getCuentaActual()"
                        v-model="form.IdCuentaAtencion"
                        type="number"
                        label="N° Cuenta"
                        hide-details="auto"
                        dense
                        outlined 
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
                        label="Financiamineto"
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
                        v-model="form.NroHistoriaClinica"
                        type="number"
                        label="N° Historia Clínica"
                        hide-details="auto"
                        dense
                        outlined 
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
                    Guardar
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

        async getCuentaActual(){
            try {
            this.loading = true;
            this.form.clear();
            const params = {
                ...this.form.data(),
            };
            const { data } = await this.form.get("/buscar/pacienteNN",{params})
            this.form.reset()
            if(data.data.IdPaciente){
                this.form.fill(data.data);
            }else this.$toast('info','Cuenta no existe')

            } catch (error) {
                this.$toast("error", error.message);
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
                const { data } = await this.form.get("/buscar/paciente-asignado",{params})
                if (data.IdPaciente) {
                    this.form.PacienteAsignado = data.ApellidoPaterno+' '+data.ApellidoMaterno+' '+data.PrimerNombre
                }else {
                    this.form.PacienteAsignado = null;
                    this.$toast('info','N° de historia sin resultado')
                }

            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading2 = false;
            }
        },

        async onSubmit(){
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "",
                message: 'Desea Continuar?',
                callback: () => {
                    this.submit();
                },
            });
        },

        async submit(){

            try {
                this.form.clear();
                const params = {
                    ...this.form.data(),
                };
                const { data } = await this.form.post("/buscar/paciente-asignado",{params})
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
            }

        }
    }
}

</script>
