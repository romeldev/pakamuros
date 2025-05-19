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
                            @keypress="onlyNumber($event)"
                        />
                    </v-col>
                    <v-col cols="12" sm="6" md="3">
                        <v-text-field dense outlined
                            v-model="form.NroArchivo"
                            label="N° Archivo" clearable
                            hide-details="auto"
                            @input="inputNroArchivo"
                            @keyup.enter="getData()"
                            @keypress="onlyNumber($event)"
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
                        <v-card-subtitle class="d-flex py-2" :class="{ 'background-active': Paciente.ApellidosNombre !== null }">
                            <b :class="{ 'white--text': Paciente.ApellidosNombre !== null }">DATOS DEL PACIENTE</b>
                            
                            <v-spacer></v-spacer>
                        </v-card-subtitle>
                        <v-divider class="my-0"></v-divider>
                        <v-card-text :class="{ 'background-active2': Paciente.ApellidosNombre !== null }">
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
                            <v-alert class="mt-4 d-flex justify-center alerta-blanca" type="error" 
                                v-if="showFallecidoAlert" dense outlined>
                                <v-row dense>
                                    <v-col cols="12" class="mb-n2">
                                        <!-- <div class="alert alert-danger text-center" style="height: 45px;"> -->
                                            <b><h5>PACIENTE FALLECIDO</h5></b>
                                        <!-- </div> -->
                                    </v-col>
                                </v-row>
                            </v-alert>
                        </v-card-text>
                    </v-card>
                    </v-col>
                    <v-col cols="12" v-if="atenciones.length>0">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>HISTORIA INDIVIDUAL RESUMIDA DEL ESTABLECIMIENTO</b>
                            </v-card-subtitle>
                            <v-divider class="ma-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <v-col cols="12" class="mb-2">
                                        <v-data-table v-if="atenciones.length>0" :headers="headersAtenciones" 
                                            :items="atenciones" class="elevation-2 rounded" disable-filtering :loading="loading"
                                            disable-pagination hide-default-footer density="compact" disable-sort >

                                            <template v-slot:[`item.DiagnosticoIngreso`]="{ item }" >
                                                <template v-if="item.DiagnosticoIngreso.length > 0" >
                                                    {{ item.DiagnosticoIngreso[0].CIE10 }} {{ item.DiagnosticoIngreso[0].Diagnostico }}
                                                    <v-btn icon small @click="$refs.Diagnosticos.open(item)">
                                                        <v-icon color="success" size="20">mdi-loupe</v-icon>
                                                    </v-btn>
                                                    
                                                </template>
                                                
                                            </template>
                                            <!-- <template v-slot:[`item.TipoServicio`]="{ item }" >
                                                    <div>{{ item.ServicioIngreso }}</div>
                                                    <v-chip label small :color="item.ColorServicio"
                                                        >{{ item.TipoServicio }}
                                                    </v-chip>                                             
                                            </template> -->
                                            <template v-slot:[`item.TipoServicio`]="{ item }" >
                                                    <v-chip label small :color="item.ColorServicio"
                                                        >{{ item.TipoServicio }}
                                                    </v-chip>                                             
                                            </template>
                                            <template v-slot:[`item.actions`]="{ item }">
                                                <template>
                                                    <v-btn icon small @click="openMotivoModal(item)" v-if="item.CitaMotivo || item.MotivoEmerHospi">
                                                        <v-icon title="VER MOTIVO">mdi-eye</v-icon>
                                                    </v-btn>
                                                    <v-btn icon small @click="viewHistoria(item)" v-if="viewIcon(item)/*item.DiagnosticoIngreso && [1,2,4].includes(item.IdTipoServicio)*/" >
                                                        <v-icon color="error">mdi-file-pdf-box</v-icon>
                                                    </v-btn>
                                                    <!--v-btn icon small @click="$refs.estadoCuenta.open({ cuenta: item.IdCuentaAtencion })" v-if="$canItem('EstadoCuenta', 'Modificar')">
                                                        <v-icon small>mdi-file-table-box</v-icon>
                                                    </v-btn-->
                                                    <!-- Nuevo botón para ver motivo -->
                                                </template>
                                            </template>
                                        </v-data-table>
                                    </v-col>
                                    <v-col cols="12" sm="2" md="2">
                                        <v-select dense outlined
                                            v-model="itemsPerPage"
                                            :items="[10, 15, 25, 50]"
                                            label="Ítems por página"
                                            hide-details="auto"
                                            @change="getData()"
                                        ></v-select>
                                    </v-col>
                                    <v-col cols="12" sm="10" md="10">
                                        <v-pagination
                                            v-model="page"
                                            :length="pageCount"
                                            total-visible="7"
                                            @input="getData(false)"
                                        ></v-pagination>
                                    </v-col> 
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                       
            </v-row>
            
        </v-card-text>
        <EstadoCuenta ref="estadoCuenta"/>
        <Diagnosticos ref="Diagnosticos" />
        <v-dialog v-model="motivoModal" max-width="600">
            <v-card>
                <v-card-title>
                    <v-icon left>mdi-text-box-search</v-icon>
                    MOTIVO DE LA CONSULTA
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="motivoModal = false">
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row>
                        <template v-if="parsedMotivo">
                        <v-col cols="12">
                            <v-textarea
                            outlined dense hide-details
                            readonly rows="1" auto-grow
                            label="Motivo de Consulta"
                            :value="parsedMotivo.MotivoConsulta || 'No especificado'"
                            ></v-textarea>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field
                            outlined dense hide-details
                            readonly
                            label="Tiempo de Enfermedad"
                            :value="parsedMotivo.TiempoEnfermedad || 'No especificado'"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field
                            outlined dense hide-details
                            readonly
                            label="Funciones Biológicas"
                            :value="parsedMotivo.FuncionesBiologicas || 'No especificado'"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-textarea
                            outlined dense hide-details
                            readonly
                            label="Relato del Paciente"
                            :value="parsedMotivo.Relato || 'No especificado'"
                            rows="1"
                            auto-grow
                            ></v-textarea>
                        </v-col>
                        </template>     
                    <!-- <v-alert v-else type="info">
                        No se encontró información del motivo de consulta
                    </v-alert> -->
                    <template v-else>
                        <v-col cols="12">
                            <v-textarea
                            outlined dense hide-details
                            readonly rows="1" auto-grow
                            label="Motivo de Consulta"
                            :value="motivoEmerHospi || 'No especificado'"
                            ></v-textarea>
                        </v-col>
                        </template>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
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
            motivoModal: false,
      parsedMotivo: null,
            motivoEmerHospi: null,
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
                // { text: "Especialidad", value: "Especialidad" },
                { text: "Consultorio Ingreso", value: "ServicioIngreso" },
                { text: "Dx Ingreso | Egreso", value: "DiagnosticoIngreso" },
                { text: "Fecha Egreso", value: "FechaEgreso", align: 'center' },
                { text: "Médico", value: "MedicoIngreso" },
                { text: "Motivo/Reporte", value: "actions", width: 100, align: "center" },
            ],

            atenciones: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

        };
    },
    mounted() {

  },
