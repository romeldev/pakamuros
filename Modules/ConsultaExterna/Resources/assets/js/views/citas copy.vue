<template>
    <v-row class="ma-3">
        <v-col cols="12" sm="3">
            <v-row>
                <v-col cols="12">
                    <v-text-field outlined dense type="month" label="Periodo" v-model="form.Periodo" hide-details="auto"
                        :error="form.errors.has('Periodo')" :error-message="form.errors.get('Periodo')"
                        :loading="form.busy"></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="especialidades" label="Servicio" v-model="form.IdEspecialidad"
                        hide-details="auto" clearable :error="form.errors.has('IdEspecialidad')"
                        @click:clear="clearEspecialidad()"
                        :error-message="form.errors.get('IdEspecialidad')"></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="medicosComp" item-value="IdMedico" item-text="ApellidosNombres"
                        label="Medico" v-model="form.IdMedico" hide-details="auto" clearable @click:clear="clearMedico()"
                        :error="form.errors.has('IdMedico')" :error-message="form.errors.get('IdMedico')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="consultorioComp" item-value="IdServicio" item-text="Nombre"
                        label="Consultorios" v-model="form.IdServicio" hide-details="auto"
                        :error="form.errors.has('IdServicio')" clearable
                        :error-message="form.errors.get('IdServicio')"></v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete outlined dense :items="programacionesFiltradas" item-value="IdProgramacion"
                        label="Programaciones" v-model="form.IdProgramacion" hide-details="auto" clearable
                        :error="form.errors.has('IdProgramacion')" :error-message="form.errors.get('IdProgramacion')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-btn @click="clear()" color="error" block outlined>LIMPIAR FILTROS</v-btn>
                </v-col>
                <v-col cols="12">
                    <v-alert dense text type="warning">
                        <!-- <template v-slot:prepend-inner>
                            <v-icon>mdi-information</v-icon>
                        </template> -->
                        <v-row>
                            <v-col cols="12">
                                <template v-if="form.Fecha">
                                    <span>FECHA: </span>{{ form.Fecha }} <br>
                                </template>
                                <template v-if="form.IdProgramacion">
                                    <template v-if="!form.Fecha">
                                        <span>FECHA: </span>{{ programacion?.Fecha }} <br>
                                    </template>
                                    <span>HORA INICIO: </span>{{ programacion?.HoraInicio }} <br>
                                    <span>HORA FIN: </span>{{ programacion?.HoraFin }} <br>
                                    <span>Medico: </span>{{ medicos.find(x => x.IdMedico ==
                                        programacion.IdMedico)?.ApellidosNombres }} <br>
                                    <span>Consultorio: </span>{{ servicios.find(x => x.IdServicio ==
                                        programacion.IdServicio)?.Nombre }}
                                </template>
                            </v-col>
                        </v-row>
                    </v-alert>
                </v-col>
            </v-row>
        </v-col>
        <v-col cols="12" sm="3">
            <CitaCupos ref="CitaCupos" :programacion="programacion" v-model="citas" @submited="submitedCitas" />
        </v-col>
        <v-col cols="12" sm="6">
            <CitaCalendario :periodo="form.Periodo" :programacion="programacion"
                :programaciones="programacionesFiltradasWithoutFecha" :fechasProgramadas="fechasProgramadas"
                v-model="form.Fecha" />
            <ProgramacionInf v-model="form.IdCuenta" @keydown:enter="getCitaByCuenta()" :loading="form.busy"
                :citas="programacion?.CitasCount" :disponible="programacion?.CuposFreeCount"
                :errorMessages="form.errors.get('IdCuenta')" />
            <CitaList :citas="citas" :Cuenta="form.IdCuenta" />
        </v-col>
    </v-row>
</template>

<script>
import CitaCalendario from '../components/Cita/CitaCalendario.vue'
import CitaCupos from '../components/Cita/CitaCupos.vue'
import CitaList from '../components/Cita/CitaList.vue'
import ProgramacionInf from '../components/Cita/ProgramacionInfo.vue'

