<template>
    <v-card elevation="0">
        <v-card-title>
                    <v-icon left>{{ icon }}</v-icon>
                    <b>{{ title }}</b>
                    <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
                <v-row dense>
                    <v-col cols="12" sm="6" md="3">
                        <v-text-field dense outlined
                            v-model="form.NroHistoria"
                            label="N° Historia" clearable
                            hide-details="auto"
                            @input="inputNroHistoria"
                            @keyup.enter="getData()"
                        />
                    </v-col>
                    <v-col cols="12" sm="6" md="3">
                        <v-text-field dense outlined
                            v-model="form.NroArchivo"
                            label="N° Archivo" clearable
                            hide-details="auto"
                            @input="inputNroArchivo"
                            @keyup.enter="getData()"
                        />
                    </v-col>
                    <v-col cols="10" sm="6" md="5" lg="4">
                        <CBuscadorPaciente @selected="selected" @input="handleInput" ref="buscadorPaciente" />
                    </v-col>
                    <v-col cols="2" md="1" sm="2" class="text-left">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                </v-row>   
            <v-row>
                <v-col cols="12" sm="12">
                    <v-card outlined :loading="loading">
                        <v-card-subtitle class="d-flex py-2">
                            <b>DATOS DEL PACIENTE</b>
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <v-divider class="my-0"></v-divider>
                        <v-card-text>
                            <v-row>
                                <v-col cols="12" sm="6" md="5">
                                    <v-text-field dense outlined
                                                label="Paciente"
                                                :readonly="true"
                                                v-model="Paciente.ApellidosNombre"
                                                hide-details="auto"
                                    />
                                </v-col>
                                <v-col cols="6" sm="3" md="3">
                                    <v-text-field dense outlined
                                                label="Fecha Nacimiento"
                                                :readonly="true"
                                                v-model="Paciente.FechaNacimiento"
                                                hide-details="auto"
                                    />
                                </v-col>
                                <v-col cols="6" sm="3" md="2">
                                    <v-text-field dense outlined
                                                label="N° Documento"
                                                :readonly="true"
                                                v-model="Paciente.NroDocumento"
                                                hide-details="auto"
                                    />
                                </v-col>
                                <v-col cols="6" sm="4" md="2">
                                    <v-text-field dense outlined
                                                label="Edad"
                                                v-model="Paciente.Edad"
                                                :readonly="true"
                                                hide-details="auto"
                                    />
                                </v-col>
                                
                                <v-col cols="6" sm="4" md="2" >
                                    <v-text-field dense outlined
                                                label="Sexo"
                                                :readonly="true"
                                                v-model="Paciente.Sexo"
                                                hide-details="auto"
                                    />
                                </v-col>
                                <v-col cols="6" sm="4" md="2">
                                    <v-text-field dense outlined
                                                label="N° Archivo"
                                                :readonly="true"
                                                v-model="Paciente.NroArchivo"
                                                hide-details="auto"
                                    />
                                </v-col>
                                
                                <!--v-col cols="12" class="pb-0">
                                    <v-text-field dense outlined
                                                label="N Padres"
                                                :readonly="true"
                                                v-model="Paciente.Padres"
                                                hide-details="auto"
                                    />
                                </v-col-->

                                <v-col cols="6" sm="4" md="3">
                                    <v-text-field dense outlined
                                                label="Teléfono"
                                                :readonly="true"
                                                v-model="Paciente.Telefono"
                                                hide-details="auto"
                                    />
                                </v-col>

                                <v-col cols="12" sm="8" md="5">
                                    <v-text-field dense outlined
                                                label="Domicilio"
                                                :readonly="true"
                                                v-model="Paciente.Domicilio"
                                                hide-details="auto"
                                    />
                                </v-col>

                                <!--v-col cols="4" class="pb-0 pr-0">
                                    <v-text-field dense outlined
                                                label="Factor RH"
                                                :readonly="true"
                                                v-model="Paciente.FactorRh"
                                                hide-details="auto"
                                    />
                                </v-col>
                                <v-col cols="4" class="pb-0">
                                    <v-text-field dense outlined
                                                label="Grupo Sanguíneo"
                                                :readonly="true"
                                                v-model="Paciente.GrupoSanguineo"
                                                hide-details="auto"
                                    />
                                </v-col-->
                                <v-col cols="12">
                                    <v-textarea
                                        :readonly="true"
                                        outlined
                                        rows="2"
                                        name="input-7-4"
                                        v-model="Paciente.Alergias"
                                        label="Alergias"
                                        hide-details="auto"
                                    ></v-textarea>
                                </v-col>
                                
                            </v-row>
                        </v-card-text>
                    </v-card>
                    </v-col>
                    <v-col cols="12" class="mb-2">
                        <v-data-table v-if="atenciones.length>0" :headers="headersAtenciones" :items="atenciones" class="elevation-2 rounded"
                            :items-per-page="10" density="compact" disable-sort >

                            <template v-slot:[`item.DiagnosticoIngreso`]="{ item }" >
                                <template v-if="item.DiagnosticoIngreso.length > 0" >
                                    {{ item.DiagnosticoIngreso[0].CIE10 }} {{ item.DiagnosticoIngreso[0].Diagnostico }}
                                    <v-btn icon small @click="$refs.Diagnosticos.open(item)">
                                        <v-icon color="success" small>mdi-launch</v-icon>
                                    </v-btn>
                                    
                                </template>
                                
                            </template>

                            <template v-slot:[`item.actions`]="{ item }">
                                <template>
                                    <v-btn icon small @click="viewHistoria(item)" v-if="viewIcon(item)/*item.DiagnosticoIngreso && [1,2,4].includes(item.IdTipoServicio)*/" >
                                        <v-icon color="error">mdi-file-pdf-box</v-icon>
                                    </v-btn>
                                    <!--v-btn icon small @click="$refs.estadoCuenta.open({ cuenta: item.IdCuentaAtencion })" v-if="$canItem('EstadoCuenta', 'Modificar')">
                                        <v-icon small>mdi-file-table-box</v-icon>
                                    </v-btn-->
                                </template>
                            </template>
                        </v-data-table>
                    </v-col>    
            </v-row>
            
        </v-card-text>
        <EstadoCuenta ref="estadoCuenta"/>
        <Diagnosticos ref="Diagnosticos" />
    </v-card>