computed: {
  showFallecidoAlert() {
    return this.atenciones.length > 0 && 
           this.atenciones.some(a => a.PacienteFallec === 4);
  }
},
  methods: {
    openMotivoModal(item) {
      try {
        if (item.IdTipoServicio === 1 && item.CitaMotivo) {
        this.parsedMotivo = JSON.parse(item.CitaMotivo);
        this.motivoEmerHospi = null; // Limpiamos el otro motivo
        } else {
        this.parsedMotivo = null;
        this.motivoEmerHospi = item.MotivoEmerHospi || 'No especificado';
        }
      } catch (e) {
        console.error("Error parsing CitaMotivo:", e);
        this.parsedMotivo = null;
        this.motivoEmerHospi = item.MotivoEmerHospi || 'No especificado';
      }
      this.motivoModal = true;
    },
    onlyNumber(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode < 48 || charCode > 57) {
            event.preventDefault(); // Evita la entrada si no es un número (0-9)
            }
        },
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

    async getData(resetPage = true) {
        if (resetPage) this.page = 1;
        try {
            this.loading = true;
            this.clear(); // Si realmente necesitas limpiar antes de cargar
            
            const params = {
                ...this.form.data(),
                itemsPerPage: this.itemsPerPage,
                page: this.page,
            };

            // Usar axios directamente como en CajaCaja
            const { data } = await axios.get('/archivoclinico/seguimiento', { params });

            // Estructura de respuesta consistente
            if (data.Paciente) {
                this.Paciente = data.Paciente
                this.atenciones = data.Atenciones
                
                // Manejo de paginación como en CajaCaja
                this.pageCount = data.Atenciones?.length === 0 ? 0 : (data.meta?.last_page || 1);
                
                // Si no hay resultados pero la estructura es diferente
                if (data.Atenciones?.length === 0) {
                    this.$toast('info', 'Sin resultados');
                }
            } else {
                this.$toast('info', 'Sin resultados');
                this.Paciente = null;
                this.atenciones = [];
                this.pageCount = 0;
            }
        } catch (error) {
            // Manejo de error consistente
            const errorMessage = error.response?.data?.message || error.message;
            this.$toast('error', errorMessage);
        } finally {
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
    .background-active {
        background-color: #1a6ca3; /* Color azul claro (puedes cambiarlo) */
    }
    .background-active2 {
        background-color: #f3faff; /* Color azul claro (puedes cambiarlo) */
    }
    .v-card__title.primary {
    border-radius: 4px 4px 0 0;
    }
    .alerta-blanca {
    background-color: white !important;
    }
</style>