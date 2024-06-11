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
                                            @input="inputNroHistoria"
                                            @keyup.enter="getData()"
                                        />
                                    </v-col>
                                    <v-col cols="5" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                            v-model="form.NroArchivo"
                                            label="N° Archivo"
                                            hide-details="auto"
                                            @input="inputNroArchivo"
                                            @keyup.enter="getData()"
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
                                        <CBuscadorPaciente @selected="selected" @input="handleInput" ref="buscadorPaciente" />
                                    </v-col>
                                </v-row>
                                <v-row class="mt-3">
                                    <v-data-table :headers="headers" :items="Paciente2" 
                                                    disable-sort disable-filtering
                                                    hide-default-footer
                                                    mobile-breakpoint="0" density="compact">

                                    </v-data-table>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-card outlined :loading="loading">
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
                                                    :readonly="true"
                                                    v-model="Paciente.ApellidosNombre"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    <!-- IdTipoFinanciamiento -->
                                    <v-col cols="2" class="pb-0">
                                        <v-text-field dense outlined
                                                    label="Edad"
                                                    v-model="Paciente.Edad"
                                                    :readonly="true"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    <v-col cols="9" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                                    label="Domicilio"
                                                    :readonly="true"
                                                    v-model="Paciente.Domicilio"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    <v-col cols="3" class="pb-0">
                                        <v-text-field dense outlined
                                                    label="Sexo"
                                                    :readonly="true"
                                                    v-model="Paciente.Sexo"
                                                    hide-details="auto"
                                        />
                                    </v-col>
                                    
                                    <v-col cols="12" class="pb-0">
                                        <v-text-field dense outlined
                                                    label="N Padres"
                                                    :readonly="true"
                                                    v-model="Paciente.Padres"
                                                    hide-details="auto"
                                        />
                                    </v-col>

                                    <v-col cols="4" class="pb-0 pr-0">
                                        <v-text-field dense outlined
                                                    label="Telefono"
                                                    :readonly="true"
                                                    v-model="Paciente.Telefono"
                                                    hide-details="auto"
                                        />
                                    </v-col>

                                    <v-col cols="4" class="pb-0 pr-0">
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
                                    </v-col>
                                    <v-col cols="12">
                                        <v-textarea
                                            :readonly="true"
                                            solo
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
            </v-row>
            <!--v-row-->
                <v-data-table v-if="atenciones.length>0" :headers="headersAtenciones" :items="atenciones"  class="mb-2"
                    mobile-breakpoint="0" :items-per-page="5" density="compact">
                    <template v-slot:[`item.CitaMotivo`]="{ item }">
                        <v-tooltip top>
                            <template v-slot:activator="{ on, attrs }">
                                <span v-bind="attrs" v-on="on">
                                    {{ truncateByWords(item.CitaMotivo, 3) | capitalize }}
                                </span>
                            </template>
                            <span class="tooltip-content">{{item.CitaMotivo | capitalize}}</span>
                        </v-tooltip>
                    </template>
                    <template v-slot:[`item.actions`]="{ item }">
                        <template>
                            <v-btn icon small @click="$refs.estadoCuenta.open({ cuenta: item.IdCuentaAtencion })">
                                <v-icon small>mdi-file-table-box</v-icon>
                            </v-btn>
                        </template>
                    </template>
                </v-data-table>
            <!--/v-row-->
        </v-card-text>
        <EstadoCuenta ref="estadoCuenta"/>
    </v-card>
</template>
<script>
import CBuscadorPaciente from '../../../../../../../resources/js/components/common/CBuscadorPaciente.vue';
import EstadoCuenta from '@moduleFact/components/Facturacion/EstadoCuentaForm.vue'

export default {
    components:{
        EstadoCuenta,
    },
    data() {
        return {
            icon: "mdi-compare",
            title: "Historia Clínica Individual",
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
 
            Paciente2: [],

            headers: [
                
                { text: "Apellido Paterno", value: "ApellidoPaterno" },
                { text: "Apellido Materno", value: "ApellidoMaterno" },
                { text: "Nombres", value: "Nombres" },
                { text: "N° Archivo", value: "NroArchivo" },
                { text: "Fecha Nac", value: "FechaNacimiento" },
                { text: "Tipo Numeración", value: "TipoNumeracion" },
                { text: "Nro Documento", value: "NroDocumento" },
                { text: "IdDocIdentidad", value: "IdDocIdentidad"},
            ],

            headersAtenciones: [
                { text: "Fecha Ingreso", value: "FechaHoraIngreso" },
                { text: "Cuenta", value: "IdCuentaAtencion" },
                { text: "Tipo Servicio", value: "TipoServicio" },
                { text: "Especialidad", value: "Especialidad" },
                { text: "Servicio Ingreso", value: "ServicioIngreso" },
                //{ text: "Motivo", value: "CitaMotivo" },
                { text: "Dx Ingreso", value: "DiagnosticoIngreso" },
                { text: "Médico", value: "MedicoIngreso" },
                { text: "", value: "actions", width: 100, align: "center" },
            ],

            atenciones: [],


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

    inputNroHistoria(){
        this.form.NroArchivo = null
        this.form.PacienteId = null
        this.$refs.buscadorPaciente.limpiarRegistro()
    },

    inputNroArchivo(){
        this.form.NroHistoria = null
        this.$refs.buscadorPaciente.limpiarRegistro()
    },

    handleInput(value) {
        this.form.NroArchivo = null
        this.form.PacienteId = null
    },

    limpiarPaciente(){
        Object.keys(this.Paciente).forEach(attr => {
            this.Paciente[attr] = ""; 
        });
    },

    truncateByWords(text, limit){
        if( text == null || text.length== 0) return '';
        let words = text.split(' ');
        let truncatedText = words.slice(0, limit).join(' ');
        if (words.length > limit) {
            truncatedText += '...';
        }
        return truncatedText;
    },
    
    selected(pacienteId){
        this.form.PacienteId = pacienteId
        this.getData();
    },

    clear(){
        this.limpiarPaciente()
        this.Paciente2 = []
        this.atenciones = []
    },

    async getData(){

        try {
            this.clear()
            this.loading = true
            const params = {
                ...this.form.data()
            };
            const {data} = await this.form.get('/archivoclinico/seguimiento',{ params })
            console.log('pacieente::'+data.Paciente);
            if(data.Paciente){
                this.Paciente = data.Paciente
                this.Paciente2 = [data.Paciente]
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

    .tooltip-content {
        max-width: 80px; /* Ajusta este valor según tus necesidades */
        white-space: normal; /* Permite que el texto se ajuste a múltiples líneas */
        word-wrap: break-word; /* Asegura que las palabras largas se dividan correctamente */
    }
</style>