export default {
    components: {
        CitaCalendario,
        CitaCupos,
        CitaList,
        ProgramacionInf
    },


    data() {
        return {
            form: new Form({
                IdEspecialidad: null, //servicio
                IdServicio: null,
                IdMedico: null,

                //iniciar con el peridodo actual usandu $moent
                Periodo: this.$moment().format('YYYY-MM'),
                Fecha: null,
                IdProgramacion: null,
                IdCuenta: null
                // Periodo: '2023-08'
            }),

            especialidades: [],
            programaciones: [],
            programacionesByServicio: [],
            servicios: [],
            medicos: [],

            loadingProgramaciones: false,
            loadingMedicos: false,

            citas: []
        }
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
                this.$refs.CitaCupos.clear()
                if (this.isNotNull(val)) {
                    this.getProgramaciones()
                }
            },
            deep: true
        },
        'form.IdMedico': {
            handler: function (val, oldVal) {
                this.form.IdProgramacion = null;
                this.form.IdServicio = null
                this.$refs.CitaCupos.clear()
                if (this.isNotNull(val)) {
                    this.getProgramaciones()
                }
            },
            deep: true
        },
        'form.IdServicio': {
            handler: function (val, oldVal) {
                this.form.IdProgramacion = null;
                this.$refs.CitaCupos.clear()
                if (this.isNotNull(val)) {
                    this.$refs.CitaCupos.clear()
                    // this.getCitas()
                }
            },
            deep: true
        },
        'form.Fecha': {
            handler: function (val, oldVal) {
                this.form.IdProgramacion = null
                this.$refs.CitaCupos.clear()
            },
            deep: true
        },
        'form.IdProgramacion': {
            handler: function (val, oldVal) {
                this.$refs.CitaCupos.clear()
                this.handleCita()
            },
            deep: true
        },
        programacionesFiltradas(val) {
            if (val.length === 1) {
                this.form.IdProgramacion = val[0].IdProgramacion
            }
        }
    },

    mounted() {
        this.getMetaCita()
    },

    computed: {
        programacionesComp() {
            if (!this.form.Fecha) return this.programaciones;
            let records = this.programaciones.filter(x => x.Fecha == this.form.Fecha)
            if (this.form.IdEspecialidad && !this.form.IdMedico) {
                this.programacionesByServicio = records;
            }
            return this.programaciones.filter(x => x.Fecha == this.form.Fecha)
        },
        consultorioComp() {
            let consultorios = this.servicios;
            if (this.form.IdMedico) {
                consultorios = this.servicios.filter(srv => Object.values(srv.IdMedicos).includes(this.form.IdMedico));
            }
            if (this.form.IdEspecialidad) {
                let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad)
                consultorios = consultorios.filter(srv => especialidad.value == srv.IdEspecialidad)
            }
            if (this.form.Fecha) {
                let idsFecha = this.programacionesComp.map(x => x.IdServicio);
                idsFecha = [...new Set(idsFecha)];
                consultorios = consultorios.filter(srv => idsFecha.includes(srv.IdServicio))
            }
            return consultorios;
        },
        medicosComp() {
            let medicos = this.medicos;
            if (this.form.IdEspecialidad) {
                let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad)
                medicos = medicos.filter(medico => especialidad.IdMedicos.includes(medico.IdMedico))
            }
            if (this.form.Fecha && this.programacionesByServicio.length > 0) {
                let idsFecha = this.programacionesByServicio.filter(x => x.Fecha == this.form.Fecha).map(x => x.IdMedico)
                idsFecha = [...new Set(idsFecha)];
                return medicos.filter(medico => idsFecha.includes(medico.IdMedico));
            }
            return medicos
        },

        programacionesFiltradas() {
            let temp = this.programaciones.filter((x) => (
                (this.form.IdMedico ? x.IdMedico == this.form.IdMedico : this.medicosComp.map(x => x.IdMedico).includes(x.IdMedico))
                // (x.IdMedico == this.form.IdMedico)
                && (this.form.IdServicio !== null ? x.IdServicio == this.form.IdServicio : true)
            ));
            if (this.form.Fecha) {
                return temp.filter(x => x.Fecha == this.form.Fecha)
            }
            return temp;
        },

        programacionesFiltradasWithoutFecha() {
            let medicos = this.medicos;
            if (this.form.IdEspecialidad) {
                let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad)
                medicos = medicos.filter(medico => especialidad.IdMedicos.includes(medico.IdMedico))
            }
            let temp = this.programaciones.filter((x) => (
                (this.form.IdMedico ? x.IdMedico == this.form.IdMedico : medicos.map(x => x.IdMedico).includes(x.IdMedico))
                && (this.form.IdServicio !== null ? x.IdServicio == this.form.IdServicio : true)
            ));
            return temp;
        },

        fechasProgramadas() {
            return this.programacionesFiltradasWithoutFecha.map(x => this.$moment(x.Fecha).format('YYYY-MM-DD'))
        },

        programacion() {
            if (!this.form.IdProgramacion) return null;
            return this.programacionesFiltradas.find(x => x.IdProgramacion == this.form.IdProgramacion)
        },

    },

    methods: {
        clear() {
            this.form.reset()
            this.form.clear()
            this.changePeriodo()
            this.$refs.CitaCupos.clear()

        },
        handleCita() {
            this.$refs.CitaCupos.clear()
            if (!this.form.IdProgramacion) return;
            this.$refs.CitaCupos.getCitas(this.form.IdProgramacion)
        },

        changePeriodo() {
            this.programaciones = []
            this.servicios = []
            this.medicos = []
            this.form.IdServicio = null
            this.form.IdMedico = null
            this.getMetaCita()
        },

        async getMetaCita() {
            try {
                const params = {
                    service: 'getMetaCita',
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.medicos = data.data.medicos.sort((a, b) => a.ApellidosNombres.localeCompare(b.ApellidosNombres))
                this.servicios = data.data.servicios
                this.especialidades = data.data.especialidades
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar meta de citas')
            }
        },

        async getCitaByCuenta() {
            if (!this.form.IdCuenta) return;
            let cuenta = this.form.IdCuenta;
            let periodo = this.form.Periodo;
            this.form.reset()
            this.form.clear()
            this.$refs.CitaCupos.clear()
            this.form.IdCuenta = cuenta;
            this.form.Periodo = periodo;
            try {
                const params = {
                    service: 'getCitaByCuenta',
                    idCuenta: this.form.IdCuenta,
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.form.Periodo = data.periodo || this.form.Periodo;
                await this.$nextTick();
                this.form.IdMedico = data.IdMedico;
                await this.$nextTick();
                this.form.IdProgramacion = data.IdProgramacion;
                this.form.programacion = data.Programacion;
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar meta de citas')
            }
        },

        async getProgramaciones() {
            if (!this.form.IdEspecialidad && !this.form.IdMedico) return;
            try {
                // let value = this.form.IdMedico ? this.form.IdMedico : this.medicosComp.map(x => x.IdMedico);
                const params = {
                    service: 'getProgramaciones',
                    IdMedico: this.form.IdMedico,
                    periodo: this.form.Periodo,
                    IdEspecialidad: this.form.IdEspecialidad
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.programaciones = data.data.programaciones.map(item => {
                    item.Fecha = this.$moment(item.Fecha).format('YYYY-MM-DD')
                    return item
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar las programaciones')
            }
        },

        async refreshProgramacion() {
            try {
                const params = {
                    service: 'getProgramacion',
                    IdProgramacion: this.form.IdProgramacion,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.programaciones = this.programaciones.map(item => {
                    if (item.IdProgramacion == data.data.programacion.IdProgramacion) {
                        item = data.data.programacion
                        item.Fecha = this.$moment(item.Fecha).format('YYYY-MM-DD')
                    }
                    return item
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar las programaciones')
            }
        },

        async submitedCitas() {
            await this.refreshProgramacion()
            this.$refs.CitaCupos.getCitas(this.form.IdProgramacion)
        },
        clearProgramaciones() {
            this.programaciones = []
            this.form.IdProgramacion = null
        },
        clearMedico() {
            this.form.IdMedico = null
            this.$refs.CitaCupos.clear()
            this.getProgramaciones()
            // this.clearProgramaciones()
        },
        clearEspecialidad() {
            this.form.IdEspecialidad = null
            this.form.IdServicio = null
            this.programacionesByServicio = []
            this.clearMedico()
            this.clearProgramaciones()
        },

    }
}
</script>

<style></style>
