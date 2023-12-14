<template>
    <v-card outlined :loading="loadingItems">
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>

            <!-- <v-btn small color="primary" class="ml-3" icon @click="clickCrud('create', null)">
                <v-icon>mdi-plus</v-icon>
            </v-btn> -->
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>

        <v-card-text class="pa-0 cupos-scroll">
            <template v-for="(item, key) in items">
                <v-card flat tile :key="`item-${key}`" :color="item.IdCita ? '#9C8DD1' : '#B2EDB2'">
                    <v-row no-gutters class="pa-1">
                        <v-col cols="12">
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn small text class="ma-0 font-weight-medium font-custom control-label"
                                        v-bind="attrs" v-on="on">
                                        <div>{{ key + 1 }}</div>
                                        <v-icon small color="primary">mdi-clock-time-three-outline</v-icon>
                                        {{ `${item.HoraInicio} - ${item.HoraFin}` }}
                                    </v-btn>
                                </template>
                                <v-list dense class="py-0">
                                    <v-list-item @click="clickCrud('create', item)" v-if="item.IdCita == null">
                                        <v-list-item-title>
                                            Nuevo
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)">
                                        <v-list-item-title>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)">
                                        <v-list-item-title>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
                        </v-col>
                        <v-col cols="12">
                            <span v-if="item.IdCita">
                                <span>{{ item.ApellidosNombres }}</span>
                            </span>
                            <span v-else>.</span>
                        </v-col>
                        <v-col cols="12">
                            <span v-if="item.IdCita">
                                <span class="mr-3">H: {{ item.NroHistoria }}</span>
                                <span class="mr-3">C: {{ item.IdCuenta }}</span>
                                <span> {{ item.TipoFinanciamiento }}</span>
                            </span>
                            <span v-else>.</span>
                        </v-col>
                    </v-row>
                </v-card>
                <v-divider class="ma-0" :key="`line-${key}`" color="#E0E0E0"></v-divider>
            </template>
        </v-card-text>

        <v-card-actions v-if="showBtnAdicional">
            <v-spacer></v-spacer>

            <v-btn small outlined color="primary" @click="clickCrud('create', null)">
                <v-icon left>mdi-plus</v-icon>
                ADICIONAL
            </v-btn>
        </v-card-actions>

        <CitaForm ref="CitaForm" />
    </v-card>
</template>

<script>
import CitaForm from './CitaForm.vue'

export default {
    props: {
        value: { type: Array }
    },

    components: {
        CitaForm,
    },

    props: {
        programacion: { type: Object, default: () => null }
    },

    data() {
        return {
            icon: 'mdi-calendar',
            title: 'CITAS',

            loadingItems: false,
            citas: [],
            cupos: [],

            items: [],
        }
    },

    computed: {
        citasTipoProcedimiento() {
            return false
        },

        showBtnAdicional() {
            return this.items.length > 0 && !this.items.some(item => item.IdCita == null)
        }
    },

    methods: {
        clickCrud(action, item) {
            this.$refs.CitaForm.open({ action, item })
        },

        openFormCita(cupo) {

            console.log({
                cupo,
                programacion: this.programacion
            })

            if (cupo.Cita == null) {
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
                this.$refs.CitaForm.open({ action: 'create', item: cita })
            } else {
                this.$refs.CitaForm.open({ action: 'update', item: cupo.Cita })
            }
        },

        async getCitas(IdProgramacion) {
            try {
                this.loadingItems = true
                const params = {
                    IdProgramacion: IdProgramacion,
                }

                const { data } = await axios.get('/externa/citas/buscar/citas', { params })
                this.$emit('input', data.data)
                // 1. Genera los cupos en base al horario de la programacion
                this.items = this.generarCupos(this.programacion)

                // 2. Ubicar las citas en los cupos
                this.ubicarCitasEnCupos(data.data)
            } catch (error) {
                this.$toast('error', 'Erro al consultar las citas del dia seleccionado')
                this.$emit('input', [])
            } finally {
                this.loadingItems = false
            }
        },
        // async getCitas(IdProgramacion) {
        //     try {
        //         this.loadingItems = true
        //         const params = {
        //             IdProgramacion: IdProgramacion,
        //         }

        //         const { data } = await axios.get('/externa/citas/buscar/citas', { params })
        //         this.$emit('input', data.data)
        //         // this.citas = data.data
        //         // this.ubicarCitasEnCupos()

        //         // si el servicio es para procedimientos no se genera cupos
        //         if (this.citasTipoProcedimiento) {
        //             this.items = data.data
        //         } else {
        //             // 1. Genera los cupos en base al horario de la programacion
        //             this.items = this.generarCupos(this.programacion)

        //             // 2. Ubicar las citas en los cupos
        //             this.ubicarCitasEnCupos(data.data)
        //             // const citas = data.data.filter(cita => cita.EsCitaAdicional===false)
        //             // this.ubicarCitasEnCupos(citas)

        //             // // 3. Agregar citas que son adicionales
        //             // const citasAdicionales = data.data.filter(cita => cita.EsCitaAdicional===true)
        //             // if(citasAdicionales.length){
        //             //     this.items = this.items.concat(citasAdicionales)
        //             // }
        //         }
        //     } catch (error) {
        //         this.$toast('error', 'Erro al consultar las citas del dia seleccionado')
        //         this.$emit('input', [])
        //     } finally {
        //         this.loadingItems = false
        //     }
        // },

        generarCupos(programacion) {
            if (programacion == null || programacion.length == 0) {
                return []
            }

            let fechaInicio = this.$moment(`${programacion.Fecha} ${programacion.HoraInicio}`)
            let fechaFin = this.$moment(`${programacion.Fecha} ${programacion.HoraFin}`)
            let items = []
            let duracion = parseInt(programacion.TiempoPromedioAtencion)

            while (fechaInicio.isBefore(fechaFin)) {
                items.push({
                    IdCita: null,
                    IdProgramacion: programacion.IdProgramacion,
                    Fecha: fechaInicio.format('YYYY-MM-DD'),
                    HoraInicio: fechaInicio.format('HH:mm'),
                    HoraFin: fechaInicio.add(duracion, 'minutes').format('HH:mm'),

                    IdMedico: programacion.IdMedico,
                    IdServicio: programacion.IdServicio,
                    IdEspecialidad: programacion.IdEspecialidad,
                })
            }
            return items
        },

        ubicarCitasEnCupos(citas) {
            this.items = this.items.map(item => {
                // const cita = citas.find(cita => cita.Fecha==item.Fecha && cita.HoraInicio==item.HoraInicio && cita.HoraFin==item.HoraFin)
                const cita = citas.find(cita => cita.Fecha == item.Fecha && cita.HoraInicio == item.HoraInicio)
                return cita ?? item
            })
        },

        clear() {
            this.$emit('input', [])
            this.items = []
            this.citas = []
        }
    }
}
</script>

<style>
.cupos-scroll {
    height: calc(100vh - 64px - 96px - 32px);
    overflow-y: auto;
}
</style>
