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
                    <v-autocomplete outlined dense :items="servicios" item-value="IdServicio" item-text="Nombre"
                        label="Consultorios" v-model="form.IdServicio" hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-message="form.errors.get('IdServicio')"></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="medicosPorServicios" item-value="IdMedico"
                        item-text="ApellidosNombres" label="Medico" v-model="form.IdMedico" hide-details="auto" clearable @click:clear="clearMedico()"
                        :error="form.errors.has('IdMedico')" :error-message="form.errors.get('IdMedico')"></v-autocomplete>
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" sm="3">
            <CitaCupos ref="CitaCupos" :programacion="programacion" v-model="citas" />
        </v-col>
        <v-col cols="12" sm="6">
            <CitaCalendario :periodo="form.Periodo" :fechasProgramadas="fechasProgramadas" v-model="form.Fecha"
                @change="handleCita()" />
            <CitaList :citas="citas" />
        </v-col>
    </v-row>
</template>

<script>
import CitaCalendario from '../components/Cita/CitaCalendario.vue'
import CitaCupos from '../components/Cita/CitaCupos.vue'
import CitaList from '../components/Cita/CitaList.vue'

export default {
    components: {
        CitaCalendario,
        CitaCupos,
        CitaList
    },


    data() {
        return {
            form: new Form({
                IdServicio: null,
                IdMedico: null,

                //iniciar con el peridodo actual usandu $moent
                Periodo: this.$moment().format('YYYY-MM'),
                Fecha: null,
                // Periodo: '2023-08'
            }),

            programaciones: [],
            servicios: [],
            medicos: [],

            loadingProgramaciones: false,
            loadingMedicos: false,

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
        'form.IdServicio': {
            handler: function (val, oldVal) {
                if (this.isNotNull(val)) {
                    this.form.IdMedico = null
                    this.$refs.CitaCupos.clear()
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
        medicosPorServicios() {
            let medicosFiltrados = this.medicos.filter(medico => medico.IdServicios.includes(this.form.IdServicio));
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
            return this.programaciones.filter((x) => (x.IdServicio == this.form.IdServicio && (this.form.IdMedico !== null ? x.IdMedico == this.form.IdMedico : true)))
        },

        fechasProgramadas() {
            return this.programacionesFiltradas.map(x => this.$moment(x.Fecha).format('YYYY-MM-DD'))
        }
    },

    methods: {
        handleCita() {
            this.$refs.CitaCupos.clear()
            this.programacion = this.programaciones.find(x => (x.IdServicio == this.form.IdServicio && x.IdMedico == this.form.IdMedico && x.Fecha == this.form.Fecha)) || null
            if (!this.programacion) return
            this.$refs.CitaCupos.getCitas(this.programacion.IdProgramacion)
        },



        changePeriodo() {
            this.programaciones = []
            this.servicios = []
            this.medicos = []
            this.form.IdServicio = null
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
                this.servicios = data.data.servicios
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
                    IdServicio: this.form.IdServicio,
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.programaciones = data.data.programaciones.map(item => {
                    item.Fecha = this.$moment(item.Fecha).format('YYYY-MM-DD')
                    return item
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar las programaciones')
            } finally {
                this.loadingProgramaciones = false
            }
        },

        clearMedico() {
            this.form.IdMedico = null
            this.$refs.CitaCupos.clear()
        },
    }
}
</script>

<style></style>
