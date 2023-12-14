<template>
    <v-row class="ma-3">
        <v-col cols="12" sm="3">
            <v-row>
                <v-col cols="12">
                    <v-text-field outlined dense type="month" label="Periodo" v-model="form.Periodo" hide-details="auto"
                        :error="form.errors.has('Periodo')" :error-message="form.errors.get('Periodo')"
                        :loading="loadingProgramaciones"></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="especialidades" item-value="IdEspecialidad" item-text="Nombre"
                        label="Especialidad" v-model="form.IdEspecialidad" hide-details="auto"
                        :error="form.errors.has('IdEspecialidad')"
                        :error-message="form.errors.get('IdEspecialidad')"></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="medicosPorEspecialidad" item-value="IdMedico"
                        item-text="ApellidosNombres" label="Medico" v-model="form.IdMedico" hide-details="auto" clearable
                        :error="form.errors.has('IdMedico')" :error-message="form.errors.get('IdMedico')"></v-autocomplete>
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" sm="3">
            <CitaCupos ref="CitaCupos" :programacion="programacion" v-model="citas"/>
        </v-col>
        <v-col cols="12" sm="6">
            <CitaCalendario :periodo="form.Periodo" :fechasProgramadas="fechasProgramadas" v-model="form.Fecha"
                @change="handleCita()" />
            <table width="100%">
                <tr>
                    <th>HI</th>
                    <th>HF</th>
                    <th>PACIENTE</th>
                    <th>HC</th>
                    <th>N°CUENTA</th>
                    <th>FF</th>
                    <th>F.SOLICITUD</th>
                    <th>USUARIO</th>
                </tr>
                <tr v-for="cita in citas" :key="cita.IdCita">
                    <td>{{ cita.HoraInicio }}</td>
                    <td>{{ cita.HoraFin }}</td>
                    <td>{{ cita.ApellidosNombres }}</td>
                    <td>{{ cita.NroHistoria }}</td>
                    <td>{{ cita.IdCuenta }}</td>
                    <td>{{ cita.TipoFinanciamiento }}</td>
                    <td>{{  $moment(cita.FechaSolicitud).format('YYYY-MM-DD') + ' '+ cita.HoraSolicitud }}</td>
                    <td>{{ cita.UsuarioCrea }}</td>
                </tr>
            </table>
        </v-col>
    </v-row>
</template>

<script>
import CitaCalendario from '../components/Cita/CitaCalendario.vue'
import CitaCupos from '../components/Cita/CitaCupos.vue'

