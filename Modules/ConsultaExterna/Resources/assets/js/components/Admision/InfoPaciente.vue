<template>

    <div>
        <v-card outlined>
            <v-card-text class="pa-0">
                <v-row>
                    <v-col cols="12" sm="8">
                        <!-- <v-card-title class="d-flex py-2">
                            <b>PACIENTE</b>
                            <v-btn  x-small class="ml-3" color="blue" rounded outlined
                                @click="openBuscarPaciente()"
                                v-if="!loading"
                            >
                                <v-icon small left>mdi-magnify</v-icon>Buscar
                            </v-btn>
                            <v-spacer></v-spacer>
                        </v-card-title> -->

                        <v-row no-gutters class="pa-3">
                            <v-col cols="12" class="d-flex">
                                <b>PACIENTE</b>
                                <v-icon class="ml-3" small
                                    title="Editar informacion del paciente"
                                    v-if="Paciente.ApellidosNombres"
                                    @click="openPacienteForm('edit', Paciente)"
                                >mdi-pencil</v-icon>

                                <v-spacer></v-spacer>


                                <v-btn  x-small class="ml-3" color="blue" rounded outlined
                                    @click="openBuscarPaciente()"
                                    v-if="!Paciente.IdPaciente"
                                >
                                    <v-icon small left>mdi-magnify</v-icon>Buscar
                                </v-btn>

                            </v-col>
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
                                F.Nacimiento: <br> <span style="white-space: nowrap;">
                                {{ Paciente.FechaNacimiento? $moment(Paciente.FechaNacimiento).format('DD/MM/YYYY') : ''  }} 
                                ({{ calcularEdad(Paciente.FechaNacimiento) }})
                            </span>
                            </v-col>
                            <v-col cols="12" sm="6">
                                Tel:
                                {{ Paciente.Telefono}}
                            </v-col>
                            <v-col cols="12" v-if="Paciente.Reportado">
                                <v-chip
                                    text-color="white"
                                    small
                                    label
                                    color="pink"
                                    >
                                    REPORTADO
                                </v-chip>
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
            :closeModalSave="false"
        />
    </div>
</template>

<script>
import BuscarPaciente from './BuscarPaciente.vue'
import PacienteForm from '@moduleArchivo/components/Paciente/PacienteForm.vue'

export default {
    props: {
        Paciente: { type: Object, default: () => {} },
        loading: { type: Boolean, default: false },
        closeModalSave: { type: Boolean },
    },

    components: {
        BuscarPaciente,
        PacienteForm,
    },

    methods: {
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
        }
    }
}
</script>

<style>

</style>