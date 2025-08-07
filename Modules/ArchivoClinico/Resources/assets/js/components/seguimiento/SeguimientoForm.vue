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
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="6" lg="6">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar Filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 200px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    label="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <v-col cols="2" md="1" sm="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
            </v-row>   
            <v-row>
                <v-col cols="12" sm="12">
                    <v-card outlined :loading="loadingPaciente" loading-color="white">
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
                    <v-col cols="12" v-if="Paciente.IdPaciente">
                        <v-card outlined>
                            <v-card-subtitle class="d-flex py-2">
                                <b>HISTORIA INDIVIDUAL RESUMIDA DEL ESTABLECIMIENTO</b>
                            </v-card-subtitle>
                            <v-divider class="ma-0"></v-divider>
                            <v-card-text>
                                <v-row>
                                    <v-col cols="12" class="mb-2">
                                        <v-data-table :headers="headers" 
                                            :items="atenciones" class="elevation-2 rounded" disable-filtering :loading="loading"
                                            disable-pagination hide-default-footer density="compact" disable-sort >

                                            <template v-slot:[`item.IdCuentaAtencion`]="{ item }" >
                                                <span style="cursor: pointer;"
                                                        @click="$refs.EstadoCuenta.open({ cuenta: item.IdCuentaAtencion })">
                                                    {{ item.IdCuentaAtencion }}
                                                </span>
                                            </template>

                                            <template v-slot:[`item.DiagnosticoIngreso`]="{ item }" >
                                                <template v-if="item.DiagnosticoIngreso.length > 0" >
                                                    {{ item.DiagnosticoIngreso[0].CIE10 }} {{ item.DiagnosticoIngreso[0].Diagnostico }}
                                                    <v-btn icon small @click="$refs.Diagnosticos.open(item)">
                                                        <v-icon color="success" size="20">mdi-loupe</v-icon>
                                                    </v-btn>
                                                    
                                                </template>
                                                
                                            </template>
 
                                            <template v-slot:[`item.TipoServicio`]="{ item }" >
                                                <v-chip label small :color="item.ColorServicio"
                                                    >{{ item.TipoServicio }}
                                                </v-chip>                                             
                                            </template>

                                            <template v-slot:[`item.actions`]="{ item }">
                                                <template>
                                                    <v-btn icon small @click="$refs.MotivoConsulta.open(item)" v-if="item.CitaMotivo || item.MotivoEmerHospi">
                                                        <v-icon title="VER MOTIVO">mdi-eye</v-icon>
                                                    </v-btn>
                                                    <v-btn icon small @click="viewHistoria(item)" v-if="viewIcon(item)" >
                                                        <v-icon color="error">mdi-file-pdf-box</v-icon>
                                                    </v-btn>

                                                </template>
                                            </template>

                                        </v-data-table>
                                    </v-col>
                                    <v-col cols="12" sm="2" md="2" v-if="atenciones.length >0">
                                        <v-select dense outlined
                                            v-model="itemsPerPage"
                                            :items="[10, 15, 25, 50]"
                                            label="Ítems por página"
                                            hide-details="auto"
                                            @change="getData()"
                                        ></v-select>
                                    </v-col>
                                    <v-col cols="12" sm="10" md="10" v-if="atenciones.length >0">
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
        <EstadoCuenta ref="EstadoCuenta"/>
        <Diagnosticos ref="Diagnosticos" />
        <MotivoConsulta ref="MotivoConsulta" />
        
    </v-card>
</template>
<script>
import EstadoCuenta from '@moduleFact/components/Facturacion/EstadoCuentaForm.vue';
import Diagnosticos from './Diagnosticos.vue';
import MotivoConsulta from './MotivoConsulta.vue';

export default {
    components:{
        EstadoCuenta,
        Diagnosticos,
        MotivoConsulta
    },
    data() {
        return {
            icon: "mdi-compare",
            title: "HISTORIA CLÍNICA INDIVIDUAL",
            loading: false,
            loadingPaciente: false,
            form: new Form({
                BuscarPor: 'NroDocumento',
                BuscarTexto: null,
            }),
            Paciente: {
                IdPaciente: null,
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

            filtros: [
                //{ text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
                { text: 'N° Archivo', value: 'NroHistoriaClinica' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            headers: [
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
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],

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

        limpiarPaciente(){
            Object.keys(this.Paciente).forEach(attr => {
                this.Paciente[attr] = ""; 
            });
        },
    
        clear(){
            this.limpiarPaciente()
            this.atenciones = []
        },

        viewHistoria(item){
            if(item.IdTipoServicio == 1){
                // window.open(`/externa/reportes/${item.IdAtencion}/formato`, '_blank')
                window.open(`/reporte/formato-ce/${item.IdAtencion}`, '_blank')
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

            if (resetPage){
                this.clear()
                this.page = 1
                await this.getPaciente()
            }
            if(!this.Paciente.IdPaciente) return 
            try {
                this.loading = true;

                const params = {
                    IdPaciente : this.Paciente.IdPaciente,
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                };
                const { data } = await axios.get('/archivoclinico/seguimiento', { params });
                if(data.data.length == 0) this.$toast('info', 'Paciente sin atenciones!!');
                this.atenciones = data.data
                this.totalItems = data.meta.total;
                this.pageCount = data.meta.last_page;
            } catch (error) {
                const errorMessage = error.response?.data?.message || error.message;
                this.$toast('error', errorMessage);
            } finally {
                this.loading = false;
            }
        },

        async getPaciente(){
            try {
                this.limpiarPaciente()
                this.loadingPaciente = true
                const params = {
                    ...this.form.data()
                }
                const { data} = await this.form.get("/archivoclinico/seguimiento/paciente",{ params })
                if(data) 
                    this.Paciente = data.data
                else this.$toast('info', 'Paciente no encontrado!!');
            } catch (error) {
                const message = error.response?.data?.message || error.message;
                this.$toast('error', message);
            } finally{
                this.loadingPaciente = false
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
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>