export default {
    components: {
        CitaCalendario,
        CitaCupos,
    },


    data() {
        return {
            form: new Form({
                IdEspecialidad: null,
                IdMedico: null,

                //iniciar con el peridodo actual usandu $moent
                Periodo: this.$moment().format('YYYY-MM'),
                Fecha: null,
                // Periodo: '2023-08'
            }),

            programaciones: [],
            especialidades: [],
            medicos: [],

            loadingProgramaciones: false,
            loadingMedicos: false,
            loadingEspecialidades: false,

            programacion: null,
            citas: []
        }
    },

    created() {
        const programacionTmp = {
            "IdProgramacion": 24394,
            "IdMedico": 53,
            "IdDepartamento": 1,
            "Fecha": "2023-08-14",
            "HoraInicio": "14:00",
            "HoraFin": "18:00",
            "IdTipoProgramacion": 1,
            "Descripcion": null,
            "IdTurno": 40,
            "IdEspecialidad": 1,
            "Color": "-2147483643",
            "IdServicio": 37,
            "IdTipoServicio": 1,
            "FechaReg": "2023-07-18T21:34:00.000000Z",
            "TiempoPromedioAtencion": "15",
            "HoraFinProgramacion": "18:00"
        }


        // this.$nextTick(() => {
        //     this.$refs.CitaCupos.generateCupos(programacionTmp)
        // })
    },

    watch: {
        'form.Periodo': {
            handler: function (val, oldVal) {
                if (this.isNotNull(val)) {
                    this.changePeriodo()
                }
            },
            deep: true
        },
        'form.IdEspecialidad': {
            handler: function (val, oldVal) {
                if (this.isNotNull(val)) {
                    this.getProgramacion()
                }
            },
            deep: true
        },
        'form.IdMedico': {
            handler: function (val, oldVal) {
                if (this.isNotNull(val)) {
                    this.handleCita()
                }
            },
            deep: true
        },
    },

    mounted() {
        this.getMetaCita()
    },

    computed: {
        medicosPorEspecialidad() {
            // let programacionesTmp = this.programaciones.filter(x => x.IdEspecialidad == this.form.IdEspecialidad)
            // let ids = programacionesTmp.map(x => x.IdMedico)
            // let idsUnicos = [...new Set(ids)];
            // let medicosFiltrados = this.medicos.filter(medico => idsUnicos.includes(medico.IdMedico));
            let medicosFiltrados = this.medicos.filter(medico => medico.IdEspecialidades.includes(this.form.IdEspecialidad));
            if (this.programaciones.length > 0) {
                let ids = this.programaciones.map(x => x.IdMedico)
                let idsUnicos = [...new Set(ids)];
                medicosFiltrados = medicosFiltrados.filter(medico => idsUnicos.includes(medico.IdMedico));
                //filter by Fecha
                if (this.form.Fecha) {
                    let idsFecha = this.programaciones.filter(x => x.Fecha == this.form.Fecha);
                    idsFecha = idsFecha.map(x => x.IdMedico);
                    idsFecha = [...new Set(idsFecha)];
                    medicosFiltrados = medicosFiltrados.filter(medico => idsFecha.includes(medico.IdMedico));
                }
            }
            return medicosFiltrados
        },

        programacionesFiltradas() {
            return this.programaciones.filter((x) => (x.IdEspecialidad == this.form.IdEspecialidad && (this.form.IdMedico !== null ? x.IdMedico == this.form.IdMedico : true)))
        },

        fechasProgramadas() {
            return this.programacionesFiltradas.map(x => this.$moment(x.Fecha).format('YYYY-MM-DD'))
        }
    },

    methods: {
        handleCita() {
            this.$refs.CitaCupos.clear()
            this.programacion = this.programaciones.find(x => (x.IdEspecialidad == this.form.IdEspecialidad && x.IdMedico == this.form.IdMedico && x.Fecha == this.form.Fecha)) || null
            if (!this.programacion) return
            this.$refs.CitaCupos.getCitas(this.programacion.IdProgramacion)
        },



        changePeriodo() {
            this.programaciones = []
            this.especialidades = []
            this.medicos = []
            this.form.IdEspecialidad = null
            this.form.IdMedico = null
            this.programacion = null
            this.getMetaCita()
        },

        async getMetaCita() {
            try {
                this.loadingProgramaciones = true
                const params = {
                    service: 'getMetaCita',
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.medicos = data.data.medicos.sort((a, b) => a.ApellidosNombres.localeCompare(b.ApellidosNombres))
                this.especialidades = data.data.especialidades
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar meta de citas')
            } finally {
                this.loadingProgramaciones = false
            }
        },

        async getProgramacion() {
            try {
                this.loadingProgramaciones = true
                this.form.IdMedico = null
                const params = {
                    service: 'getProgramaciones',
                    IdEspecialidad: this.form.IdEspecialidad,
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.programaciones = data.data.programaciones.map(item => {
                    item.Fecha = this.$moment(item.Fecha).format('YYYY-MM-DD')
                    return item
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar las especialidades')
            } finally {
                this.loadingProgramaciones = false
            }
        },

        async getMedicosProg() {
            try {
                this.loadingMedicos = true
                const params = {
                    service: 'getMedicosProg',
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.especialidades = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar los médicos programados')
            } finally {
                this.loadingMedicos = false
            }
        },
    }
}
</script>

<style></style>
