<template>

    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <b>PACIENTE</b>
                <v-btn class="ml-2 success" dense dark icon x-small v-if="Paciente.ApellidosNombres">
                    <v-icon x-small
                        title="Editar informacion del paciente"
                        @click="openPacienteForm('edit', Paciente)"
                    >mdi-pencil</v-icon>
                </v-btn>

                <v-spacer></v-spacer>
                
                <!-- <ConsultaHistoria
                            v-if="_hasPaciente"
                            :NroDocumento="Paciente.NroDocumento"
                            ref="ConsultaHistoria"
                        /> -->

                
                <v-chip v-if="_hasPaciente" color="repositorio" outlined>
                    <v-btn :loading="loadingDocsCount" icon small left class="mr-1">
                        <v-icon color="repositorio">
                            mdi-database
                        </v-icon>
                    </v-btn>
                    Repositorio

                    <v-chip color="repositorio darken-1" dark small v-if="loadedDocsCount" class="ml-2 font-weight-bold">{{ docsCount }}</v-chip>
                </v-chip>

                <v-btn  x-small class="ml-3" color="blue" rounded outlined
                    @click="openBuscarPaciente()"
                    v-if="!_hasPaciente"
                >
                    <v-icon small left>mdi-magnify</v-icon>Buscar
                </v-btn>
            </v-card-subtitle>
            <!-- <v-divider class="my-0"></v-divider> -->
            <v-card-text class="pa-0; ">
                <v-row no-gutters class="ma-0">
                    <v-col cols="12" sm="8">
                        <v-row no-gutters>
                            <v-col cols="12">
                                {{ Paciente.ApellidosNombres }}
                            </v-col>
                            <v-col cols="12" sm="6">
                                N° Historia: <br>
                                {{ Paciente.NumeroHistoria }}
                            </v-col>
                            <v-col cols="12" sm="6">
                                N° Archivo: <br>
                                {{ Paciente.NumeroArchivo }}
                            </v-col>
                            <v-col cols="12" sm="6">
                                Sexo: <br>
                                {{ Paciente.TipoSexo }}
                            </v-col>
                            <v-col cols="12" sm="6">
                                F. Nacimiento: <br> <span style="white-space: nowrap;">
                                {{ Paciente.FechaNacimiento? $moment(Paciente.FechaNacimiento).format('DD/MM/YYYY') : ''  }} 
                                ({{ calcularEdad(Paciente.FechaNacimiento) }})
                            </span>
                            </v-col>
                            <v-col cols="12" sm="6">
                                Tel:
                                {{ Paciente.Telefono}}
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="4" class="d-flex justify-center align-center">
                        <v-card max-width="80" class="mx-auto" tile flat>
                            <img :src="`data:image/jpeg;base64,${Paciente.Imagen}`" width="100%" v-if="Paciente.Imagen" />
                            <img src="/img/avatar3.png" width="100%" v-else />
                        </v-card>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>

        <BuscarPaciente ref="BuscarPaciente" 
            @click:select="handleSelectPaciente($event)"
            @click:new="openPacienteForm()"
        />
        <PacienteForm ref="PacienteForm"
            @submited="handlePacienteForm"
        />
    </div>
</template>

<script>
import BuscarPaciente from './BuscarPaciente.vue'
import PacienteForm from '@moduleArchivo/components/Paciente/PacienteForm.vue'
import ConsultaHistoria from '@moduleRepositorio/components/ConsultaHistoria/Index.vue'

export default {
    props: {
        Paciente: { type: Object, default: () => {} },
        loading: { type: Boolean, default: false },
    },

    components: {
        BuscarPaciente,
        PacienteForm,
        ConsultaHistoria,
    },

    computed: {
        _hasPaciente() {
            return !!this.Paciente.IdPaciente
        }
    },

    data() {
        return {
            docsCount: null,
            loadingDocsCount: false,
            loadedDocsCount: false,
        }
    },

    methods: {
        closeDocs() {
            this.docsCount = null;
            this.loadingDocsCount = false;
            this.loadedDocsCount = false;
        },

        openPacienteForm(action='create', item=null) {
            this.$nextTick(() => {
                this.$refs.PacienteForm.open({action, item})
            })
        },

        handlePacienteForm({action, item}) {
            this.$emit('change', item)
        },

        openBuscarPaciente() {
            this.$nextTick(() => {
                this.$refs.BuscarPaciente.open()
            })
        },

        handleSelectPaciente(data) {
            this.$emit('change', data)
            this.getDocsCount(data.NroDocumento)
        },

        removePaciente() {
            this.$emit('remove')
        },
        
        calcularEdad(fechaNacimiento) {
            if (!fechaNacimiento) return '';

            const nacimiento = this.$moment(fechaNacimiento);
            const hoy = this.$moment();

            const years = hoy.diff(nacimiento, 'years');
            if (years > 0) {
                return `${years} ${years === 1 ? 'año' : 'años'}`;
            }

            const months = hoy.diff(nacimiento, 'months');
            if (months > 0) {
                return `${months} ${months === 1 ? 'mes' : 'meses'}`;
            }

            const days = hoy.diff(nacimiento, 'days');
            return `${days} ${days === 1 ? 'día' : 'días'}`;
        },

        async getDocsCount(nroDocumento) {
            this.docsCount = null;
            this.loadedDocsCount = false;
            try {
                this.loadingDocsCount = true;
                const params = {
                    nroDocumento,
                };
                const { data } = await axios.get('/repositorio/ips/docs-count', { params });
                this.docsCount = data.total;
                this.loadedDocsCount = true;
            } catch (error) {
                console.error(error.message);
            } finally {
                this.loadingDocsCount = false;
            }
        },
    }
}
</script>

<style>

</style>
<style scoped>

.card-fixed-size {
  height: 200px; /* Altura fija en inicio */
  width: 100%; /* Ocupa todo el ancho disponible */
  padding: 10px;
  box-sizing: border-box; /* Incluye el padding dentro del tamaño total */
  display: flex;
  flex-direction: column; /* Alinea los elementos verticalmente */
  justify-content: flex-start; /* Alinea el contenido desde el inicio */
  overflow: visible; /* Permite que el contenido se expanda sin ocultarse */
  word-wrap: break-word; /* Permite que las palabras largas se ajusten */
  word-break: break-word; /* Divide las palabras largas si es necesario */
  white-space: normal; /* Permite que el texto pase a nuevas líneas */
}

/* Media query para pantallas más pequeñas */
@media (max-width: 768px) {
  .card-fixed-size {
    height: auto; /* Permite que el contenedor crezca si el texto lo requiere */
  }
}
</style>