<template>
    <v-card outlined class="custom-card">
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{ icon }}</v-icon>{{ title }}
                    <v-spacer></v-spacer>
                    <!--v-btn color="primary" small rounded @click="clickCrud()">
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn-->
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-row class="pa-3">
                 <!-- CITA -->
                 <v-col cols="12" sm="6" class="pr-0">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>BUSQUEDA</b>
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <!-- IdTipoServicio -->
                                    
                                    <v-col cols="5" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                            v-model="form.NroHistoria"
                                            label="N° Historia"
                                            hide-details="auto"
                                        />
                                    </v-col>
                                    <v-col cols="5" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                            v-model="form.NroArchivo"
                                            label="N° Archivo"
                                            hide-details="auto"
                                        />
                                    </v-col>
                                    <v-col cols="2" class="pb-0">
                                        <v-btn
                                            depressed
                                            color="primary"
                                            @click="getData()"
                                            >
                                            Buscar
                                        </v-btn>
                                    </v-col>
                                    <v-col cols="12">
                                        <CBuscadorPaciente @selected="selected" />
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>DATOS DEL PACIENTE</b>
                                <v-spacer></v-spacer>
                            </v-card-subtitle>
                            <v-divider class="my-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <!-- IdFuenteFinanciamiento -->
                                    <v-col cols="10" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                                    label="Paciente"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    <!-- IdTipoFinanciamiento -->
                                    <v-col cols="2" class="pb-0">
                                        <v-text-field dense outlined
                                                    label="Edad"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    <v-col cols="10" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                                    label="Domicilio"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    <v-col cols="2" class="pb-0">
                                        <v-text-field dense outlined
                                                    label="Sexo"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    
                                    <v-col cols="12" class="pb-0">
                                        <v-text-field dense outlined
                                                    label="N Padres"
                                                    hide-details="auto"
                                        />
                                    </v-col>

                                    <v-col cols="4" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                                    label="Telefono"
                                                    hide-details="auto"
                                        />
                                    </v-col>

                                    <v-col cols="4" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                                    label="Factor RH"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    <v-col cols="4" class="pb-0">
                                        <v-text-field dense outlined
                                                    label="Grupo Sanguíneo"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    <v-col cols="12">
                                        <v-textarea
                                            solo
                                            rows="2"
                                            name="input-7-4"
                                            label="Alergias"
                                            hide-details="auto"
                                        ></v-textarea>
                                    </v-col>
                                    
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>
<script>
import CBuscadorPaciente from '../../../../../../../resources/js/components/common/CBuscadorPaciente.vue';
export default {
    data() {
        return {
            icon: "mdi-compare",
            title: "Historia Clínica Individual",
            loading: false,
            form: new Form({
                PacienteId: null,
                NroHistoria: null,
                NroArchivo: null,
                /*ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,*/
            }),

            headers: [
                { text: "DNI", value: "empleado.DNI" },
                { text: "Apellido Paterno", value: "empleado.ApellidoPaterno" },
                { text: "Apellido Materno", value: "empleado.ApellidoMaterno" },
                { text: "Nombres", value: "empleado.Nombres" },
                { text: "Operaciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
        };
    },
    mounted() {
    //this.getData();
  },

  methods: {
    
    selected(pacienteId){
        this.form.PacienteId = pacienteId
        //this.getData();
    },

    async getData(){

        try {
            const params = {
                ...this.form.data(),
            };
            const {data} = await this.form.get('/archivoclinico/seguimiento',{ params })
            
        } catch (error) {
            this.$toast('error',error)
        }
    }
   
  },
}

</script>
<style scoped>
.custom-card {
  border: none; /* Elimina el borde */
  /* Otras personalizaciones de estilo */
}
</style>