<template>
    <v-card outlined :loading="loadingCitas">
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>

            <v-btn small color="primary" class="ml-3"
                icon
                @click="clickCrud('create', null)"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>

        <v-card-text class="pa-0 cupos-scroll">
            <template v-for="(cupo, key) in cupos">
                <v-card flat tile
                    :key="`cupo-${key}`"
                    :color="cupo.Cita? '#9C8DD1': '#B2EDB2'"
                    @click="openFormCita(cupo)"
                >
                    <v-row no-gutters class="pa-1">
                        <v-col cols="12">
                            <v-icon small>mdi-clock-time-three-outline</v-icon>
                            <span class="font-weight-medium">{{`${cupo.HoraInicio} - ${cupo.HoraFin}`}}</span>
                        </v-col>
                        <v-col cols="12">
                            <span v-if="cupo.Cita">
                                <span>{{cupo.Cita.ApellidosNombres}}</span>
                            </span>
                            <span v-else>.</span>
                        </v-col>
                        <v-col cols="12">
                            <span v-if="cupo.Cita">
                                <span class="mr-3">H: {{cupo.Cita.NroHistoria}}</span>
                                <span class="mr-3">C: {{cupo.Cita.IdCuenta}}</span>
                                <span> {{cupo.Cita.TipoFinanciamiento}}</span>
                            </span>
                            <span v-else>.</span>
                        </v-col>
                    </v-row>
                </v-card>
                <v-divider class="ma-0" :key="`line-${key}`" color="#E0E0E0"></v-divider>
            </template>
        </v-card-text>

        <CitaForm ref="CitaForm" />
    </v-card>
</template>

<script>
import CitaForm from './CitaForm.vue'

export default {
    components: {
        CitaForm,
    },

    props: {
        programacion: { type: Object, default: () => null}
    },

    data() {
        return {
            icon: 'mdi-calendar',
            title: 'Cupos',

            loadingCitas: false,
            citas: [],
            cupos: [],
        }
    },

    methods: {

        openFormCita(cupo) {

            console.log({
                cupo,
                programacion: this.programacion
            })

            if(cupo.Cita==null) {
                const cita = {
                    IdCita: null,
                    Fecha: cupo.Fecha,
                    HoraInicio: cupo.HoraInicio,
                    HoraFin: cupo.HoraFin,
                    IdProgramacion: cupo.IdProgramacion,

                    IdMedico: this.programacion.IdMedico,
                    IdServicio: this.programacion.IdServicio,
                    IdEspecialidad: this.programacion.IdEspecialidad,
                }
                this.$refs.CitaForm.open({action: 'create', item: cita })
            }else {
                this.$refs.CitaForm.open({action: 'update', item: cupo.Cita})
            }
        },

        generateCupos(programacion) {
            if(programacion==null || programacion.length==0) {
                this.cupos = []
                return
            }

            let fechaInicio = this.$moment(`${programacion.Fecha} ${programacion.HoraInicio}`)
            let fechaFin = this.$moment(`${programacion.Fecha} ${programacion.HoraFin}`)
            let items = []

            while (fechaInicio.isSameOrBefore(fechaFin)) {
                items.push({
                    IdProgramacion: programacion.IdProgramacion,
                    Fecha: fechaInicio.format('YYYY-MM-DD'),
                    HoraInicio: fechaInicio.format('HH:mm'),
                    HoraFin: fechaInicio.add(15, 'minutes').format('HH:mm'),
                    Cita: null,
                })
            }
            this.cupos = items
        },

        async getCitas(IdProgramacion) {
            try {
                this.loadingCitas = true

                const params = {
                    IdProgramacion: IdProgramacion,
                }

                const {data} = await axios.get('/externa/citas/buscar/citas', {params})
                this.citas = data.data
                this.ubicarCitasEnCupos()
            } catch (error) {
                this.$toast('error', 'Erro al consultar las citas del dia seleccionado')
            } finally {
                this.loadingCitas = false
            }
        },

        ubicarCitasEnCupos() {
            // console.log({
            //     cupos: this.cupos,
            //     citas: this.citas,
            // })

            this.cupos.forEach(cupo => {
                cupo.Cita = this.citas.find(cita => cita.Fecha==cupo.Fecha && cita.HoraInicio==cupo.HoraInicio && cita.HoraFin==cupo.HoraFin) || null
            })
        }
    }
}
</script>

<style>
    .cupos-scroll {
        height: calc(100vh - 64px - 96px);
        overflow-y: auto;
    }
</style>