</template>
<script>
import CBuscadorPaciente from '../../../../../../../resources/js/components/common/CBuscadorPaciente.vue';
import EstadoCuenta from '@moduleFact/components/Facturacion/EstadoCuentaForm.vue';
import Diagnosticos from './Diagnosticos.vue';

export default {
    components:{
        EstadoCuenta,
        Diagnosticos
    },
    data() {
        return {
            icon: "mdi-compare",
            title: "HISTORIA CLÍNICA INDIVIDUAL",
            loading: false,
            form: new Form({
                PacienteId: null,
                NroHistoria: null,
                NroArchivo: null,
            }),
            Paciente: {
                ApellidosNombre: null,
                Domicilio: null,
                Sexo: null,
                Edad: null,
                Telefono: null,
                FactorRh: null,
                GrupoSanguineo: null,
                Alergias: null,
                Padres: null,

                ApellidoPaterno: null,
                ApellidoMaterno: null,
                Nombres: null,
                NroArchivo: null,
                FechaNacimiento: null,
                TipoNumeracion: null,
                NroDocumento: null,
                IdDocIdentidad: null,

            },

            headers: [
                
                { text: "Apellido Paterno", value: "ApellidoPaterno" },
                { text: "Apellido Materno", value: "ApellidoMaterno" },
                { text: "Nombres", value: "Nombres" },
                { text: "N° Archivo", value: "NroArchivo" },
                { text: "Fecha Nac", value: "FechaNacimiento" },
                { text: "Tipo Numeración", value: "TipoNumeracion" },
                { text: "Nro Documento", value: "NroDocumento" },
                //{ text: "IdDocIdentidad", value: "IdDocIdentidad"},
            ],

            headersAtenciones: [
                { text: "Fecha Ingreso", value: "FechaHoraIngreso", align: 'center' },
                { text: "N° Cuenta", value: "IdCuentaAtencion", align: 'center' },
                { text: "Tipo Servicio", value: "TipoServicio", align: 'center' },
                { text: "Especialidad", value: "Especialidad" },
                { text: "Consultorio Ingreso", value: "ServicioIngreso" },
                { text: "Dx Ingreso | Egreso", value: "DiagnosticoIngreso" },
                { text: "Médico", value: "MedicoIngreso" },
                { text: "Reporte", value: "actions", width: 100, align: "center" },
            ],

            atenciones: [],

        };
    },
    mounted() {

  },

  methods: {

    inputNroHistoria(){
        this.form.NroArchivo = null
        this.form.PacienteId = null
        this.$refs.buscadorPaciente.limpiarRegistro()
    },

    inputNroArchivo(){
        this.form.NroHistoria = null
        this.form.PacienteId = null
        this.$refs.buscadorPaciente.limpiarRegistro()
    },

    handleInput() {
        this.form.NroArchivo = null
        this.form.PacienteId = null
    },

    limpiarPaciente(){
        Object.keys(this.Paciente).forEach(attr => {
            this.Paciente[attr] = ""; 
        });
    },
    
    selected(pacienteId){
        this.form.NroHistoria = null
        this.form.NroArchivo = null
        this.form.PacienteId = pacienteId
        this.getData();
    },

    clear(){
        this.limpiarPaciente()
        this.atenciones = []
    },

    viewHistoria(item){
        if(item.IdTipoServicio == 1){
            window.open(`/externa/reportes/${item.IdAtencion}/formato`, '_blank')
        }else if([2,4].includes(item.IdTipoServicio)){
            window.open(`/emergencia/atenciones/${item.IdAtencion}/historiaAll`, '_blank')
        }
        
    },

    viewIcon(item){
        if(item.DiagnosticoIngreso.length == 0) return false; 
        if([2,3,4].includes(item.IdTipoServicio) && item.Evoluciones.length == 0) return false;
        return true;
    },

    async getData(){

        try {
            this.clear()
            this.loading = true
            const params = {
                ...this.form.data()
            };
            const {data} = await this.form.get('/archivoclinico/seguimiento',{ params })
            if(data.Paciente){
                this.Paciente = data.Paciente
                this.atenciones = data.Atenciones
            }else{
                this.$toast('info',`Sin resultados`)
                //this.clear()
            } 
            
            
        } catch (error) {
            this.$toast('error',error)
        } finally{
            this.loading = false;
        }
    }
   
  },
}

</script>
<style scoped>
    .custom-card {
        border: none;
    }

    .v-expansion-panels {
        z-index: auto !important;
    }
</style>